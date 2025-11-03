<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    // Show all tours
    public function index(Request $request)
{
    $query = \App\Models\Tour::query();

    // ✅ Search by name or location
    if ($request->has('search') && !empty($request->search)) {
        $query->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('location', 'like', '%' . $request->search . '%');
    }

    // ✅ Filter by price range
    if ($request->has('min_price') && !empty($request->min_price)) {
        $query->where('price', '>=', $request->min_price);
    }

    if ($request->has('max_price') && !empty($request->max_price)) {
        $query->where('price', '<=', $request->max_price);
    }

    $tours = $query->get();

    return view('tours.index', compact('tours'));
}


    // Show the create form
    public function create()
    {
        return view('tours.create');
    }

    // Store new tour
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            // store in storage/app/public/tours
            $imagePath = $request->file('image')->store('tours', 'public');
        }

        Tour::create([
            'name' => $request->name,
            'description' => $request->description,
            'location' => $request->location,
            'price' => $request->price,
            'image' => $imagePath,
        ]);

        return redirect()->route('tours.index')
            ->with('success', '🎉 Tour added successfully!');
    }
}
