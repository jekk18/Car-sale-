<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use \Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
 
    protected $fillable = [
        'name',
        'email',
        'phone',
        'google_id',
        'facebook_id',
        'password', 
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array 
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function FavouriteCars(): BelongsToMany
    {
        return $this->belongsToMany(Car::class, 'favourite_cars');
    }
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }

}
