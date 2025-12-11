<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'name' => 'Classic Watch',
            'description' => 'A simple elegant men’s watch.',
            'price' => 2999,
            'stock' => 20,
            'image' => 'classic.jpg'
        ]);

        Product::create([
            'name' => 'Digital Sport Watch',
            'description' => 'Waterproof outdoor men’s watch.',
            'price' => 1999,
            'stock' => 15,
            'image' => 'sport.jpg'
        ]);
    }
}
