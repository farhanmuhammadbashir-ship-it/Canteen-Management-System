<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// REMOVE: use Spatie\Permission\Traits\HasRoles; <--- THIS LINE IS THE PROBLEM

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // This is the simple 'role' column we added to the migration
        'approved',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'approved' => 'boolean',
    ];

    // Helper method for Role-Based System (using the simple 'role' column)
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isApproved()
    {
        return (bool) $this->approved;
    }
}