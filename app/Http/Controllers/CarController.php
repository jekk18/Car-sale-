<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarImage;
use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\Model;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    { 
        
        $cars = User::find(18)
            ->cars()
            ->with(['primaryImage', 'maker', 'model'])
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            // ->withPath('/users/cars')
            // ->appends(['sort' => 'price'])
            // ->withQueryString()
            ->fragment('cars');
            

        return view('car.index', ['cars' => $cars]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $makers = Maker::all();
        $models = Model::all();
        $carTypes = CarType::all(); // Assuming you have a CarType model
        $cities = City::all(); // Assuming you have a City model
        $fuelTypes = FuelType::all(); // Assuming you have a FuelType model
        $users = User::all(); // Assuming you have a User model
    
        return view('car.create', compact('makers', 'models', 'carTypes', 'cities', 'fuelTypes', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
            // Validate the incoming request
    $validatedData = $request->validate([
        'maker_id' => 'required|exists:makers,id',
        'model_id' => 'required|exists:models,id',
        'year' => 'required|integer',
        'price' => 'required|numeric',
        'vin' => 'required|string|max:255',
        'mileage' => 'required|numeric',
        'car_type_id' => 'required|exists:car_types,id',
        'fuel_type_id' => 'required|exists:fuel_types,id',
        'city_id' => 'required|exists:cities,id',
        'address' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'description' => 'required|string',
        'published_at' => 'nullable|date',
        'images' => 'nullable|array', // Add validation for images
        'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Image validation
    ]);
    

    // Add the authenticated user's ID to the data
    $validatedData['user_id'] = auth()->id(); // Get the currently authenticated user's ID

    // Create the new Car record
    $car = Car::create($validatedData);

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $index => $image) {
            
            
            $newimageName = uniqid() . "." . $image->getClientOriginalExtension();

            // dd($image);
            $path = $image->move('public/uploads/images', $newimageName); // stored in /storage/app/public/cars/

            CarImage::create([ 
                'car_id' => $car->id,
                'image_path' => $path,
                'position' => $index + 1, // 1,2,3,...
            ]);
        }
    }

    // Redirect to the car listing or any other page after creation
    return redirect()->route('home');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Car $car)
    {
        // http://127.0.0.1:8000/car/1?page=1

        dump($request->path()); // Output: car/1
        dump($request->url()); // Output: http://127.0.0.1:8000/car/1
        dump($request->fullUrl()); // Output: http://127.0.0.1:8000/car/1?page=1
        dump($request->method()); // Output: GET

        if($request->isMethod('post')){
            // If the request method is POST
        }
        if($request->isXmlHttpRequest()){
            // If the request is an AJAX request
        }
        if($request->is('admin/*')){
            // If the request URL matches the pattern admin/*
        }
        if($request->routeIs('admin.*')){
            // If the request URL matches the pattern admin.*
        }
        if($request->expectsJson()){
            // If the request expects JSON response
        }

        dump($request->fullUrlWithQuery(['sort' => 'price'])); // Output: http://127.0.0.1:8000/car/1?sort=price
        dump($request->fullUrlWithOutQuery(['page'])); // Output: http://127.0.0.1:8000/car/1 
        dump($request->host()); // Output: localhost
        dump($request->httpHost()); // Output: localhost:8000
        dump($request->schemeAndHttpHost()); // Output: thhp://localhost:8000
        dump($request->header('Content-Type')); // Output: Null
        dump($request->bearerToken()); // Output: Null
        dump($request->ip()); // Output: 127.0.5. ... 



 
        return view('car.show', ['car' => $car]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        return view('car.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        //
    }
    public function search(Request $request)
    {
        // $query = Car::select('cars.*')->where('published_at', '<', now())
        //     ->with(['primaryImage', 'city', 'carType', 'fuelType', 'maker', 'model']) 
        //     ->orderBy('published_at', 'desc');


            // $query->leftJoin('cities', 'cities.id', '=' , 'cars.city_id')
            //     ->join('car_types', 'car_types.id', '=', 'cars.car_type_id')
            //     ->where('cities.state_id',  1)
            //     ->where('car_types.name', 'Sedan');
                
            // $query->select('cars.*', 'cities.name as city_name');   

            // $carCount = $query->count();
            // $cars = $query->limit(30)->get(); 

            // $cars = $query->paginate(15);


            // ////////// ////////////////// ///////////////// ///////////////// 


        $cars = Car::query()
            ->where('published_at', '<', now())
            ->with(['primaryImage', 'city', 'carType', 'fuelType', 'maker', 'model']);

             

    if ($request->filled('maker_id')) {
        $cars->where('maker_id', $request->maker_id);
    }

    if ($request->filled('model_id')) {
        $cars->where('model_id', $request->model_id);
    }

    if ($request->filled('state_id')) {
        $cars->whereHas('city', function($query) use ($request) {
            $query->where('state_id', $request->state_id);
        });
    }

    if ($request->filled('city_id')) {
        $cars->where('city_id', $request->city_id);
    }

    if ($request->filled('car_type_id')) {
        $cars->where('car_type_id', $request->car_type_id);
    }

    if ($request->filled('fuel_type_id')) {
        $cars->where('fuel_type_id', $request->fuel_type_id);
    }

    if ($request->filled('year_from')) {
        $cars->where('year', '>=', $request->year_from);
    }

    if ($request->filled('year_to')) {
        $cars->where('year', '<=', $request->year_to);
    }

    if ($request->filled('price_from')) {
        $cars->where('price', '>=', $request->price_from);
    }

    if ($request->filled('price_to')) {
        $cars->where('price', '<=', $request->price_to);
    }

    $cars = $cars->orderBy('published_at', 'desc')->paginate(20);
 

    $makers = Maker::all();
    $models = Model::all();
    $carTypes = CarType::all();
    $cities = City::all();
    $states = State::all();  
    $fuelTypes = FuelType::all();

    return view('car.search', compact('cars', 'makers', 'models', 'carTypes', 'cities', 'states', 'fuelTypes'));

        // return view('car.search', ['cars' => $cars]);
    }

 

    public function watchlist()
    {
        //TODO we come back to this
        $cars = User::find(4)
            ->FavouriteCars()
            ->with(['primaryImage', 'city', 'carType', 'fuelType', 'maker', 'model'])
            ->paginate(15); 

        return view('car.watchlist', ['cars' => $cars]);
    }

    public function myCars()
{
    $user = Auth::user(); // Get the currently logged-in user

    $cars = Car::where('user_id', $user->id)
        ->with(['primaryImage', 'city', 'carType', 'fuelType', 'maker', 'model'])
        ->orderBy('created_at', 'desc')
        ->paginate(10);

    return view('car.mycar', compact('cars'));
}
     
}
