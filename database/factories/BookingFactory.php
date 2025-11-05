<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_id'=> Service::factory(),
            'date'=>$this->faker->dateTimeBetween('now','+30 days')->format('Y-m-d'),
            'time'=>$this->faker->time('H:i'),
            'status'=>$this->faker->randomElement(['pending','confirmed','cancelled']),
        ];
    }
}
