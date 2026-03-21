<?php

namespace App\Services\Hr;

use App\Models\HR_Payroll\Attendance;
use Carbon\Carbon;

class AttendanceService
{
    // Configuration
    const WEEK_OFF_TYPE = 'fixed'; // 'fixed' or 'rotational'
    const FIXED_WEEK_OFF_DAY = 0; // 0=Sunday, 1=Monday, ..., 6=Saturday
    const ROTATIONAL_WORK_DAYS = 6; // Work 6 days, then 1 week off

    /**
     * Check if date is a fixed week off
     */
    public function isFixedWeekOff($date)
    {
        $dayOfWeek = Carbon::parse($date)->dayOfWeek;
        return $dayOfWeek === self::FIXED_WEEK_OFF_DAY;
    }

    /**
     * Calculate if date should be rotational week off
     */
    public function isRotationalWeekOff($userId, $date)
    {
        $date = Carbon::parse($date);
        
        // Get last 6 days attendance
        $startDate = $date->copy()->subDays(self::ROTATIONAL_WORK_DAYS);
        
        $attendances = Attendance::where('user_id', $userId)
            ->whereBetween('attendance_date', [$startDate->format('Y-m-d'), $date->copy()->subDay()->format('Y-m-d')])
            ->orderBy('attendance_date', 'asc')
            ->get();

        // Check if last 6 days were all present
        if ($attendances->count() < self::ROTATIONAL_WORK_DAYS) {
            return false;
        }

        $continuousPresent = 0;
        foreach ($attendances as $attendance) {
            if (in_array($attendance->status, ['P', 'present'])) {
                $continuousPresent++;
            } else {
                $continuousPresent = 0; // Reset if not present
            }
        }

        return $continuousPresent >= self::ROTATIONAL_WORK_DAYS;
    }

    /**
     * Determine attendance status for a date
     */
    public function determineStatus($userId, $date, $hasPunch = false)
    {
        $date = Carbon::parse($date);

        // Check week off type
        if (self::WEEK_OFF_TYPE === 'fixed') {
            if ($this->isFixedWeekOff($date)) {
                // If punch exists on week off, it's Present (or can be OT)
                return $hasPunch ? 'P' : 'WO';
            }
        } elseif (self::WEEK_OFF_TYPE === 'rotational') {
            if ($this->isRotationalWeekOff($userId, $date)) {
                // If punch exists on rotational week off, it's Present (or can be OT)
                return $hasPunch ? 'P' : 'WO';
            }
        }

        // Default status based on punch
        return $hasPunch ? 'P' : 'A';
    }

    /**
     * Auto-mark week offs for a user in a month
     */
    public function autoMarkWeekOffs($userId, $year, $month)
    {
        $startOfMonth = Carbon::create($year, $month, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $markedCount = 0;

        for ($date = $startOfMonth->copy(); $date <= $endOfMonth; $date->addDay()) {
            // Check if attendance already exists
            $existingAttendance = Attendance::where('user_id', $userId)
                ->where('attendance_date', $date->format('Y-m-d'))
                ->first();

            if ($existingAttendance) {
                continue; // Skip if already marked
            }

            $shouldBeWeekOff = false;

            // Check fixed week off
            if (self::WEEK_OFF_TYPE === 'fixed' && $this->isFixedWeekOff($date)) {
                $shouldBeWeekOff = true;
            }

            // Check rotational week off
            if (self::WEEK_OFF_TYPE === 'rotational' && $this->isRotationalWeekOff($userId, $date)) {
                $shouldBeWeekOff = true;
            }

            if ($shouldBeWeekOff) {
                Attendance::create([
                    'user_id' => $userId,
                    'attendance_date' => $date->format('Y-m-d'),
                    'status' => 'WO',
                    'is_manual' => 1,
                    'marked_by_id' => auth()->id() ?? 1,
                    'created_by_id' => auth()->id() ?? 1,
                    'updated_by_id' => auth()->id() ?? 1,
                ]);
                $markedCount++;
            }
        }

        return $markedCount;
    }

    /**
     * Get status label
     */
    public function getStatusLabel($status)
    {
        $labels = [
            'P' => 'Present',
            'A' => 'Absent',
            'WO' => 'Week Off',
            'PH' => 'Public Holiday',
            'CL' => 'Casual Leave',
            'EL' => 'Earned Leave',
            'ML' => 'Medical Leave',
            'OD' => 'On Duty',
            'LOP' => 'Loss of Pay',
            'HD' => 'Half Day',
            // Legacy support
            'present' => 'Present',
            'absent' => 'Absent',
            'half_day' => 'Half Day',
            'late' => 'Late',
            'on_leave' => 'On Leave',
            'holiday' => 'Holiday',
        ];

        return $labels[$status] ?? ucfirst($status);
    }

    /**
     * Get status color
     */
    public function getStatusColor($status)
    {
        $colors = [
            'P' => 'success',
            'A' => 'danger',
            'WO' => 'secondary',
            'PH' => 'info',
            'CL' => 'warning',
            'EL' => 'primary',
            'ML' => 'danger',
            'OD' => 'info',
            'LOP' => 'danger',
            'HD' => 'warning',
        ];

        return $colors[$status] ?? 'secondary';
    }
}