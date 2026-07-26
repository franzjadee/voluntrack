<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle($request, Closure $next, $role = null)
{
    $user = Auth::user();
    
    if (!$user) {
        return redirect('/login');
    }
        
    if (!$user->admin_status) {
        abort(403, 'Unauthorized access.');
    }

    // Optional extra check for head_admin
    if ($role === 'head' && !$user->head_admin) {
        abort(403, 'Unauthorized access.');
    }

    return $next($request);
}

}
