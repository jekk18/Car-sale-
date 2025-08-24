<?php

namespace App\Http\Controllers;

use App\Models\Car; 

use App\Models\CarFeatures;
use App\Models\CarImage;
use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker; 
use App\Models\State;
use App\Models\User;
use App\Models\Model;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
      
        //selects all cars
        // $cars = Car::get();
       

        //select published cars
        // $cars = Car::where('published_at', '!=', null)->get();
        // dump($cars);

        // Select first car

        // $car = Car::where('published_at', '!=', null)->first();

        // find 
        // $car = Car::find(2);

        //sort
        // $cars = Car::where('published_at', '!=', null)->orderBy('published_at', 'desc')->limit(1)->get();

        // dump($cars);


        // $car = new Car();
  
        // $car->maker_id = 1;
        // $car->model_id = 3;
        // $car->year = 1900;
        // $car->price = 99;
        // $car->vin = 99; 
        // $car->mileage = 999; 
        // $car->car_type_id = 1;
        // $car->fuel_type_id = 1; 
        // $car->user_id = 1; 
        // $car->city_id = 1;
        // $car->address= "lorem ipsum";
        // $car->phone = "123"; 
        // $car->description = null;
        // $car->published_at = now();   
        // $car->save();


        // $cardata = [  
        //     'maker_id' => 1,
        //     'model_id' => 1,
        //     'year' => 265 ,
        //     'price' => 95 ,
        //     'vin' => '18745' ,
        //     'mileage' => 999,
        //     'car_type_id' => 1,
        //     'fuel_type_id' => 1,
        //     'user_id' => 1,
        //     'city_id' => 1,
        //     'address'=> "something",
        //     'phone' => "987464",
        //     'description' => null,
        //     'published_at' => now(),   
        // ];

        // // Approach 1
        // $car = Car::create($cardata);

        // // Approach 2
        // $car2 = new Car();
        // $car2->fill($cardata);
        // $car2->save();
        
        
        // // Approach 3
        // $car3 = new Car($cardata);
        // $car3->save();



        // $car = Car::find(1);
        // $car->price = 99;
        // $car->save();


        //    $cardata = [  
        //     'maker_id' => 2,
        //     'model_id' => 2,
        //     'year' => 2010,
        //     'price' => 120,
        //     'vin' => '15ab' ,
        //     'mileage' => 120,
        //     'car_type_id' => 4,
        //     'fuel_type_id' => 4,
        //     'user_id' => 1,
        //     'city_id' => 1,
        //     'address'=> "something",
        //     'phone' => "987464",
        //     'description' => null,
        //     'published_at' => now(),   
        // ];
        // $car = Car::updateOrCreate(
        //     ['vin'=> '15ab', 'price'=>'120'], 
        //     $cardata
        // );
 
        // Car::where('published_at', null)
        //     ->where('user_id', 1)
        //     ->update(['published_at' => now()]);






      //$car = Car::find(7);
        //$car->delete(); //work softdeletes and write in database deleted date
  
        // Car::destroy(5,6);

        // Car::where('published_at', null)->where('user_id', 1)->delete();

        // Car::truncate();


        // $cars = Car::where('price', '>', 20000)->get();
        // // dump($cars);
        // $maker = Maker::where('name', 'Toyota')->first();
        // // dump($maker);
        
        // FuelType::create(['name' => 'Electric']);
        
        // Car::where('id', 1)->update(['price' => 15000]); // Corrected the update method
        
        // Car::where('year', '<', 2020)->delete();





//hasone


      // $car = Car::find(5);
      // dump($car->features, $car->primaryImage);

      // $car->features->abs = 0;   // first way
      // $car->features->save();

      // $car->features->update(['abs' => 0]);

      // $car->primaryImage->delete();
 


      //hasmany

      // $car = Car::find(6);  
      // $carFeatures = new CarFeatures([ 
      //   'abs' => false,
      //   'air_conditioning' => false,
      //   'power_windows' => false,
      //   'power_door_locks' => false,
      //   'cruise_control' => false,
      //   'bluetooth_connectivity' => false,
      //   'remote_start' => false,
      //   'gps_navigation' => false,
      //   'heated_seats' => false,
      //   'climate_control' => false,
      //   'rear_parking_sensors' => false,
      //   'leather_seats' => false,
      // ]);

      // $car->features()->save($carFeatures);


      // $car = Car::find(5);

      // $image = new CarImage(['image_path' => 'something', 'position' => 3]);

      // $car->images()->save($image);    first create way
      
      // $car->images()->create(['image_path' => 'some 2', 'position' => 4]);
      // $car->images()->saveMany([
      //   new CarImage(['image_path' => 'some 3', 'position' => 5]),
      //   new CarImage(['image_path' => 'some 4', 'position' => 6]),

      // ]);
      // $car->images()->createMany([
      //   ['image_path' => 'some 5', 'position' => 7],
      //   ['image_path' => 'some 6', 'position' => 8],

      // ]);




      //has-to-many

      // $car = Car::find(6); 
      // dd($car->carType);.


      // $car = Car::find(6); 
      // $carType = CarType::where('name', 'Sedan')->first();
   
      // $car->car_type_id = $carType->id;
      // $car->save();


      // $car->carType()->associate($carType);
      // $car->save();
      // $cars = Car::whereBelongsTo($carType)->get();


      //many-to-many

      // $car = Car::find(5);
      //  dd($car->favouredUsers);


      //  $user = User::find(1);
      //  dd($user->FavouriteCars);

      //  $user = User::find(1);
      // $user->FavouriteCars()->attach([5,6]);

      // $user->FavouriteCars()->syncWithPivotValues([7], ['']); 

      // $user->FavouriteCars()->detach();



      //factory generate data

      //  $maker = Maker::factory()->count(10)->create([]);

      //  dd($maker);
 
      //  User::factory()->count(3)
            // ->sequence(
            //   ['name' => 'Jeko'],
            //   ['name' => 'John'],
            // )
            // ->sequence(fn ($sequence) => ['name' => 'Name' . $sequence->index])
            // ->create();


            //  User::factory()->count(3)
            //     ->sequence(
            //       ['email_verified_at' => null],    // similar unverified() function in userfactory or trashed()
            //     ) 
            //     ->create();
  

            //modelfactory

            // Maker::factory()
            // ->count(1)
            // ->hasModels(1, function (array $attributes, Maker $maker) {
            //   return [];
            // })
            // ->has(\App\Models\Model::factory()->count(3))
            // ->create();
            

            // $maker = Maker::factory()->create(); 
            // Model::factory()
            // ->count(5)
            // // ->forMaker(['name' => 'Lexus'])
            // // ->for(Maker::factory()->state(['name' => 'Lexus']))
            // ->create();



            // User::factory()->has(Car::factory()->count(5), 'favouriteCars')
            // ->create(); 

            // make response
                // dd(response('hello world', 404));
                // return response('hello world', 404)->header('Header 1', 'value');  
            // make response
            
            $cars = Car::where('published_at', '<', now())
                ->with(['primaryImage', 'city', 'carType', 'fuelType', 'maker', 'model'])
                ->orderBy('published_at', 'desc')
                ->limit(30)
                ->get();

            $makers = Maker::all(); 
            $models = Model::all();
            $carTypes = CarType::all();
            $cities = City::all();
            $states = State::all();  
            $fuelTypes = FuelType::all();

        return view('home.index',  compact('cars', 'makers', 'models', 'carTypes', 'cities', 'states', 'fuelTypes'));
    }
};