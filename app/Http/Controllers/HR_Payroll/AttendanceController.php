<?php

namespace App\Http\Controllers\HR_Payroll;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\HR_Payroll\Attendance;
use App\Exports\Hr\AttendanceExport;
use App\Imports\Hr\AttendanceImport;
use App\Services\Hr\AttendanceService;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // Office timing configuration
    const OFFICE_START_TIME = '09:00:00';
    const OFFICE_END_TIME = '18:00:00';
    const WORKING_HOURS_EXPECTED = 9; // 9 hours

    protected $attendanceService;

    public function __construct(AttendanceService $attendanceService)
    {
        $this->attendanceService = $attendanceService;
    }

    /**
     * Display attendance calendar for the user
     */
    public function index(Request $request, $id = '', $employee_code = '')
    {
        try {
            $id = ($id == true) ? $id : Auth::user()->id;
            $user = User::where('id', $id)->firstOrFail();

            // Get selected month/year or default to current month
            $selectedMonth = $request->input('month', now()->format('m'));
            $selectedYear = $request->input('year', now()->format('Y'));

            // Auto-mark week offs for the month
            $this->attendanceService->autoMarkWeekOffs($id, $selectedYear, $selectedMonth);

            // Get attendance records for the selected month
            $attendances = Attendance::where('user_id', $id)
                ->whereYear('attendance_date', $selectedYear)
                ->whereMonth('attendance_date', $selectedMonth)
                ->orderBy('attendance_date', 'asc')
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->attendance_date)->format('Y-m-d');
                });

            // Generate calendar data
            $startOfMonth = Carbon::create($selectedYear, $selectedMonth, 1);
            $endOfMonth = $startOfMonth->copy()->endOfMonth();
            
            // Get the starting day of the week (0 = Sunday, 6 = Saturday)
            $startDayOfWeek = $startOfMonth->dayOfWeek;
            
            // Calculate total days including empty cells for alignment
            $totalDays = $endOfMonth->day;
            
            // Create calendar array
            $calendar = [];
            $week = [];
            
            // Add empty cells for days before month starts
            for ($i = 0; $i < $startDayOfWeek; $i++) {
                $week[] = null;
            }
            
            // Add days of the month
            for ($day = 1; $day <= $totalDays; $day++) {
                $date = Carbon::create($selectedYear, $selectedMonth, $day);
                $dateKey = $date->format('Y-m-d');
                
                $week[] = [
                    'date' => $date,
                    'attendance' => $attendances->get($dateKey),
                    'is_week_off' => $this->attendanceService->isFixedWeekOff($date),
                ];
                
                // If week is complete (7 days), add to calendar and start new week
                if (count($week) == 7) {
                    $calendar[] = $week;
                    $week = [];
                }
            }
            
            // Add remaining empty cells and last week if not empty
            if (!empty($week)) {
                while (count($week) < 7) {
                    $week[] = null;
                }
                $calendar[] = $week;
            }

            // Calculate statistics for the month
            $stats = [
                'total_present' => $attendances->whereIn('status', ['P', 'present'])->count(),
                'total_absent' => $attendances->whereIn('status', ['A', 'absent'])->count(),
                'total_week_off' => $attendances->where('status', 'WO')->count(),
                'total_leave' => $attendances->whereIn('status', ['CL', 'EL', 'ML', 'on_leave'])->count(),
                'total_half_day' => $attendances->whereIn('status', ['HD', 'half_day'])->count(),
                'total_working_hours' => round($attendances->sum('working_hours'), 2),
                'total_late' => $attendances->where('late_minutes', '>', 0)->count(),
                'total_overtime' => $attendances->where('overtime_minutes', '>', 0)->count(),
            ];

            // Generate month options for last 12 months
            $monthOptions = [];
            for ($i = 0; $i < 12; $i++) {
                $date = now()->subMonths($i);
                $monthOptions[] = [
                    'value' => $date->format('m'),
                    'year' => $date->format('Y'),
                    'label' => $date->format('F Y'),
                    'selected' => ($date->format('m') == $selectedMonth && $date->format('Y') == $selectedYear)
                ];
            }

            $page_title = "Attendance Management - {$user->name}";
            $userid = $id;

            // Get week off configuration
            $weekOffConfig = [
                'type' => AttendanceService::WEEK_OFF_TYPE,
                'fixed_day' => AttendanceService::FIXED_WEEK_OFF_DAY,
                'rotational_days' => AttendanceService::ROTATIONAL_WORK_DAYS,
            ];

            return view('hr_payroll.attendance.index', compact(
                'user',
                'calendar',
                'stats',
                'monthOptions',
                'selectedMonth',
                'selectedYear',
                'page_title',
                'userid',
                'employee_code',
                'weekOffConfig'
            ));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Employee not found: ' . $e->getMessage());
        }
    }

    /**
     * Store manual attendance entry
     */
    public function store(Request $request, $id, $employee_code)
    {
        // Inline validation
        $request->validate([
            'attendance_date' => 'required|date|before_or_equal:today',
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i|after:check_in_time',
            'status' => 'required|in:P,A,WO,PH,CL,EL,ML,OD,LOP,HD',
            'remarks' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            // Check if attendance already exists for this date
            $existingAttendance = Attendance::where('user_id', $id)
                ->where('attendance_date', $request->attendance_date)
                ->first();

            if ($existingAttendance) {
                return redirect()->back()->with('error', 'Attendance for this date already exists. Please update instead.');
            }

            $attendanceDate = Carbon::parse($request->attendance_date);
            
            // Initialize variables
            $checkInTime = null;
            $checkOutTime = null;
            $checkInDateTime = null;
            $checkOutDateTime = null;
            $workingHours = null;
            $lateMinutes = 0;
            $earlyOutMinutes = 0;
            $overtimeMinutes = 0;

            // Only calculate times if status requires it (P, HD, OD, LOP)
            if (in_array($request->status, ['P', 'HD', 'OD', 'LOP']) && $request->check_in_time) {
                $checkInTime = $request->check_in_time;
                $checkOutTime = $request->check_out_time;
                $checkInDateTime = Carbon::parse($request->attendance_date . ' ' . $request->check_in_time);
                $checkOutDateTime = $request->check_out_time 
                    ? Carbon::parse($request->attendance_date . ' ' . $request->check_out_time) 
                    : null;

                // Calculate working hours
                if ($checkOutDateTime) {
                    $workingHours = $checkOutDateTime->diffInMinutes($checkInDateTime) / 60;
                    
                    // For half day, cap at 4.5 hours
                    if ($request->status === 'HD' && $workingHours > 4.5) {
                        $workingHours = 4.5;
                    }
                }

                // Calculate late minutes
                $officeStartTime = Carbon::parse($request->attendance_date . ' ' . self::OFFICE_START_TIME);
                $lateMinutes = $checkInDateTime->greaterThan($officeStartTime) 
                    ? $checkInDateTime->diffInMinutes($officeStartTime) 
                    : 0;

                // Calculate early out and overtime
                if ($checkOutDateTime) {
                    $officeEndTime = Carbon::parse($request->attendance_date . ' ' . self::OFFICE_END_TIME);
                    $earlyOutMinutes = $checkOutDateTime->lessThan($officeEndTime) 
                        ? $officeEndTime->diffInMinutes($checkOutDateTime) 
                        : 0;
                    $overtimeMinutes = $checkOutDateTime->greaterThan($officeEndTime) 
                        ? $checkOutDateTime->diffInMinutes($officeEndTime) 
                        : 0;
                }
            }

            // Check if this is a week off day with punch - convert to Present
            $isWeekOff = $this->attendanceService->isFixedWeekOff($attendanceDate) || 
                         $this->attendanceService->isRotationalWeekOff($id, $attendanceDate);
            
            if ($isWeekOff && $request->status === 'WO' && $request->check_in_time) {
                // Week off with punch = Present (or can be marked as OT)
                $request->merge(['status' => 'P']);
            }

            // Create attendance record
            Attendance::create([
                'user_id' => $id,
                'attendance_date' => $attendanceDate->format('Y-m-d'),
                'check_in_time' => $checkInTime,
                'check_out_time' => $checkOutTime,
                'check_in_datetime' => $checkInDateTime,
                'check_out_datetime' => $checkOutDateTime,
                'working_hours' => $workingHours ? round($workingHours, 2) : null,
                'status' => $request->status,
                'late_minutes' => $lateMinutes,
                'early_out_minutes' => $earlyOutMinutes,
                'overtime_minutes' => $overtimeMinutes,
                'remarks' => $request->remarks,
                'check_in_ip' => $request->ip(),
                'is_manual' => 1,
                'marked_by_id' => Auth::id(),
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Attendance added successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to add attendance: ' . $e->getMessage());
        }
    }

    /**
     * Update attendance record
     */
    public function update(Request $request, $id, $employee_code, $attendance_id)
    {
        // Inline validation
        $request->validate([
            'attendance_date' => 'required|date|before_or_equal:today',
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i|after:check_in_time',
            'status' => 'required|in:P,A,WO,PH,CL,EL,ML,OD,LOP,HD',
            'remarks' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $attendance = Attendance::where('id', $attendance_id)
                ->where('user_id', $id)
                ->firstOrFail();

            // Check if attendance date changed and new date already has record
            if ($request->attendance_date != $attendance->attendance_date) {
                $existingAttendance = Attendance::where('user_id', $id)
                    ->where('attendance_date', $request->attendance_date)
                    ->where('id', '!=', $attendance_id)
                    ->first();

                if ($existingAttendance) {
                    return redirect()->back()->with('error', 'Attendance for the new date already exists.');
                }
            }

            $attendanceDate = Carbon::parse($request->attendance_date);
            
            // Initialize variables
            $checkInTime = null;
            $checkOutTime = null;
            $checkInDateTime = null;
            $checkOutDateTime = null;
            $workingHours = null;
            $lateMinutes = 0;
            $earlyOutMinutes = 0;
            $overtimeMinutes = 0;

            // Only calculate times if status requires it
            if (in_array($request->status, ['P', 'HD', 'OD', 'LOP']) && $request->check_in_time) {
                $checkInTime = $request->check_in_time;
                $checkOutTime = $request->check_out_time;
                $checkInDateTime = Carbon::parse($request->attendance_date . ' ' . $request->check_in_time);
                $checkOutDateTime = $request->check_out_time 
                    ? Carbon::parse($request->attendance_date . ' ' . $request->check_out_time) 
                    : null;

                // Calculate working hours
                if ($checkOutDateTime) {
                    $workingHours = $checkOutDateTime->diffInMinutes($checkInDateTime) / 60;
                    
                    // For half day, cap at 4.5 hours
                    if ($request->status === 'HD' && $workingHours > 4.5) {
                        $workingHours = 4.5;
                    }
                }

                // Calculate late minutes
                $officeStartTime = Carbon::parse($request->attendance_date . ' ' . self::OFFICE_START_TIME);
                $lateMinutes = $checkInDateTime->greaterThan($officeStartTime) 
                    ? $checkInDateTime->diffInMinutes($officeStartTime) 
                    : 0;

                // Calculate early out and overtime
                if ($checkOutDateTime) {
                    $officeEndTime = Carbon::parse($request->attendance_date . ' ' . self::OFFICE_END_TIME);
                    $earlyOutMinutes = $checkOutDateTime->lessThan($officeEndTime) 
                        ? $officeEndTime->diffInMinutes($checkOutDateTime) 
                        : 0;
                    $overtimeMinutes = $checkOutDateTime->greaterThan($officeEndTime) 
                        ? $checkOutDateTime->diffInMinutes($officeEndTime) 
                        : 0;
                }
            }

            // Update attendance record
            $attendance->update([
                'attendance_date' => $attendanceDate->format('Y-m-d'),
                'check_in_time' => $checkInTime,
                'check_out_time' => $checkOutTime,
                'check_in_datetime' => $checkInDateTime,
                'check_out_datetime' => $checkOutDateTime,
                'working_hours' => $workingHours ? round($workingHours, 2) : null,
                'status' => $request->status,
                'late_minutes' => $lateMinutes,
                'early_out_minutes' => $earlyOutMinutes,
                'overtime_minutes' => $overtimeMinutes,
                'remarks' => $request->remarks,
                'updated_by_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Attendance updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update attendance: ' . $e->getMessage());
        }
    }

    /**
     * Delete attendance record
     */
    public function destroy($id, $employee_code, $attendance_id)
    {
        DB::beginTransaction();
        try {
            $attendance = Attendance::where('id', $attendance_id)
                ->where('user_id', $id)
                ->firstOrFail();

            $attendance->delete();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Attendance deleted successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete attendance: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get attendance details for editing
     */
    public function edit($id, $employee_code, $attendance_id)
    {
        try {
            $attendance = Attendance::where('id', $attendance_id)
                ->where('user_id', $id)
                ->firstOrFail();

            return response()->json([
                'attendance_date' => Carbon::parse($attendance->attendance_date)->format('d-m-Y'),
                'check_in_time' => $attendance->check_in_time,
                'check_out_time' => $attendance->check_out_time,
                'status' => $attendance->status,
                'remarks' => $attendance->remarks,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Attendance record not found'
            ], 404);
        }
    }

    /**
     * Export attendance to Excel
     */
    public function export(Request $request, $id, $employee_code)
    {
        try {
            $user = User::findOrFail($id);
            $month = $request->input('month', now()->format('m'));
            $year = $request->input('year', now()->format('Y'));

            $fileName = "attendance_{$user->name}_{$year}_{$month}.xlsx";

            return Excel::download(
                new AttendanceExport($id, $year, $month), 
                $fileName
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to export attendance: ' . $e->getMessage());
        }
    }

    /**
     * Import attendance from Excel
     */
    public function import(Request $request, $id, $employee_code)
    {
        $request->validate([
            'import_file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        DB::beginTransaction();
        try {
            $import = new AttendanceImport($id);
            Excel::import($import, $request->file('import_file'));

            DB::commit();
            
            $summary = $import->getSummary();
            
            return redirect()->back()->with('success', 
                "Import completed! Imported: {$summary['imported']}, Skipped: {$summary['skipped']}, Failed: {$summary['failed']}"
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to import attendance: ' . $e->getMessage());
        }
    }

    /**
     * Auto mark week offs
     */
    public function autoMarkWeekOffs(Request $request, $id, $employee_code)
    {
        try {
            $month = $request->input('month', now()->format('m'));
            $year = $request->input('year', now()->format('Y'));

            $markedCount = $this->attendanceService->autoMarkWeekOffs($id, $year, $month);

            return redirect()->back()->with('success', "Auto-marked {$markedCount} week off days");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to auto-mark week offs: ' . $e->getMessage());
        }
    }
}