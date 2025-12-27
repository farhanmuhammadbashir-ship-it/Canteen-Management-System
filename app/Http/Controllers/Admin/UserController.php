<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\UserApproved;
use App\Notifications\UserDisapproved;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')->get();
        return view('admin.users.index', compact('users'));
    }

    public function approve(User $user)
    {
        $user->update(['approved' => true]);
        $user->notify(new UserApproved());
        return redirect()->route('admin.users.index')->with('success', 'User approved successfully.');
    }

    public function disapprove(User $user)
    {
        $user->update(['approved' => false]);
        $user->notify(new UserDisapproved());
        return redirect()->route('admin.users.index')->with('success', 'User disapproved successfully.');
    }
}
