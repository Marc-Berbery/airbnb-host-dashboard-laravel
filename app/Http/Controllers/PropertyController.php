<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\Image;
use App\Models\Booking;

class PropertyController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $properties = Property::where('user_id', $user->id)->get();
        return view('properties.index', compact('properties'));
    }

    public function createInfo()
    {
        return view('properties.create-info');
    }

    public function storeInfo(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'type' => 'required|string|max:255',
        'space' => 'required|numeric|min:1',
        'pet_friendly' => 'nullable|boolean',
        'smoking_allowed' => 'nullable|boolean',
        'cancellation_policy' => 'required|string|in:flexible,moderate,strict',
        'amenities' => 'nullable|array',
        'amenities.*' => 'string|in:wifi,parking,pool,kitchen,air_conditioning,tv',
        'max_guests' => 'required|integer|min:1',
        'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Default toggle fields to 0 if not checked
    $validated['pet_friendly'] = $request->has('pet_friendly') ? 1 : 0;
    $validated['smoking_allowed'] = $request->has('smoking_allowed') ? 1 : 0;

    $imagePaths = [];
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $imagePaths[] = $image->store('properties', 'public');
        }
    }

    $propertyData = array_merge($validated, [
        'user_id' => Auth::id(),
        'images' => $imagePaths,
    ]);

    Session::put('property_info', $propertyData);

    return redirect('/properties/create/location');
}


    public function createLocation()
    {
        $propertyInfo = Session::get('property_info');
        if (!$propertyInfo) {
            return redirect('/properties/create/info')->with('error', 'Please complete the property info first.');
        }

        return view('properties.create-location', ['propertyInfo' => $propertyInfo]);
    }

    public function storeLocation(Request $request)
    {
        $validated = $request->validate([
            'location' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $propertyInfo = Session::get('property_info');
        if (!$propertyInfo) {
            return redirect('/properties/create/info')->with('error', 'Please complete the property info first.');
        }

        Session::put('property_info', array_merge($propertyInfo, $validated));

        return redirect('/properties/create/pricing');
    }

    public function createPricing()
    {
        $propertyInfo = Session::get('property_info');
        if (!$propertyInfo) {
            return redirect('/properties/create/info')->with('error', 'Please complete the property info first.');
        }

        return view('properties.create-pricing', ['propertyInfo' => $propertyInfo]);
    }

    public function storePricing(Request $request)
    {
        $validated = $request->validate([
            'price' => 'required|numeric|min:0',
            'cleaning_fee' => 'nullable|numeric|min:0',
            'security_deposit' => 'nullable|numeric|min:0',
        ]);

        $propertyInfo = Session::get('property_info');
        if (!$propertyInfo) {
            return redirect('/properties/create/info')->with('error', 'Please complete the property info first.');
        }

        // Convert amenities array to JSON if amenities exist
        if (isset($propertyInfo['amenities'])) {
            $propertyInfo['amenities'] = json_encode($propertyInfo['amenities']);
        }

        $property = Property::create(array_merge($propertyInfo, [
            'price' => $validated['price'],
            'cleaning_fee' => $validated['cleaning_fee'] ?? null,
            'security_deposit' => $validated['security_deposit'] ?? null,
        ]));

        // Save images
        if (!empty($propertyInfo['images'])) {
            foreach ($propertyInfo['images'] as $path) {
                $property->images()->create(['path' => $path]);
            }
        }

        Session::forget('property_info');

        return redirect('/properties')->with('success', 'Property created successfully!');
    }

    public function show($id)
    {
        $userId = Auth::id();
        $property = Property::with('images')->findOrFail($id);
        $totalEarnings = Booking::whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('status', 'accepted') // Filter only completed bookings
            ->with('property')
            ->get()
            ->sum(function ($booking) {
                $days = $booking->end_date->diffInDays($booking->start_date);
                $rentalEarnings = ($days * $booking->property->price) * 0.95; // 5% platform fee
    
                // Only add safety deposit for confirmed bookings
                $safetyDeposit = $booking->status == ('accepted' && $booking->end_date > now()) ? $booking->property->security_deposit : 0;

                return $rentalEarnings + $safetyDeposit;
            });
        return view('properties.show', compact('property','totalEarnings'));
    }

    public function destroy(Property $property)
    {
        if ($property->user_id != Auth::id()) {
            return redirect()->route('properties.index')->with('error', 'Unauthorized access');
        }

        $property->delete();
        return redirect()->route('properties.index')->with('success', 'Property deleted successfully.');
    }

    public function editInfo($id)
{
    $property = Property::findOrFail($id);

    // Ensure the logged-in user owns the property
    if ($property->user_id !== Auth::id()) {
        return redirect()->route('properties.index')->with('error', 'Unauthorized access');
    }

    return view('properties.edit-info', compact('property'));
}


public function updateInfo(Request $request, $id)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'type' => 'required|string|max:255',
        'space' => 'required|numeric|min:1',
        'cancellation_policy' => 'required|string|in:flexible,moderate,strict',
        'amenities' => 'nullable|array',
        'amenities.*' => 'string|in:wifi,parking,pool,kitchen,air_conditioning,tv',
        'max_guests' => 'required|integer|min:1',
        'price' => 'required|numeric|min:0',
        'cleaning_fee' => 'nullable|numeric|min:0',
        'security_deposit' => 'nullable|numeric|min:0',
        'pet_friendly' => 'nullable|in:0,1',
        'smoking_allowed' => 'nullable|in:0,1',
    ]);

    // Convert the input values to strict booleans
    $validated['pet_friendly'] = filter_var($request->input('pet_friendly'), FILTER_VALIDATE_BOOLEAN);
    $validated['smoking_allowed'] = filter_var($request->input('smoking_allowed'), FILTER_VALIDATE_BOOLEAN);

    $property = Property::findOrFail($id);

    // Handle amenities as JSON
    if (isset($validated['amenities'])) {
        $validated['amenities'] = json_encode($validated['amenities']);
    }

    $property->update($validated);

    return redirect()->route('properties.edit.location', $property->id)->with('success', 'Property updated successfully!');
}



