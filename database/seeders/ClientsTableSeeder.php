<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientsTableSeeder extends Seeder
{
    public function run()
    {
        Client::create(['name' => 'John Doe', 'email' => 'john@example.com', 'phone_number' => '123456789']);
        Client::create(['name' => 'Jane Smith', 'email' => 'jane@example.com', 'phone_number' => '987654321']);
        Client::create(['name' => 'Alice Brown', 'email' => 'alice@example.com']);
    }
}
