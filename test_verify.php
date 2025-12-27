<?php

use App\Models\User;

$user = User::latest()->first();

if (!$user) {
    echo "No user found.\n";
    exit;
}

echo "Checking user: " . $user->email . "\n";
echo "Current Status: " . ($user->hasVerifiedEmail() ? "VERIFIED" : "NOT VERIFIED") . "\n";

if (!$user->hasVerifiedEmail()) {
    echo "Attempting to manually mark as verified...\n";
    $user->markEmailAsVerified();
    $user->refresh();
    echo "New Status: " . ($user->hasVerifiedEmail() ? "VERIFIED (Fixed)" : "STILL NOT VERIFIED (Error)") . "\n";
} else {
    echo "User was already verified.\n";
}
