<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with('user', 'event')->get();
        return view('registrations.index', compact('registrations'));
    }

    public function store(Request $request, Event $event)
    {
        if ($event->registrations()->count() >= $event->capacity) {
            // Add to waitlist
            $status = 'waitlist';
        } else {
            $status = 'registered';
        }

        $qr_code = Str::random(10);

        $registration = Registration::create([
            'user_id' => 1, // Default user
            'event_id' => $event->id,
            'status' => $status,
            'qr_code' => $qr_code,
            'registered_at' => now(),
        ]);

        // Create attendance record
        Attendance::create([
            'registration_id' => $registration->id,
            'status' => 'absent',
        ]);

        return redirect()->back()->with('success', 'Registered successfully');
    }

    public function destroy(Registration $registration)
    {
        if ($registration->user_id !== Auth::id()) {
            abort(403);
        }

        $registration->delete();
        return redirect()->back();
    }
}