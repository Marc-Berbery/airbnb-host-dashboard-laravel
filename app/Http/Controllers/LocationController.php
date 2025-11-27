<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class LocationController extends Controller
{
    public function index()
    {
        return view('locations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        Location::create($request->all());

        return redirect()->route('locations.index')->with('success', 'Location saved successfully!');
    }

    public function list()
    {
        $property = Property::all();
        return view('locations.index', compact('property'));
    }
}

