<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Announcement;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\URL;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use Barryvdh\DomPDF\Facade\Pdf;

class EventController extends Controller
{
    // List all events
    public function index()
{
    $events = Event::with('volunteers')->orderBy('start_date', 'desc')->get();

    // Get all possible volunteers first
    $volunteers = User::with('events')
        ->where('status', 'Active') // match your case-sensitive value
        ->where(function ($query) {
            $query->where('archived', 0)->orWhereNull('archived');
        })
        ->get();

    return view('admin_view.schedule', compact('events', 'volunteers'));
}

    // Store a new event
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'location' => 'required|string',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'start_date' => 'required|date|after_or_equal:today',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'start_time' => 'required',
        'end_time' => 'required',
        'service' => 'required|string',
        'description' => 'nullable|string',
    ]);

    $startDate = $request->start_date;
    $endDate = $request->end_date ?: $startDate; // default to start_date if empty

    Event::create([
        'title' => $request->title,
        'location' => $request->location,
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
        'service' => $request->service,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'start_time' => $request->start_time,
        'end_time' => $request->end_time,
        'description' => $request->description,
        'status' => 'active',
        'checkin_token' => Str::uuid(), // ← generate unique token here
    ]);

    return redirect()->route('admin_schedule')->with('success', 'Event created successfully!');
}

    public function checkOverlap(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date ?: $startDate;
        $startTime = $request->start_time;
        $endTime = $request->end_time;

        $overlappingEvents = Event::where(function ($query) use ($startDate, $endDate, $startTime, $endTime) {
            $query->whereBetween('start_date', [$startDate, $endDate])
                ->orWhereBetween('end_date', [$startDate, $endDate])
                ->orWhere(function ($q) use ($startDate, $endDate, $startTime, $endTime) {
                    $q->where('start_date', '<=', $endDate)
                        ->where('end_date', '>=', $startDate)
                        ->where(function ($timeQuery) use ($startTime, $endTime) {
                            $timeQuery->whereBetween('start_time', [$startTime, $endTime])
                                    ->orWhereBetween('end_time', [$startTime, $endTime]);
                        });
                });
        })->get();

        return response()->json($overlappingEvents);
    }

    // Mark event as finished
    public function finish($id)
    {
        $event = Event::findOrFail($id);
        $event->status = 'finished';
        $event->save();

        return redirect()->route('admin_schedule')->with('success', 'Event marked as finished!');
    }
 
    // Archive event
    public function archive($id)
    {
        $event = Event::findOrFail($id);
        $event->status = 'archived';
        $event->save();

        return redirect()->route('admin_schedule')->with('success', 'Event archived successfully!');
    }

    public function getEventsForMap()
{
    $today = \Carbon\Carbon::today();

    $events = Event::whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->orderBy('start_date', 'desc')
        ->get([
            'id', 'title', 'location','description', 'latitude', 'longitude',
            'start_date', 'end_date', 'start_time', 'end_time', 'status'
        ]);

    $events = $events->transform(function ($event) use ($today) {
        $start = $event->start_date ? \Carbon\Carbon::parse($event->start_date) : $today;
        $end = $event->end_date ? \Carbon\Carbon::parse($event->end_date) : $start;

        if ($event->status === 'finished' || $event->status === 'archived') {
            $event->computed_status = 'Finished';
        } elseif ($event->status === 'active') {
            // Determine if the active event is upcoming or ongoing based on date range
            if ($today->lt($start)) {
                $event->computed_status = 'Upcoming';
            } elseif ($today->between($start, $end)) {
                $event->computed_status = 'Ongoing';
            } else {
                $event->computed_status = 'Finished';
            }
        } else {
            $event->computed_status = 'Unknown';
        }

        return $event;
    });

    $events = $events->filter(function ($event) {
        return in_array($event->computed_status, ['Upcoming', 'Ongoing']);
    })
    ->sortByDesc('start_date') // ✅ this ensures newest first
    ->values();

    return $events;
}



    public function eventMap()
    {
        $events = $this->getEventsForMap(); // reusable logic

        // Choose view based on user type
        if (auth()->user()->admin_status) {
            $view = 'admin_view.eventmap';
        } else {
            $view = 'user_view.eventmap';
        }

        return view($view, compact('events'));
    }

    public function volunteers()
{
    return $this->belongsToMany(User::class, 'event_volunteer', 'event_id', 'volunteer_id')
                ->withPivot('attended', 'check_in_time', 'status')
                ->withTimestamps();
}

    public function dashboard()
    {
        $user = auth()->user();
        $events = $this->getEventsForMap(); // only Upcoming/Ongoing events
    
        if ($user->admin_status) {
            // Admin dashboard (unchanged)
            $totalVolunteers = User::where('admin_status', false)->count();
    
            $volunteersPerMonth = User::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->where('admin_status', false) // exclude admins
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();
    
            $eventsPerMonth = Event::select(
                DB::raw('MONTH(start_date) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('start_date', now()->year)
            ->groupBy('month')
            ->pluck('count', 'month')
            ->toArray();

            $recentAttendance = Event::where('status', 'finished')
            ->orderBy('end_date', 'desc')
            ->take(3)
            ->withCount(['volunteers as attendees_count' => function ($query) {
                $query->where('event_volunteer.attended', true);
            }])
            ->get(['title', 'id']);

            $participation = DB::table('event_volunteer')
            ->selectRaw('
                SUM(CASE WHEN attended = 1 THEN 1 ELSE 0 END) as attended_count,
                SUM(CASE WHEN attended = 0 THEN 1 ELSE 0 END) as not_attended_count
            ')
            ->first();
    
            return view('admin_view.admin_dashboard', compact(
            'volunteersPerMonth',
            'eventsPerMonth',
            'events',
            'recentAttendance',
            'participation'
        ));
        } else {
            // User dashboard – only show assigned events that are Upcoming/Ongoing
            $assignedEventIds = $user->events()->pluck('events.id')->toArray();
            $schedules = $events->filter(fn($e) => in_array($e->id, $assignedEventIds));
    
            $eventsForMap = $schedules->values();

            return view('user_view.user_dashboard', [
                'schedules' => $schedules,
                'events' => $eventsForMap
            ]);
        }
    }



    public function assignForm($id)
{
    $event = Event::findOrFail($id);
    $volunteers = User::where('is_verified', true)->get(); // or your volunteer filter
    return view('admin_view.assign_volunteers', compact('event', 'volunteers'));
}

public function assignVolunteers(Request $request, $eventId)
{
    $event = Event::findOrFail($eventId);

    // Get selected volunteers
    $volunteerIds = $request->input('volunteers', []);

    if (empty($volunteerIds)) {
        return redirect()->back()->with('error', 'Please select at least one volunteer.');
    }

    // Attach new volunteers (ignore duplicates)
    foreach ($volunteerIds as $volunteerId) {
        $event->volunteers()->syncWithoutDetaching([
            $volunteerId => ['attended' => false]
        ]);
    }
    foreach ($volunteerIds as $volunteerId) {
    $event->volunteers()->syncWithoutDetaching([
        $volunteerId => [
            'attended' => false,
            'checkin_token' => Str::uuid(), // generates a unique token
        ]
    ]);
}

    return redirect()->back()->with('success', 'Volunteers successfully assigned to event.');
}


public function removeVolunteer($eventId, $volunteerId)
{
    $event = Event::findOrFail($eventId);

    // Check if volunteer attended this event via pivot table
    $attendance = $event->volunteers()
        ->where('users.id', $volunteerId)
        ->first();

    if ($attendance && $attendance->pivot->attended) {
        return redirect()->back()->with('error', 'You cannot remove a volunteer who has already attended this event.');
    }

    // Proceed with removal if not attended
    $event->volunteers()->detach($volunteerId);

    return redirect()->back()->with('success', 'Volunteer removed successfully.');
}

// EventController.php

public function records()
{
    // Get all finished events
    $events = Event::with('volunteers')->where('status', 'finished')->orderByDesc('start_date')->get();

    return view('admin_view.event_records', compact('events'));
}



public function archived()
{
    $archivedEvents = Event::with('volunteers') // ✅ include volunteers
        ->where('status', 'archived')
        ->orderBy('created_at', 'desc')
        ->get();

    return view('admin_view.events_archived', compact('archivedEvents'));
}

public function generatePdf($eventId)
{
    $requestedBy = auth()->user();
    
    $event = Event::with('volunteers')->findOrFail($eventId);

    $attended = $event->volunteers->where('pivot.attended', true);
    $absent   = $event->volunteers->where('pivot.attended', false);

    $pdf = Pdf::loadView('pdf.event_records', compact('event', 'attended', 'absent', 'requestedBy'));

    return $pdf->stream("{$event->title} Record.pdf");
}


}
