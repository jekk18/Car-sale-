<?php

namespace Database\Factories;

use App\Models\Model as CustomerModel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory; 
class ModelFactory extends Factory
{
    use HasFactory;
    protected $model = CustomerModel::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
        ];
    }
}
