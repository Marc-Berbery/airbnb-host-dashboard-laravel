<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Notifications\BookingNotification;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $bookings = Booking::whereHas('property', function ($query) {
            $query->where('user_id', Auth::id());
        })->where('status', 'pending')->get();

        return view('bookings.index', compact('bookings'));
    }

    public function accept($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->property->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $booking->status = 'accepted';
        $booking->save();

        // Notify the client about the accepted booking
        $client = $booking->client;
        Notification::send($client, new BookingNotification($booking, 'accepted'));

        return redirect()->route('bookings.index')->with('success', 'Booking accepted.');
    }

    public function reject($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->property->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $booking->status = 'rejected';
        $booking->save();

        // Notify the client about the rejected booking
        $client = $booking->client;
        Notification::send($client, new BookingNotification($booking, 'rejected'));

        return redirect()->route('bookings.index')->with('error', 'Booking rejected.');
    }



    public function dashboard()
    {
        // Get properties owned by the logged-in host
        $properties = Property::where('user_id', Auth::id())->get();

        // Get current date
        $currentDate = now();

        // Organize bookings into sections and subsections
        $bookings = [
            'accepted' => [
                'current' => Booking::whereIn('property_id', $properties->pluck('id'))
                    ->where('status', 'accepted')
                    ->where('start_date', '<=', $currentDate)
                    ->where('end_date', '>=', $currentDate)
                    ->get(),

                'upcoming' => Booking::whereIn('property_id', $properties->pluck('id'))
                    ->where('status', 'accepted')
                    ->where('start_date', '>', $currentDate)
                    ->get(),

                'past' => Booking::whereIn('property_id', $properties->pluck('id'))
                    ->where('status', 'accepted')
                    ->where('end_date', '<', $currentDate)
                    ->get(),
            ],

            'rejected' => Booking::whereIn('property_id', $properties->pluck('id'))
                ->where('status', 'rejected')
                ->get(),
        ];

        return view('bookings.dashboard', compact('properties', 'bookings'));
    }

    

    public function toggleAutoApprove(Request $request, Property $property)
    {
        // Ensure the property belongs to the logged-in host
        if ($property->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Toggle auto-approve
        $property->auto_approve = !$property->auto_approve;
        $property->save();

        return redirect()->route('bookings.dashboard')->with('success', 'Auto-approve updated successfully.');
    }

    public function create()
    {
        // Fetch properties to display in a dropdown (owned by the logged in user or all depending on requirements)
        $properties = Property::all(); 
        return view('bookings.create', compact('properties'));
    }

    // Store the new booking
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'client_id' => 'required|exists:clients,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date'
        ]);

        $property = Property::findOrFail($validated['property_id']);

        // Set status based on auto_approve
        $status = $property->auto_approve ? 'accepted' : 'pending';

        $booking = Booking::create([
            'property_id' => $validated['property_id'],
            'client_id' => $validated['client_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'status' => $status,
        ]);

        return redirect()->back()->with('success', 'Booking created successfully with status: ' . $status);
    }
}
