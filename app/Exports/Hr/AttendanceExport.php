<?php

namespace App\Exports\Hr;

use App\Models\HR_Payroll\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $userId;
    protected $year;
    protected $month;

    public function __construct($userId, $year, $month)
    {
        $this->userId = $userId;
        $this->year = $year;
        $this->month = $month;
    }

    /**
     * Fetch data
     */
    public function collection()
    {
        return Attendance::where('user_id', $this->userId)
            ->whereYear('attendance_date', $this->year)
            ->whereMonth('attendance_date', $this->month)
            ->orderBy('attendance_date', 'asc')
            ->get();
    }

    /**
     * Define headings
     */
    public function headings(): array
    {
        return [
            'Date',
            'Day',
            'Check-in Time',
            'Check-out Time',
            'Working Hours',
            'Status',
            'Late Minutes',
            'Early Out Minutes',
            'Overtime Minutes',
            'Remarks',
        ];
    }

    /**
     * Map data to columns
     */
    public function map($attendance): array
    {
        $date = Carbon::parse($attendance->attendance_date);
        
        return [
            $date->format('d-m-Y'),
            $date->format('l'),
            $attendance->check_in_time ?? '-',
            $attendance->check_out_time ?? '-',
            $attendance->working_hours ?? '-',
            ucfirst(str_replace('_', ' ', $attendance->status)),
            $attendance->late_minutes,
            $attendance->early_out_minutes,
            $attendance->overtime_minutes,
            $attendance->remarks ?? '-',
        ];
    }

    /**
     * Apply styles
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4CAF50']
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true],
            ],
        ];
    }

    /**
     * Set column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 15,
            'C' => 15,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 18,
            'I' => 18,
            'J' => 30,
        ];
    }
}