<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Laptop Lenovo L14 Gen 1',
                'description' => 'Laptop 14 inch dari lenovo dengan seri thinkpad yang upgradeble',
                'price' => 4500000.00,
                'stock' => 5,
            ],
            [
                'name' => 'Laptop lenovo thinkpad T14 Gen 1',
                'description' => 'Laptop 14 inch dari lenovo dengan seri thinkpad yang premium',
                'price' => 5000000.00,
                'stock' => 3,
            ],
            [
                'name' => 'Laptop Axioo Hype 5 Gen 12',
                'description' => 'Laptop dari Axioo dengan harga terjangkau dan performa yang tangguh.',
                'price' => 7000000.00,
                'stock' => 100,
            ],
            [
                'name' => 'Laptop Dell Latitude 7320',
                'description' => 'Laptop premium dari Dell yang sudah touchscreen.',
                'price' => 6000000.00,
                'stock' => 15,
            ],
            [
                'name' => 'Laptop T14 gen 3 amd series',
                'description' => null,
                'price' => 7500000.00,
                'stock' => 0,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
