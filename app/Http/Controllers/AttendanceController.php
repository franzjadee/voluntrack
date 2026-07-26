<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    // Show attendance page for admins
    public function show(Event $event)
    {
        $volunteers = $event->volunteers()->orderBy('first_name')->get();

        // Collect tokens for display, no new token generation
        $volunteers->each(function ($volunteer) {
            $pivot = $volunteer->pivot;
            if (!$pivot->checkin_token) {
                // This should rarely happen; optionally generate a token here if missing
                $pivot->checkin_token = (string) \Illuminate\Support\Str::uuid();
                DB::table('event_volunteer')
                    ->where('event_id', $pivot->event_id)
                    ->where('volunteer_id', $pivot->volunteer_id)
                    ->update(['checkin_token' => $pivot->checkin_token]);
            }
        });

        return view('admin_view.attendance', compact('event', 'volunteers'));
    }

    // QR check-in route
    // AttendanceController
public function checkinWithToken($token)
{
    $event = Event::where('checkin_token', $token)->firstOrFail();
    $user = auth()->user();

    // Make sure this volunteer is assigned to the event
    if (!$event->volunteers()->where('users.id', $user->id)->exists()) {
        return redirect()->route('user_dashboard')->with('error', 'You are not assigned to this event.');
    }

    $pivot = $event->volunteers()->where('users.id', $user->id)->first()->pivot;

    if ($pivot->attended) {
        return redirect()->route('user_dashboard')->with('success', 'You already checked in.');
    }

    // Mark attendance
    $event->volunteers()->updateExistingPivot($user->id, [
        'attended' => true,
        'status' => 'present',
        'check_in_time' => now(),
    ]);

    return redirect()->route('user_dashboard')->with('success', 'Attendance recorded!');
}


    // Optional: Admin can manually confirm attendance
    public function confirm($eventId, $volunteerId)
    {
        $event = Event::findOrFail($eventId);

        $event->volunteers()->updateExistingPivot($volunteerId, [
            'attended' => true,
            'status' => 'present',
            'check_in_time' => now(),
        ]);

        return redirect()->back()->with('success', 'Attendance confirmed!');
    }
}
