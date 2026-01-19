<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('registration.user', 'registration.event')->get();
        return view('attendances.index', compact('attendances'));
    }

    public function checkIn(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string',
            'department' => 'required|in:SITE,SNAHS,SBAHM,SASTE',
        ]);

        $originalName = trim($request->name);
        $nameLower = strtolower($originalName);
        $user = User::whereRaw('LOWER(name) = ?', [$nameLower])
                    ->where('department', $request->department)
                    ->first();

        if (!$user) {
            // Generate a unique email
            $baseEmail = strtolower(str_replace(' ', '.', $originalName)) . '@example.com';
            $email = $baseEmail;
            $counter = 1;
            while (User::where('email', $email)->exists()) {
                $email = str_replace('@example.com', $counter . '@example.com', $baseEmail);
                $counter++;
            }
            $user = User::create([
                'name' => $originalName,
                'email' => $email,
                'password' => bcrypt('password'),
                'department' => $request->department,
            ]);
        }

        $registration = Registration::where('user_id', $user->id)
                                    ->where('event_id', $request->event_id)
                                    ->first();

        if (!$registration) {
            $registration = Registration::create([
                'user_id' => $user->id,
                'event_id' => $request->event_id,
                'qr_code' => uniqid(),
                'status' => 'confirmed',
                'registered_at' => now(),
            ]);
            // Create attendance record
            Attendance::create([
                'registration_id' => $registration->id,
                'status' => 'absent',
            ]);
        }

        $attendance = $registration->attendance;

        if (!$attendance) {
            return redirect()->back()->with('error', 'Attendance record not found');
        }

        $now = now();
        $event = $registration->event;

        if ($event->start_date) {
            $start_time = $event->start_date->setTimeFromTimeString($event->start_time ?? '00:00');
            $status = $now->greaterThan($start_time->addMinutes(15)) ? 'late' : 'present';
        } else {
            $status = 'present';
        }

        $attendance->update([
            'check_in_time' => $now,
            'status' => $status,
        ]);

        $event = Event::find($request->event_id);
        $attendances = Attendance::whereHas('registration', function($q) use ($request) {
            $q->where('event_id', $request->event_id);
        })->with('registration.user')->get();

        return view('attendance.checkin', compact('event', 'attendances'))->with('success', 'Checked in successfully. Status: ' . $status);
    }

    public function delete(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->back()->with('success', 'Attendance record deleted.');
    }

    public function showCheckIn()
    {
        return view('attendance.checkin');
    }
}