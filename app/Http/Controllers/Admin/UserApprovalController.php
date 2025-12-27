<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\UserApproved;
use App\Notifications\UserDisapproved;
use Illuminate\Http\RedirectResponse;

class UserApprovalController extends Controller
{
    public function approve(User $user): RedirectResponse
    {
        $user->approved = true;
        $user->save();

        $user->notify(new UserApproved());

        return redirect()->back()->with('status', 'User approved and notified.');
    }

    public function disapprove(User $user): RedirectResponse
    {
        $user->approved = false;
        $user->save();

        $user->notify(new UserDisapproved());

        return redirect()->back()->with('status', 'User disapproved and notified.');
    }
}
