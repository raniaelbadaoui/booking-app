<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(3),
            'duration' => $this->faker->numberBetween(30,80),
            'price'=>$this->faker->randomFloat(2,50,500),
            'image'=> 'services/service-' . $this->faker->numberBetween(2,5). '.jpg',
        ];
    }
}
