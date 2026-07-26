<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;
use App\Mail\VerifyEmail;

class AuthController extends Controller
{
    // Login
    public function login(Request $request)
{
    $login_input = $request->email; // user entered username or email
    $password = $request->password;

    // Try to find user by username or email
    $user = User::where('username', $login_input)
                ->orWhere('email', $login_input)
                ->first();

    // Check if user exists and password matches
    if ($user && Hash::check($password, $user->password)) {

        // Block archived users
        if ($user->archived) {
            return redirect()->route('account.archived');
        }

        Auth::login($user);
        $request->session()->regenerate();

        // Redirect admin or normal user
        if ($user->admin_status) {
            return redirect()->route('admin_dashboard');
        }

        return redirect()->route('user_dashboard');
    }

    return back()
    ->withErrors(['email' => 'Invalid login details'], 'login')
    ->withInput();
}

    // Register
    public function register(Request $request)
{
    $validator = \Validator::make($request->all(), [
    'first_name' => 'required',
    'last_name' => 'required',
    'username' => 'required|unique:users',
    'password' => 'required|confirmed',
    'email' => 'required|email|unique:users',
    'service' => 'required|string',
    ]);

    if ($validator->fails()) {
        return back()
            ->withErrors($validator, 'register')
            ->withInput();
    }

    $user = User::create([
        'first_name' => $request->first_name,
        'last_name'  => $request->last_name,
        'username'   => $request->username,
        'password'   => Hash::make($request->password),
        'email'      => $request->email,
        'service'    => $request->service,
    ]);

    // ✅ Laravel email verification
    $user->sendEmailVerificationNotification();

    return back()->with('success', 'Account created! Please check your email to verify your account.');
}

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form');
    }
    
    public function sendTemporaryPassword(Request $request)
{
    $request->validate(['email' => 'required|email']);

    $user = User::where('email', $request->email)->first();
    if (!$user) {
        return back()->with('error', 'Email not found.');
    }

    // Generate a temporary password
    $tempPassword = Str::random(8);
    $user->password = Hash::make($tempPassword);
    $user->save();

    // Send email
    \Mail::to($user->email)->send(new \App\Mail\TemporaryPasswordMail($user, $tempPassword));

    return back()->with('status', 'Temporary password sent! Check your email.');
}

}
