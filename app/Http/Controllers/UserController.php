<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function profile()
    {
        $user = Auth::user(); // gets the currently logged-in user
        return view('user_view.profile', compact('user'));
    }
    
    public function manageAdmins()
    {
        $users = User::where('head_admin', 0) 
                     ->orderByDesc('admin_status') 
                     ->orderBy('first_name')      
                     ->get();
    
        return view('admin_view.manage_admins', compact('users'));
    }
    
        public function toggleAdmin(Request $request, User $user)
    {
        $user->admin_status = !$user->admin_status;
        $user->save();
    
        return redirect()->back()->with('success', 'Admin permission updated.');
    }

}