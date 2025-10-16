<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;

class CitiesTableSeeder extends Seeder
{
    public function run()
    {

        $cities = [
            'Toronto',
            'Etobicoke',
            'Scarborough',
            'Vaughan',
            'Markham',
            'Mississauga',
            'Richmond Hill',
            'Brampton',
            'Pickering',
            'Oakville',
            'Ajax',
            'Whitchurch-Stouffville',
            'Bolton',
            'Aurora',
            'Milton',
            'Georgetown',
        ];

        foreach ($cities as $city) {
            City::firstOrCreate([
                'name' => $city
            ]);
        }
    }
}
