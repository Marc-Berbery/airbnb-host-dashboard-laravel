<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Availability;
use App\Models\Review;
use App\Models\User;
use App\Models\Property;
use Illuminate\Support\Facades\Auth;
use App\Models\Conversation;
use App\Models\Message;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id(); // Replace with Auth::id()

    // Add a query to fetch the latest messages for this user (host)
    $latestMessages = Conversation::where('owner_id', $userId)
        ->with(['messages' => function ($query) {
            $query->latest()->take(1); // Get the latest message
        }, 'client']) // Load the client name
        ->get();


        
        // Existing functionality
        $totalBookings = Booking::whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->count();

        $upcomingBookings = Booking::whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('start_date', '>=', now())->count();

        $recentBookings = Booking::whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->orderBy('start_date', 'desc')->take(5)->get();

        //--------------------------------------------------------------------------------------------------------------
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


        $cleaningFee = Booking::join('properties', 'bookings.property_id', '=', 'properties.id')
            ->where('properties.user_id', $userId)
            ->where('status', 'accepted')
            ->where('end_date', '<=', now())
            ->sum('properties.cleaning_fee');

        // Revenue breakdown details
        $grossRevenue = Booking::whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->where('status', 'accepted')
            ->with('property')
            ->get()
            ->sum(function ($booking) {
                $days = $booking->end_date->diffInDays($booking->start_date);
                return ($days * $booking->property->price) + $booking->property->cleaning_fee; // Full price before commission
            });

        $totalCommission = ($grossRevenue - $cleaningFee) * 0.05;

        $safetyDeposit = Booking::join('properties', 'bookings.property_id', '=', 'properties.id')
            ->where('properties.user_id', $userId)
            ->where('bookings.status', 'accepted')
            ->where('end_date', '>=', now())
            ->sum('properties.security_deposit');


        // Monthly earnings logic (existing)
        $monthlyEarnings = array_fill(0, 12, 0);
        $bookings = Booking::whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->with('property')->get();

        foreach ($bookings as $booking) {
            $month = $booking->start_date->month - 1;
            if ($booking->status === 'accepted'&& !($booking->end_date->isPast())) {
                $monthlyEarnings[$month] += $booking->property->security_deposit ?? 0;
            } elseif ($booking->status === 'accepted' && $booking->end_date->isPast()) {
                $days = $booking->end_date->diffInDays($booking->start_date);
                $monthlyEarnings[$month] += $booking->property->price * $days;
            }
        }

        // Calendar logic (new)
        $events = [];
        foreach ($bookings as $booking) {
            $events[] = [
                'title' => 'Booked: ' . $booking->property->name,
                'start' => $booking->start_date,
                'end' => $booking->end_date,
                'color' => 'orange',
            ];
        }

        $unavailableDates = Availability::whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->where('status', 'unavailable')->get();

        foreach ($unavailableDates as $availability) {
            $events[] = [
                'title' => 'Unavailable',
                'start' => $availability->date,
                'color' => 'red',
            ];
        }

        // $recentReviews = Review::where('client_id', $userId)
        //     ->orderBy('created_at', 'desc')
        //     ->take(2)
        //     ->get();

        $user = User::find($userId);
        //get all the reviews associated with the properties of the user
        $recentReviews = Review::whereHas('property', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->orderBy('created_at', 'desc')
        ->take(2)
        ->get();

        // this is a test, replace with Client::  for future implementations with client side
        //the reviews are linked to the host here (User::)
        $faceVerified = $user->face_verified; // This will be true or false

        // Calculate total booked days for completed bookings
        $totalDays = 0;
        foreach ($bookings as $booking) {
            // Filter only completed bookings
            if ($booking->status === 'accepted' && $booking->end_date->isPast()) {
                $days = $booking->end_date->diffInDays($booking->start_date);
                $totalDays += $days;
            }
        }

        // Get the total number of properties owned by the user
        $totalProperties = Property::where('user_id', $userId)->count(); // Count properties, not bookings

        // Calculate the occupancy rate
        $occupancyRate = 0;
        if ($totalProperties > 0) {
            // Calculate the total available days across all properties (365 days per property)
            $totalAvailableDays = $totalProperties * 365;
            // Calculate occupancy rate as a percentage
            $occupancyRate = ($totalDays / $totalAvailableDays) * 100;
        }
        $totalBookings = $bookings->count();
        $totalBookingDays = 0;

        foreach ($bookings as $booking) {
            if ($booking->status === 'accepted') {
                $totalBookingDays += $booking->end_date->diffInDays($booking->start_date);
            }
        }

        $averageBookingLength = $totalBookings > 0 ? $totalBookingDays / $totalBookings : 0;
        // Total Revenue from completed bookings (excluding commission)
        $totalRevenue = 0;
        foreach ($bookings as $booking) {
            if ($booking->status === 'accepted' && $booking->end_date->isPast()) {
                $days = $booking->end_date->diffInDays($booking->start_date);
                $revenue = ($booking->property->price * $days) * 0.95; // Example: 5% platform fee
                $totalRevenue += $revenue;
            }
        }

        // Calculate RevPAR
        $revPAR = $totalProperties > 0 ? $totalRevenue / ($totalProperties * 365) : 0;
        $monthlyOccupancyRates = [];

        foreach ($bookings as $booking) {
            if ($booking->status === 'accepted') {
                $month = $booking->start_date->month;
                $days = $booking->end_date->diffInDays($booking->start_date);

                if (!isset($monthlyOccupancyRates[$month])) {
                    $monthlyOccupancyRates[$month] = [
                        'bookedDays' => 0,
                        'availableDays' => $totalProperties * 30, // Approximate days per month (30 days)
                    ];
                }

                $monthlyOccupancyRates[$month]['bookedDays'] += $days;
            }
        }

        // Calculate monthly occupancy rates
        foreach ($monthlyOccupancyRates as $month => $data) {
            $monthlyOccupancyRates[$month]['occupancyRate'] = ($data['bookedDays'] / $data['availableDays']) * 100;
        }
        $totalBookings = $bookings->count();
        $totalRevenue = 0;

        foreach ($bookings as $booking) {
            if ($booking->status === 'accepted') {
                $days = $booking->end_date->diffInDays($booking->start_date);
                $revenue = ($booking->property->price * $days) * 0.95; // Example: 5% platform fee
                $totalRevenue += $revenue;
            }
        }

        $averageRevenuePerBooking = $totalBookings > 0 ? $totalRevenue / $totalBookings : 0;
        $totalBookings = $bookings->count();
        $canceledBookings = $bookings->where('status', 'canceled')->count();

        $cancellationRate = $totalBookings > 0 ? ($canceledBookings / $totalBookings) * 100 : 0;

        $totalBookings = $bookings->where('status','accepted')->count();

        return view('auth.dashboard', [
            'totalBookings' => $totalBookings,
            'upcomingBookings' => $upcomingBookings,
            'recentBookings' => $recentBookings,
            'totalEarnings' => $totalEarnings,
            'completedRevenue' => $grossRevenue,
            'totalCommission' => $totalCommission,
            'safetyDeposit' => $safetyDeposit,
            'cleaningFee' => $cleaningFee,
            'earningsTrend' => $monthlyEarnings,
            'calendarEvents' => $events,
            'recentReviews' => $recentReviews,
            'faceVerified' => $faceVerified,
            'occupancyRate' => $occupancyRate,
            'averageBookingLength' => $averageBookingLength,
            'revPAR' => $revPAR,
            'monthlyOccupancyRates' => $monthlyOccupancyRates,
            'averageRevenuePerBooking' => $averageRevenuePerBooking,
            'cancellationRate' => $cancellationRate,
            'latestMessages' => $latestMessages,
        ]);
    }
}
