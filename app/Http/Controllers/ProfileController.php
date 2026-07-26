<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
{
    $user = Auth::user();

    if ($user->is_admin) {
        // admin profile page
        return view('admin_view.profile_edit', compact('user'));
    } else {
        // user profile page
        return view('profile_edit', compact('user')); 
    }
}

    public function update(Request $request)
    {
        $user = Auth::user(); // or $currentUser if passed
    
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => ['nullable', 'regex:/^(09|\+639)\d{9}$/'],
            'password' => 'nullable|string|confirmed|min:6', // only validates if filled
        ]);
    
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
    
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
    
        $user->save();
    
        return back()->with('status', 'Profile updated successfully!');
    }


public function pastDeployments($id)
{
    $volunteer = User::with(['events' => function($query) {
        $query->withPivot('status', 'attended')
              ->orderBy('start_date', 'desc');
    }])->findOrFail($id);

    $pastEvents = $volunteer->events
        ->filter(fn($e) => $e->pivot->status !== 'pending') // exclude pending
        ->map(function($event) {
            return [
                'title' => $event->title,
                'location' => $event->location,
                'start_date' => $event->start_date,
                'attended' => $event->pivot->attended
            ];
        });

    return response()->json($pastEvents);
}

public function userPastDeployments()
{
    $user = auth()->user();

    $pastEvents = $user->events()
        ->withPivot('status', 'attended')
        ->orderBy('start_date', 'desc')
        ->get()
        ->filter(fn($e) => $e->pivot && $e->pivot->status !== 'pending') // check pivot exists
        ->map(function($event) {
            return [
                'title' => $event->title,
                'location' => $event->location,
                'start_date' => $event->start_date,
                'attended' => $event->pivot ? $event->pivot->attended : 0 // default 0 if missing
            ];
        });

    return response()->json($pastEvents);
}



}
