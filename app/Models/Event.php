<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'location',
        'latitude',
        'longitude',
        'service',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'description',
        'status',
        'checkin_token',
    ];

    // 👇 Add this section to automatically treat these as Carbon dates
    protected $casts = [
        'start_date' => 'datetime',
        'end_date'   => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function volunteers()
    {
        return $this->belongsToMany(User::class, 'event_volunteer', 'event_id', 'volunteer_id')
                    ->withPivot('attended', 'check_in_time', 'status', 'decline_requested', 'request_confirmed')
                    ->withTimestamps();
    }
}
