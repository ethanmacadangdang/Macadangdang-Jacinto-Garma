<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function eventReport(Event $event)
    {
        $attendances = $event->attendances()->with('registration.user')->get();
        return view('reports.event', compact('event', 'attendances'));
    }

    public function userReport(User $user)
    {
        $attendances = Attendance::whereHas('registration', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with('registration.event')->get();
        return view('reports.user', compact('user', 'attendances'));
    }

    public function exportEvent(Event $event, $format)
    {
        $attendances = $event->attendances()->with('registration.user')->get();

        if ($format == 'excel') {
            return Excel::download(new EventAttendanceExport($attendances), 'event_attendance.xlsx');
        } elseif ($format == 'pdf') {
            $pdf = Pdf::loadView('reports.event_pdf', compact('event', 'attendances'));
            return $pdf->download('event_attendance.pdf');
        }
    }
}