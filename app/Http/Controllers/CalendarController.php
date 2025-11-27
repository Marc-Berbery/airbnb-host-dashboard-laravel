<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Availability;
use App\Models\Booking;
use App\Models\Property;

class CalendarController extends Controller
{
    /**
     * Show the calendar view for a specific property.
     */
    public function show($id)
    {
        // Fetch the property by ID
        $property = Property::findOrFail($id);

        // Pass the property ID and name to the Blade view
        return view('properties.calendar', [
            'propertyId' => $property->id,
            'propertyName' => $property->name,
        ]);
    }

    /**
     * Get availability and booking events for the calendar.
     */
    public function getAvailability($id)
    {
        // Fetch accepted bookings for the given property
        $bookings = Booking::where('property_id', $id)
            ->where('status', 'accepted') // Only fetch accepted bookings
            ->get();

        // Fetch unavailable dates for the given property
        $unavailableDates = Availability::where('property_id', $id)
            ->where('status', 'unavailable')
            ->get();

        // Map bookings to FullCalendar format
        $bookingEvents = $bookings->map(function ($booking) {
            return [
                'title' => 'Booked',
                'start' => $booking->start_date,
                'end'   => $booking->end_date,
                'color' => 'orange', // Differentiate bookings with orange
            ];
        });

        // Map unavailable dates to FullCalendar format
        $unavailableEvents = $unavailableDates->map(function ($availability) {
            return [
                'title' => 'Unavailable',
                'start' => $availability->date,
                'color' => 'red', // Mark unavailable dates in red
            ];
        });

        // Combine both sets of events and return as JSON
        return response()->json($bookingEvents->merge($unavailableEvents));
    }

    /**
     * Update availability for a specific property.
     */
    public function updateAvailability(Request $request, $id)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'date' => 'required|date',
                'status' => 'required|in:available,unavailable',
            ]);
    
            // Check if date is already booked
            $isBooked = Booking::where('property_id', $id)
                ->where('start_date', '<=', $validated['date'])
                ->where('end_date', '>=', $validated['date'])
                ->exists();
    
            if ($isBooked) {
                return response()->json(['message' => 'This date is already booked and cannot be changed.'], 422);
            }
    
            // Toggle availability
            $availability = Availability::updateOrCreate(
                ['property_id' => $id, 'date' => $validated['date']],
                ['status' => $validated['status']]
            );
    
            return response()->json(['message' => 'Availability updated successfully!'], 200);
    
        } catch (\Exception $e) {
            \Log::error('Availability update error: ' . $e->getMessage());
            return response()->json(['message' => 'An error occurred. Please try again.'], 500);
        }
    }
    
}
