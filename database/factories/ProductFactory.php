<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true), // Contoh: "Wireless Gaming Mouse"
            'description' => fake()->sentence(10), // 1 kalimat deskripsi acak
            'price' => fake()->numberBetween(15000, 500000), // Harga antara 15rb - 500rb
            'stock' => fake()->numberBetween(0, 100), // Stok acak 0 - 100
        ];
    }
}
