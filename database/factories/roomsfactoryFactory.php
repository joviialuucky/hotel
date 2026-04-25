<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class roomsfactoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //factories
        'room_number' => $this->faker->unique()->numberBetween(100, 999),
        'room_type' => $this->faker->randomElement(['single', 'double', 'suite']),
        'price_per_night' => $this->faker->randomFloat(2, 50, 300),
        'capacity' => $this->faker->numberBetween(1, 5),
        'status' => $this->faker->randomElement(['available', 'occupied']),
        'description' => $this->faker->sentence(),
    ];
        
    }
}
