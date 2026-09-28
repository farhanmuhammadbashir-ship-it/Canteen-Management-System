<?php
// app/Http/Controllers/Admin/ItemController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    // Display a listing of the resource.
    public function index()
    {
        $items = Item::with('category')->latest()->paginate(10);
        return view('admin.items.index', compact('items'));
    }

    // Show the form for creating a new resource.
    public function create()
    {
        $categories = Category::all(); // Load all categories for admin to choose
        return view('admin.items.create', compact('categories'));
    }

    // Store a newly created resource in storage. (IMAGE UPLOAD & VALIDATION)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|unique:items|max:255',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0.01',
            'is_available' => 'nullable',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // FILE VALIDATION (2MB Max)
        ]);

        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('items', 'public');
        }

        Item::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'is_available' => $request->boolean('is_available'),
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.items.index')->with('success', 'Item created successfully!');
    }

    // Show the form for editing the specified resource.
    public function edit(Item $item)
    {
        $categories = Category::all(); // Load all categories for admin
        return view('admin.items.edit', compact('item', 'categories'));
    }

    // Update the specified resource in storage.
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|max:255|unique:items,name,'.$item->id,
            'description' => 'nullable',
            'price' => 'required|numeric|min:0.01',
            'is_available' => 'nullable',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $item->image;

        if ($request->hasFile('image_file')) {
            // Delete old image
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            // Upload new image
            $imagePath = $request->file('image_file')->store('items', 'public');
        }

        $item->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'is_available' => $request->boolean('is_available'),
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.items.index')->with('success', 'Item updated successfully!');
    }

    // Remove the specified resource from storage.
    public function destroy(Item $item)
    {
        // Delete image file from storage
        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return redirect()->route('admin.items.index')->with('success', 'Item deleted successfully!');
    }

    // SEARCH & FILTER FUNCTIONALITY (AJAX API)
    public function search(Request $request)
    {
        $query = $request->get('q');
        $category_id = $request->get('category_id');

        $items = Item::with('category')
            ->where('is_available', true)
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', '%'.$query.'%')
                  ->orWhere('description', 'like', '%'.$query.'%');
            })
            ->when($category_id, function ($q) use ($category_id) {
                $q->where('category_id', $category_id);
            })
            ->latest()
            ->get();

        return response()->json($items);
    }

    // API endpoint for user dashboard AJAX
    public function apiIndex(Request $request)
    {
        $validated = $request->validate([
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'search' => ['nullable', 'string', 'max:100'],
            'available' => ['nullable', 'boolean'],
        ]);

        $category_id = $validated['category'] ?? null;
        $query = $validated['search'] ?? null;
        $available = $validated['available'] ?? true;

        $items = Item::with('category')
            ->when($available, function ($q) {
                $q->where('is_available', true);
            })
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', '%'.$query.'%')
                  ->orWhere('description', 'like', '%'.$query.'%');
            })
            ->when($category_id && $category_id != 'all', function ($q) use ($category_id) {
                $q->where('category_id', $category_id);
            })
            ->latest()
            ->limit(100)
            ->get();

        return response()->json($items);
    }
}