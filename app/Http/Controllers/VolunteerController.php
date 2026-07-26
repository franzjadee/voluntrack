<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    // Display all volunteers (non-admin users)
    public function index(Request $request)
{
    $query = User::where('admin_status', false)
                 ->where('archived', false);

    // Apply search if provided
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%");
        });
    }

    $volunteers = $query->paginate(10)->appends(['search' => $request->search]);

    return view('admin_view.volunteer', compact('volunteers'));
}

    public function archived()
{
    $volunteers = User::where('admin_status', false)
                      ->where('archived', true)
                      ->get();

    return view('admin_view.volunteer_archived', compact('volunteers'));
}

public function pastDeployments($id)
{
    $user = auth()->user();

    // Get past events (finished or archived)
    $pastEvents = $user->events()

        ->withPivot('attended', 'status')
        ->orderBy('start_date', 'desc')
        ->get()
        ->map(function($event) {
            return [
                'title' => $event->title,
                'location' => $event->location,
                'start_date' => $event->start_date,
                'end_date' => $event->end_date,
                'start_time' => $event->start_time,
                'end_time' => $event->end_time,
                'attended' => $event->pivot->attended, 
            ];
        });

    return response()->json($pastEvents);
}

public function volunteer_pastDeployments($id)
{
    $user = User::find($id);

    // Get past events (finished or archived)
    $pastEvents = $user->events()

        ->withPivot('attended', 'status')
        ->orderBy('start_date', 'desc')
        ->get()
        ->map(function($event) {
            return [
                'title' => $event->title,
                'location' => $event->location,
                'start_date' => $event->start_date,
                'end_date' => $event->end_date,
                'start_time' => $event->start_time,
                'end_time' => $event->end_time,
                'attended' => $event->pivot->attended, 
            ];
        });

    return response()->json($pastEvents);
}

public function search(Request $request)
{
    $term = $request->input('search');

    $volunteers = User::where('admin_status', false)
                      ->where('archived', false)
                      ->where(function($query) use ($term) {
                          $query->where('first_name', 'like', "%{$term}%")
                                ->orWhere('last_name', 'like', "%{$term}%");
                      })
                      ->paginate(10);

    // Return a Blade partial (just the table rows)
    return view('admin_view.partials.volunteer_table_rows', compact('volunteers'))->render();
}

    public function reactivate($id)
    {
        $volunteer = User::findOrFail($id);
        $volunteer->archived = false; // assuming you have an 'archived' boolean column
        $volunteer->status = 'Active';
        $volunteer->save();

        return redirect()->route('admin_volunteer.archived')->with('success', 'Account reactivated successfully!');
    }


    public function show($id)
{
    // load all events including pivot fields
    $volunteer = User::with(['events' => function($query) {
        $query->withPivot('status', 'attended', 'checkin_token', 'check_in_time');
    }])->findOrFail($id);

    return view('admin_view.volunteer_profile', compact('volunteer'));
}
    // Edit volunteer (show edit form)
    public function edit($id)
    {
        $volunteer = User::findOrFail($id);
        return view('admin_view.volunteer_edit', compact('volunteer'));
    }

    // Update volunteer (status and ultimatum)
    public function update(Request $request, $id)
    {
        $request->validate([
            'ultimatum' => 'required|boolean',
            'status' => 'required|string|in:Active,Inactive',
        ]);

        $volunteer = User::findOrFail($id);
        $volunteer->ultimatum = $request->ultimatum;
        $volunteer->status = $request->status;
        $volunteer->save();

        return redirect()->route('admin_volunteer')->with('success', 'Volunteer updated successfully!');
    }

    // Archive volunteer
    public function archive($id)
    {
        $volunteer = User::findOrFail($id);

        // Only allow archiving if volunteer is inactive and has ultimatum
        if ($volunteer->status !== 'Inactive' || !$volunteer->ultimatum) {
            return redirect()
                ->route('admin_volunteer')
                ->with('error', 'You can only archive volunteers who are inactive and have an ultimatum.');
        }

        $volunteer->archived = true;
        $volunteer->save();

        return redirect()
            ->route('admin_volunteer')
            ->with('success', 'Volunteer archived successfully.');
    }
}
