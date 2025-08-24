<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarImage;
use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\Model;
use App\Models\State;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {  
        // Create car types with the following data using factories

        CarType::factory()
        ->sequence(
            ['name' => 'Sedan',],
            ['name' => 'Hatchback',],
            ['name' => 'SUV',],
            ['name' => 'Pickup Truck',],
            ['name' => 'Miniven',],
            ['name' => 'Jeep',],
            ['name' => 'Coupe',],
            ['name' => 'Crossover',],
            ['name' => 'Sports Car'],
        )->count('9')->create();


        //Create fuel types

        FuelType::factory()->sequence(
            ['name' => 'Gasoline'],
            ['name' => 'Diesel'],
            ['name' => 'Electric'],
            ['name' => 'Hybrid']
        )->count(4)->create();


        //Create States with cities

        $states = [
            'California' => ['Los Angeles', 'San Francisco', 'San Diego', 'Sacramento', 'Fresno'],
            'Texas' => ['Houston', 'San Antonio', 'Dallas', 'Austin', 'Fort Worth'],
            'New York' => ['New York City', 'Buffalo', 'Rochester', 'Albany', 'Syracuse'],
            'Florida' => ['Miami', 'Orlando', 'Tampa', 'Jacksonville', 'Tallahassee'],
            'Illinois' => ['Chicago', 'Aurora', 'Naperville', 'Rockford', 'Joliet'],
            'Ohio' => ['Columbus', 'Cleveland', 'Cincinnati', 'Toledo', 'Akron'],
            'Georgia' => ['Atlanta', 'Augusta', 'Columbus', 'Macon', 'Savannah'],
            'North Carolina' => ['Charlotte', 'Raleigh', 'Greensboro', 'Durham', 'Winston-Salem'],
            'Michigan' => ['Detroit', 'Grand Rapids', 'Warren', 'Sterling Heights', 'Ann Arbor'],
            'Pennsylvania' => ['Philadelphia', 'Pittsburgh', 'Allentown', 'Erie', 'Reading']
        ];

        foreach ($states as $state => $cities) {
            State::factory()
                ->state(['name' => $state])
                ->has(
                    City::factory()
                        ->count(count($cities))
                        ->sequence(...array_map(fn($city) => ['name' => $city], $cities))
                )
                ->create(); 
        }

        // Create makers with thier corresponding models

        $makers = [
            'Toyota' => ['Camry', 'Corolla', 'Rav4', 'Highlander', 'Tacoma', 'Sienna', 'Tundra', 'Avalon', 'Land Cruiser', 'Sequoia'],
            'Honda' => ['Civic', 'Accord', 'CR-V', 'Pilot', 'Fit', 'Odyssey', 'Ridgeline', 'Insight', 'HR-V', 'Passport'],
            'Ford' => ['F-150', 'Mustang', 'Explorer', 'Escape', 'Fusion', 'Ranger', 'Edge', 'Expedition', 'Bronco', 'Maverick'],
            'Chevrolet' => ['Silverado', 'Malibu', 'Equinox', 'Traverse', 'Tahoe', 'Impala', 'Blazer', 'Camaro', 'Suburban', 'Colorado'],
            'BMW' => ['3 Series', '5 Series', 'X5', 'X3', '7 Series', 'M3', 'M5', 'M8', 'X7', 'i3'],
            'Audi' => ['A3', 'A4', 'A6', 'Q5', 'Q7', 'Q8', 'A8', 'S4', 'RS7', 'TT']
        ];

        foreach($makers as $maker => $models){
            Maker::factory()
                ->state(['name' => $maker])
                ->has(
                    Model::factory()->count(count($models))
                    ->sequence(...array_map(fn($model) => ['name' => $model], $models))
                )->create();
        }


        //Create users, cars with images and features
        //Create 3 users first, thaen create 2 more users,
        //and for each user (from the last 2 susers) create 50 cars,
        //with images and features and add these cars to favourite cars
        //of these 2 users

        User::factory()->count(3)->create();

        User::factory()->count(2)->has(
            Car::factory()
                ->count(50)
                ->has(
                    CarImage::factory()
                        ->count(5)
                        ->sequence(fn(Sequence $sequence) => ['position' => $sequence->index % 5 + 1]), 
                        'images'
                )->hasFeatures(),
                'FavouriteCars'
        )->create();
    }   
}
