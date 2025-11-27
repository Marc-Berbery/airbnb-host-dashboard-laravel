<?php
namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Booking;
use App\Models\Property;
use Illuminate\Support\Facades\Notification;
use App\Notifications\BookingNotification;

class GoogleAuthController extends Controller
{
    // Redirect to Google's OAuth page
    public function redirectToGoogle()
    {
        $redirectUri = config('services.google.redirect');
        logger("Google OAuth Redirect URI: " . $redirectUri); // Logs the redirect URI
        return Socialite::driver('google')->redirect();
    }

    // Handle Google's callback
    public function callbackGoogle()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            logger('Google User Retrieved: ', (array) $googleUser);

            $existingUser = User::where('google_id', $googleUser->getId())->first();

            if ($existingUser) {
                Auth::login($existingUser);
                logger('Existing user logged in');
                // Check for pending bookings and notify the host
                $this->notifyPendingBookings();
            } else {
                $newUser = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                ]);
                Auth::login($newUser);
                logger('New user created and logged in');

            }



            return redirect()->route('dashboard');
        } catch (\Exception $e) {
            logger('Error during Google login: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Unable to login with Google.');
        }
    }

    // Method to notify the host about pending bookings
    protected function notifyPendingBookings()
    {
        $host = Auth::user(); // Logged-in host

        // Get all properties owned by the host
        $properties = Property::where('user_id', $host->id)->pluck('id');

        // Find pending bookings for these properties
        $pendingBookings = Booking::whereIn('property_id', $properties)
            ->where('status', 'pending')
            ->get();

        // Notify the host about each pending booking
        foreach ($pendingBookings as $booking) {
            Notification::send($host, new BookingNotification($booking, 'pending'));
        }

        logger("Pending bookings checked and notifications sent to host: {$host->email}");
    }
}
