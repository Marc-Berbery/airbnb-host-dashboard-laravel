<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Conversation;

class ConversationsTableSeeder extends Seeder
{
    public function run()
    {
        // Sample Conversations
        Conversation::create([
            'owner_id' => 1, // Host ID
            'client_id' => 1, // Client ID
        ]);

        Conversation::create([
            'owner_id' => 1, 
            'client_id' => 2, 
        ]);

        Conversation::create([
            'owner_id' => 2, 
            'client_id' => 2, 
        ]);
    }
}
