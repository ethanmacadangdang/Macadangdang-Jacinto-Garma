<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EventAttendanceExport implements FromCollection, WithHeadings
{
    protected $attendances;

    public function __construct($attendances)
    {
        $this->attendances = $attendances;
    }

    public function collection()
    {
        return $this->attendances->map(function ($attendance) {
            return [
                'Name' => $attendance->registration->user->name,
                'Email' => $attendance->registration->user->email,
                'Status' => $attendance->status,
                'Check In' => $attendance->check_in_time,
                'Check Out' => $attendance->check_out_time,
            ];
        });
    }

    public function headings(): array
    {
        return ['Name', 'Email', 'Status', 'Check In', 'Check Out'];
    }
}