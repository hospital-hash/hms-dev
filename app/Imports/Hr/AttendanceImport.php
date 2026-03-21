<?php

namespace App\Imports\Hr;

use App\Models\HR_Payroll\Attendance;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendanceImport implements ToModel, WithHeadingRow, WithValidation
{
    protected $userId;
    protected $imported = 0;
    protected $skipped = 0;
    protected $failed = 0;

    public function __construct($userId)
    {
        $this->userId = $userId;
    }

    /**
     * Process each row
     */
    public function model(array $row)
    {
        try {
            // Parse date (expecting format: dd-mm-yyyy or d-m-yyyy)
            $attendanceDate = $this->parseDate($row['date']);

            if (!$attendanceDate) {
                $this->failed++;
                return null;
            }

            // Check if attendance already exists
            $existing = Attendance::where('user_id', $this->userId)
                ->where('attendance_date', $attendanceDate)
                ->first();

            if ($existing) {
                $this->skipped++;
                return null;
            }

            // Parse times
            $checkInTime = $this->parseTime($row['check_in_time']);
            $checkOutTime = $this->parseTime($row['check_out_time']);

            if (!$checkInTime) {
                $this->failed++;
                return null;
            }

            // Calculate working hours
            $workingHours = null;
            if ($checkOutTime) {
                $checkIn = Carbon::parse($attendanceDate . ' ' . $checkInTime);
                $checkOut = Carbon::parse($attendanceDate . ' ' . $checkOutTime);
                $workingHours = $checkOut->diffInMinutes($checkIn) / 60;
            }

            // Calculate late/early/overtime
            $officeStartTime = '09:00:00';
            $officeEndTime = '18:00:00';

            $checkInDateTime = Carbon::parse($attendanceDate . ' ' . $checkInTime);
            $officeStart = Carbon::parse($attendanceDate . ' ' . $officeStartTime);
            
            $lateMinutes = $checkInDateTime->greaterThan($officeStart) 
                ? $checkInDateTime->diffInMinutes($officeStart) 
                : 0;

            $earlyOutMinutes = 0;
            $overtimeMinutes = 0;

            if ($checkOutTime) {
                $checkOutDateTime = Carbon::parse($attendanceDate . ' ' . $checkOutTime);
                $officeEnd = Carbon::parse($attendanceDate . ' ' . $officeEndTime);

                $earlyOutMinutes = $checkOutDateTime->lessThan($officeEnd) 
                    ? $officeEnd->diffInMinutes($checkOutDateTime) 
                    : 0;

                $overtimeMinutes = $checkOutDateTime->greaterThan($officeEnd) 
                    ? $checkOutDateTime->diffInMinutes($officeEnd) 
                    : 0;
            }

            // Parse status
            $status = strtoupper(trim($row['status'] ?? 'P'));
            $validStatuses = ['P', 'A', 'WO', 'PH', 'CL', 'EL', 'ML', 'OD', 'LOP', 'HD'];
            if (!in_array($status, $validStatuses)) {
                $status = 'P'; // Default to Present
            }

            $this->imported++;

            return new Attendance([
                'user_id' => $this->userId,
                'attendance_date' => $attendanceDate,
                'check_in_time' => $checkInTime,
                'check_out_time' => $checkOutTime,
                'check_in_datetime' => Carbon::parse($attendanceDate . ' ' . $checkInTime),
                'check_out_datetime' => $checkOutTime ? Carbon::parse($attendanceDate . ' ' . $checkOutTime) : null,
                'working_hours' => $workingHours ? round($workingHours, 2) : null,
                'status' => $status,
                'late_minutes' => $lateMinutes,
                'early_out_minutes' => $earlyOutMinutes,
                'overtime_minutes' => $overtimeMinutes,
                'remarks' => $row['remarks'] ?? null,
                'is_manual' => 1,
                'marked_by_id' => Auth::id(),
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);
        } catch (\Exception $e) {
            $this->failed++;
            return null;
        }
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'date' => 'required',
            'check_in_time' => 'required',
        ];
    }

    /**
     * Parse date from various formats
     */
    private function parseDate($date)
    {
        try {
            // Try dd-mm-yyyy format
            if (preg_match('/^(\d{1,2})-(\d{1,2})-(\d{4})$/', $date, $matches)) {
                return Carbon::createFromFormat('d-m-Y', $date)->format('Y-m-d');
            }

            // Try other formats
            return Carbon::parse($date)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Parse time from various formats
     */
    private function parseTime($time)
    {
        if (empty($time) || $time == '-') {
            return null;
        }

        try {
            return Carbon::parse($time)->format('H:i');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get import summary
     */
    public function getSummary()
    {
        return [
            'imported' => $this->imported,
            'skipped' => $this->skipped,
            'failed' => $this->failed,
        ];
    }
}