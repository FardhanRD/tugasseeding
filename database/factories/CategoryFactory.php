<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'Jersey',
                'Sepatu',
                'Peralatan Gym',
                'Training Pants',
                'Running Shoes',
                'Aksesoris Olahraga'
            ]),
        ];
    }
}
