<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\Attendance;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // For demo purposes, show admin dashboard
        $totalEvents = Event::count();
        $totalRegistrations = Registration::count();
        $totalAttendances = Attendance::where('status', 'present')->count();
        return view('dashboard.admin', compact('totalEvents', 'totalRegistrations', 'totalAttendances'));
    }
}