<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Models\User;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Mail;
use Illuminate\Auth\Notifications\VerifyEmail;

use Illuminate\Auth\Events\Verified;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

use Barryvdh\DomPDF\Facade\Pdf;

// Welcome (public)
Route::get('/', function () {
    return view('welcome'); 
})->name('welcome');

Route::get('/account-archived', function () {
    return view('auth.account_archived');
})->name('account.archived');

Route::post('/forgot-password', [AuthController::class, 'sendTemporaryPassword'])->name('password.email');

Route::view('/terms', 'terms')->name('terms');

// Login routes (public)
Route::get('/login', function () {
    return view('login');
})->name('login.form');

Route::post('/login', [AuthController::class, 'login'])->name('login');

// Register (public)
Route::post('/register', [AuthController::class, 'register'])->name('register');

// Logout (requires login)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Email verification notice (requires login)
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('message', 'Verification link sent!');
    })->middleware('throttle:6,1')->name('verification.send');

    // Attendance token route
    Route::get('attendance/checkin-event/{token}', [AttendanceController::class, 'checkinWithToken'])
        ->name('volunteer.attendance.token');
});

// Email verification route — works even if user is logged out
Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
    $user = User::findOrFail($id);

    // Auto-login the user
    Auth::login($user);

    // Fulfill email verification
    if (!$user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
        event(new Verified($user));
    }

    return redirect()->route('user_dashboard')->with('verified', true);
})->middleware('signed')->name('verification.verify');

// ADMIN ROUTES — require login, admin, verified
Route::middleware(['auth', 'is_admin', 'verified'])->group(function () {
    // Pages
    Route::get('/admin_dashboard', [EventController::class, 'dashboard'])->name('admin_dashboard');
    Route::get('/admin/eventmap', [EventController::class, 'eventMap'])->name('admin_eventmap');
    Route::get('/admin_profile', function () {
        $currentUser = auth()->user(); 
        return view('admin_view.profile', compact('currentUser'));
    })->name('admin_profile');
    Route::get('/admin_profile/past-deployments', [ProfileController::class, 'userPastDeployments'])->name('admin.pastDeployments');

    // Attendance
    Route::get('admin/event/{event}/attendance', [AttendanceController::class, 'show'])
        ->name('admin_attendance.show');
    Route::post('admin/event/{event}/attendance', [AttendanceController::class, 'update'])
        ->name('admin_attendance.update');
    Route::post('/admin/event/{event}/attendance/{volunteer}/confirm', [AttendanceController::class, 'confirm'])
        ->name('admin_attendance.confirm'); 

    // Volunteers
    Route::get('/admin_volunteer', [VolunteerController::class, 'index'])->name('admin_volunteer');
    Route::get('/admin/volunteer/{id}', [VolunteerController::class, 'show'])->name('admin_volunteer.show');
    Route::get('/admin_volunteer/{id}/edit', [VolunteerController::class, 'edit'])->name('admin_volunteer.edit');
    Route::post('/admin/volunteers/{id}/update', [VolunteerController::class, 'update'])->name('admin_volunteer.update');
    Route::post('/admin/volunteers/{id}/archive', [VolunteerController::class, 'archive'])->name('admin_volunteer.archive');
    Route::post('/volunteers/{id}/reactivate', [VolunteerController::class, 'reactivate'])->name('admin_volunteer.reactivate');
    Route::get('/admin/volunteers/archived', [VolunteerController::class, 'archived'])->name('admin_volunteer.archived');
    Route::get('/admin/volunteer/{id}/past-deployments', [VolunteerController::class, 'volunteer_pastDeployments']);
    Route::get('/admin/volunteers/search', [VolunteerController::class, 'search'])->name('admin_volunteer.search');

    // Announcements
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('admin_announcement');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('admin_announcement.store');
    Route::get('/announcements/{id}/edit', [AnnouncementController::class, 'edit'])->name('admin_announcement.edit');
    Route::post('/admin/announcements/{id}/update', [AnnouncementController::class, 'update'])->name('admin_announcement.update');
    Route::post('/announcements/{id}/archive', [AnnouncementController::class, 'archive'])->name('admin_announcement.archive');
    Route::get('/admin/announcements/archived', [AnnouncementController::class, 'archived'])->name('admin_announcement.archived');

    // Profile
    Route::get('/admin/profile/edit', [ProfileController::class, 'edit'])->name('admin_profile.edit');
    Route::post('/admin/profile/update', [ProfileController::class, 'update'])->name('admin_profile.update');

    // Events
    Route::get('/admin/schedule', [EventController::class, 'index'])->name('admin_schedule');
    Route::post('/admin/schedule/store', [EventController::class, 'store'])->name('admin_schedule.store');
    Route::post('/admin/schedule/{id}/finish', [EventController::class, 'finish'])->name('admin_schedule.finish');
    Route::post('/admin/schedule/{id}/archive', [EventController::class, 'archive'])->name('admin_schedule.archive');
    Route::get('/admin/archived', [EventController::class, 'archived'])->name('admin_archived_events');
    Route::get('/admin/records', [EventController::class, 'records'])->name('admin_event_records');
    Route::post('/admin/schedule/{event}/assign-volunteers', [EventController::class, 'assignVolunteers'])
        ->name('admin_schedule.assignVolunteers');
    Route::delete('/admin/schedule/{event}/volunteer/{volunteer}', [EventController::class, 'removeVolunteer'])->name('admin_schedule.removeVolunteer');
    Route::post('/admin/schedule/check-overlap', [EventController::class, 'checkOverlap'])->name('admin_schedule.checkOverlap');
    Route::get('/admin/schedule/{event}/records-pdf', [EventController::class, 'generatePdf'])
        ->name('admin_schedule.records_pdf');
});

// Head admin routes
Route::middleware(['auth', 'is_admin:head', 'verified'])->group(function () {
    Route::get('/manage_admins', [UserController::class, 'manageAdmins'])->name('manage_admins');
    Route::patch('/admin/users/{user}/toggle-admin', [UserController::class, 'toggleAdmin'])->name('admin.users.toggle');
});

// USER ROUTES — require login & verified
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/user_dashboard', [EventController::class, 'dashboard'])->name('user_dashboard');
    Route::get('/user/eventmap', [EventController::class, 'eventMap'])->name('user_eventmap');
    Route::get('/user_announcement', [AnnouncementController::class, 'userIndex'])->name('user_announcement');

    Route::get('/user/profile/edit', [ProfileController::class, 'edit'])->name('user_profile.edit');
    Route::post('/user/profile/update', [ProfileController::class, 'update'])->name('user_profile.update');

    Route::get('/user_profile', [UserController::class, 'profile'])->name('user_profile');
    Route::get('/profile/past-deployments', [ProfileController::class, 'userPastDeployments'])->name('profile.pastDeployments');
});