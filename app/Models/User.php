<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Notifications\CustomVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'username',
        'email',
        'service',
        'phone',
        'address',
        'password',
    ];

    protected $hidden = [
        'password',
        'admin_status',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'admin_status' => 'boolean',
    ];

    public function events()
{
    return $this->belongsToMany(Event::class, 'event_volunteer', 'volunteer_id', 'event_id')
                ->withPivot('attended', 'check_in_time', 'status', 'decline_requested', 'request_confirmed')
                ->withTimestamps();
}

    public function sendEmailVerificationNotification()
{
    $this->notify(new CustomVerifyEmail);
}
}
