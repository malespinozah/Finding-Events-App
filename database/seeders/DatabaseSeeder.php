<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a default test user if it does not already exist
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'email_verified_at' => now(),
                'password' => bcrypt('password'), // you can change the default password
                'remember_token' => \Illuminate\Support\Str::random(10),
            ]
        );

        // Seed other tables
        $this->call([
            CitiesTableSeeder::class,
            EventsTableSeeder::class, // when using < php artisan migrate:fresh --seed > it will create test events and cities
        ]);
    }
}
