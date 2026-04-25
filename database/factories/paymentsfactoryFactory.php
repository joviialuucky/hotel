<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class paymentsfactoryFactory extends Factory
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
        'reservation_id' => \App\Models\Reservation::inRandomOrder()->first()->id,

        'amount_paid' => $this->faker->randomFloat(2, 100, 1000),
        'payment_method' => $this->faker->randomElement(['cash', 'card', 'mobile_money']),

        'payment_date' => now(),
        'reference_number' => $this->faker->optional()->uuid(),
        'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
