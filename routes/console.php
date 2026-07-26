<?php

use Illuminate\Support\Facades\Artisan;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

Artisan::command('events:autofinish', function () {
    $now = Carbon::now();

    // Get all past events that are not yet finished
    $pastEvents = Event::where(function($q) use ($now) {
            $q->where('end_date', '<', $now->toDateString())
              ->orWhere(function($qq) use ($now) {
                  $qq->where('end_date', '=', $now->toDateString())
                     ->where('end_time', '<', $now->toTimeString());
              });
        })
        ->whereNotIn('status', ['finished', 'archived'])
        ->get();

    $finishedCount = 0;
    $absentCount = 0;

    foreach ($pastEvents as $event) {
        // Mark the event itself as finished
        $event->update(['status' => 'finished']);
        $finishedCount++;

        // Mark all volunteers with pending status and attended = 0 as absent
        $affected = DB::table('event_volunteer')
            ->where('event_id', $event->id)
            ->where('status', 'pending')
            ->where('attended', 0)
            ->update(['status' => 'absent']);

        $absentCount += $affected;

        $this->info("Event {$event->id}: $affected volunteer(s) marked absent.");
    }

    $this->info("✅ $finishedCount event(s) marked as finished.");
    $this->info("✅ $absentCount volunteer(s) marked as absent.");
});