public function editLocation($id)
{
    $property = Property::findOrFail($id);

    // Ensure the logged-in user owns the property
    if ($property->user_id !== Auth::id()) {
        return redirect()->route('properties.index')->with('error', 'Unauthorized access');
    }

    return view('properties.edit-location', compact('property'));
}

public function updateLocation(Request $request, $id)
{
    $validated = $request->validate([
        'location' => 'required|string|max:255',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    $property = Property::findOrFail($id);

    // Ensure the logged-in user owns the property
    if ($property->user_id !== Auth::id()) {
        return redirect()->route('properties.index')->with('error', 'Unauthorized access');
    }

    $property->update($validated);

    return redirect()->route('properties.index')->with('success', 'Property location updated successfully!');
}

    

    public function editImages($id)
    {
        $property = Property::with('images')->findOrFail($id);
        return view('properties.edit-images', compact('property'));
    }

    public function updateImages(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        // Remove selected images
        if ($request->has('remove_images')) {
            foreach ($request->remove_images as $imageId) {
                $image = $property->images()->find($imageId);
                if ($image) {
                    \Storage::disk('public')->delete($image->path);
                    $image->delete();
                }
            }
        }

        // Replace existing images
        if ($request->hasFile('replace_images')) {
            foreach ($request->replace_images as $imageId => $file) {
                $image = $property->images()->find($imageId);
                if ($image) {
                    \Storage::disk('public')->delete($image->path);
                    $newPath = $file->store('properties', 'public');
                    $image->update(['path' => $newPath]);
                }
            }
        }

        // Upload new images
        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $file) {
                $path = $file->store('properties', 'public');
                $property->images()->create(['path' => $path]);
            }
        }

        return redirect()->route('properties.index')->with('success', 'Property images updated successfully!');
    }

    
}
