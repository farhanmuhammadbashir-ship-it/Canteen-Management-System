<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Redirect admin users to admin dashboard
        if (auth()->user() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $items = Item::with('category')->where('is_available', true)->get();
        $categories = Category::where('is_active', true)->get();

        return view('dashboard', compact('items', 'categories'));
    }
}