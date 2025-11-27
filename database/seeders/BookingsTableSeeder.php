<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Property;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class BookingsTableSeeder extends Seeder
{
    public function run()
    {
        $property1 = Property::where('name', 'Beach House')->first();
        $property2 = Property::where('name', 'Luxury Apartment')->first();

        $bookings = [
            // Bookings spread across all 12 months
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-01-05', 'end_date' => '2024-01-10', 'status' => 'completed'],
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-02-01', 'end_date' => '2024-02-05', 'status' => 'confirmed'],
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-03-15', 'end_date' => '2024-03-20', 'status' => 'completed'],
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-04-10', 'end_date' => '2024-04-12', 'status' => 'confirmed'],
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-05-01', 'end_date' => '2024-05-06', 'status' => 'completed'],
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-06-10', 'end_date' => '2024-06-15', 'status' => 'confirmed'],
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-07-05', 'end_date' => '2024-07-10', 'status' => 'completed'],
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-08-01', 'end_date' => '2024-08-05', 'status' => 'confirmed'],
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-09-10', 'end_date' => '2024-09-15', 'status' => 'completed'],
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-10-05', 'end_date' => '2024-10-08', 'status' => 'confirmed'],
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-11-01', 'end_date' => '2024-11-05', 'status' => 'completed'],
            ['property_id' => $property1->id, 'client_id' => 1, 'start_date' => '2024-12-10', 'end_date' => '2024-12-15', 'status' => 'confirmed'],
        ];

        // Insert each booking into the database
        foreach ($bookings as $booking) {
            Booking::create([
                'property_id' => $booking['property_id'],
                'client_id' => $booking['client_id'],
                'start_date' => Carbon::parse($booking['start_date']),
                'end_date' => Carbon::parse($booking['end_date']),
                'status' => $booking['status'],
            ]);
        }
    }
}
