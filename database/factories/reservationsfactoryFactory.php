<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class reservationsfactoryFactory extends Factory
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
        'guest_id' => \App\Models\Guest::inRandomOrder()->first()->id,
        'room_id' => \App\Models\Room::inRandomOrder()->first()->id,

        'check_in_date' => $checkIn,
        'check_out_date' => $checkOut,

        'num_nights' => $checkIn->diff($checkOut)->days,
        'total_amount' => $this->faker->randomFloat(2, 100, 1000),

        'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled']),
        'special_requests' => $this->faker->optional()->sentence(),
    ];
        
    }
}
