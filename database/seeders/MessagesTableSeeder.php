<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Message;
use Carbon\Carbon;

class MessagesTableSeeder extends Seeder
{
    public function run()
    {
        // // Ensure the table is clean before inserting
        // DB::table('messages')->truncate();

        // Sample Messages
        Message::create([
            'conversation_id' => 1,
            'sender_id' => 0, // Client message
            'message' => 'Hi Owner 1! I have a question.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        Message::create([
            'conversation_id' => 1,
            'sender_id' => 1, // Host message
            'message' => 'Sure! How can I help?',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        Message::create([
            'conversation_id' => 2,
            'sender_id' => 0, // Client message
            'message' => 'Can you tell me more about the house?',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        Message::create([
            'conversation_id' => 2,
            'sender_id' => 1, // Host message
            'message' => 'Of course! It has 3 bedrooms and a large garden.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}