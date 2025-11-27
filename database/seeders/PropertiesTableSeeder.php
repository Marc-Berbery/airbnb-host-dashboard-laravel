<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertiesTableSeeder extends Seeder
{
    public function run()
    {
        $user1 = User::where('email', 'john@example.com')->first();
        $user2 = User::where('email', 'jane@example.com')->first();

        Property::create([
            'user_id' => $user1->id,
            'name' => 'Beach House',
            'location' => 'California',
            'description' => 'Beautiful beach house.',
            'price' => 300,
            'cleaning_fee' => 50,
            'security_deposit' => 200,
            'max_guests' => 5,
            'type' => 'House',
            'pet_friendly' => true,
            'smoking_allowed' => false,
        ]);

        Property::create([
            'user_id' => $user2->id,
            'name' => 'Luxury Apartment',
            'location' => 'New York',
            'description' => 'Luxury apartment with city views.',
            'price' => 400,
            'cleaning_fee' => 70,
            'security_deposit' => 250,
            'max_guests' => 3,
            'type' => 'Apartment',
            'pet_friendly' => false,
            'smoking_allowed' => false,
        ]);
    }
}
