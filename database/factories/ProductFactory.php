<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;   // <---- TAMBAHKAN BARIS INI !!!

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $sizes = ['S','M','L','XL','XXL'];
        $colors = ['Hitam','Putih','Merah','Biru','Hijau'];

        return [
            'category_id' => Category::factory(), // sekarang sudah dikenali
            'name' => $this->faker->randomElement([
                'Jersey Sepak Bola',
                'Celana Training',
                'Sepatu Futsal',
                'Baju Gym',
                'Running Shoes',
                'Kaos Olahraga',
            ]),
            'price' => $this->faker->numberBetween(100000, 800000),
            'stock' => $this->faker->numberBetween(10, 100),
            'size' => $this->faker->randomElement($sizes),
            'color' => $this->faker->randomElement($colors),
            'image' => 'product_'.$this->faker->numberBetween(1,5).'.jpg',
            'description' => $this->faker->sentence(15),
        ];
    }
}
