<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Property;
use App\Models\User;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $properties = Property::all();

        // Predefined set of comments
        $comments = [
            'Great property, had an amazing experience!',
            'Not bad, but could be better.',
            'The location was fantastic, but the amenities were lacking.',
            'Loved the atmosphere and the service!',
            'Would definitely recommend to friends and family.',
            'The property was clean and well-maintained.',
            'Terrible experience, would not recommend.',
            'Good value for the price paid.',
            'Exceptional experience, will visit again!',
            'The staff were friendly and helpful throughout our stay.',
        ];

        foreach ($properties as $property) {
        //    $userIds = User::inRandomOrder()->take(rand(1, 5))->pluck('id'); // Random users for each property
            $userIds = User::inRandomOrder()->take(rand(1, 2))->pluck('id'); // Random users for each property
            foreach ($userIds as $userId) {
                Review::create([
                    'property_id' => $property->id,
                    'user_id' => $userId,
                    'rating' => rand(1, 5), // Ratings between 1 and 5
                    'comment' => $comments[array_rand($comments)], // Randomly selected comment
                    'booking_id' => rand(1, 3), // Random dummy booking ID
                ]);
                
            }
        }
    }
}
