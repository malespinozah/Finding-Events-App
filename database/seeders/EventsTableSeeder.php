<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\City;
use App\Models\User;

class EventsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a valid user (for example your account or the test user)
        $user = User::first(); // 👈 Cambia esto si quieres otro usuario específico

        // Some demo events
        $events = [
            [
                'city' => 'Toronto',
                'event_name' => 'Toronto Startup Pitch Night',
                'event_description' => 'Local entrepreneurs pitch their startups to investors and mentors.',
                'event_date' => '2025-10-05',
                'event_time' => '18:00',
                'event_price' => 20.00,
                'event_address' => '123 Front St W, Toronto',
            ],
            [
                'city' => 'Mississauga',
                'event_name' => 'Mississauga Tech Expo 2025',
                'event_description' => 'Explore AI, robotics, and future technology trends in Mississauga.',
                'event_date' => '2025-11-08',
                'event_time' => '10:00',
                'event_price' => 15.00,
                'event_address' => 'International Centre, 6900 Airport Rd',
            ],
            [
                'city' => 'Vaughan',
                'event_name' => 'Vaughan Food & Culture Fair',
                'event_description' => 'Food trucks, live performances, and cultural showcases all day long.',
                'event_date' => '2025-10-12',
                'event_time' => '12:00',
                'event_price' => null, // free event
                'event_address' => 'Vaughan City Hall, 2141 Major Mackenzie Dr W',
            ],
            [
                'city' => 'Brampton',
                'event_name' => 'Brampton Music Festival',
                'event_description' => 'An open-air music festival with local artists and food stalls.',
                'event_date' => '2025-09-28',
                'event_time' => '14:00',
                'event_price' => 0.00,
                'event_address' => 'Gage Park, Brampton',
            ],
        ];

        foreach ($events as $event) {
            $city = City::where('name', $event['city'])->first();

            if ($city) {
                Event::create([
                    'city_id' => $city->id,
                    'event_name' => $event['event_name'],
                    'event_description' => $event['event_description'],
                    'event_date' => $event['event_date'],
                    'event_time' => $event['event_time'],
                    'event_price' => $event['event_price'],
                    'event_address' => $event['event_address'],
                    'user_id' => $user->id,
                ]);
            }
        }
    }
}