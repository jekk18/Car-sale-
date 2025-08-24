<?php
 
use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SignupController;
use App\Models\Model;
use Illuminate\Support\Facades\Route;
 

Route::get('/', [HomeController::class,'index'])->name('home');

Route::get('/car/watchlist', [CarController::class,'watchlist'])->name('car.watchlist');
Route::get('/car/search', [CarController::class,'search'])->name('car.search');

Route::resource('/car', CarController::class); 

Route::get('/my-cars', [CarController::class, 'myCars'])->name('cars.my');

Route::get('/api/models/{maker}', function($makerId) {
    return Model::where('maker_id', $makerId)->get(); 
});

Route::get('/signup', [SignupController::class, 'create'])->name('signup');
Route::post('/signup', [SignupController::class, 'store'])->name('signup.store');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');



 


   
 