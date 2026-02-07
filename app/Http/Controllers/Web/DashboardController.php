<?php

namespace App\Http\Controllers\Web;

use App\Models\Chat;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    public function index()
    {
        if (Auth::check()) {

            $admins = User::where('role', 'Admin')->count();
            $users = User::where('role', 'User')->count();

            $chats= Chat::count();

            return view('backend.layouts.dashboard.index',
    compact('admins', 'users'));
        }else{
            return redirect()->back();
        }
    }
}
