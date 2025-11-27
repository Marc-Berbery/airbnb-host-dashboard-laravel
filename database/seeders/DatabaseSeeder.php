<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        //$this->call(ClientsTableSeeder::class);
        $this->call([
            ClientsTableSeeder::class,
            UsersTableSeeder::class,
            PropertiesTableSeeder::class,
            BookingsTableSeeder::class,
            ReviewSeeder::class,
            ConversationsTableSeeder::class,
            MessagesTableSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}
