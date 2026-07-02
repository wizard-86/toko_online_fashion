<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
public function run(): void
{
    Product::create([
        'category_id' => 1,
        'name' => 'Laptop Gaming',
        'slug' => 'laptop-gaming',
        'description' => 'Laptop gaming terbaik',
        'price' => 15000000,
        'stock' => 10
    ]);

    Product::create([
        'category_id' => 2,
        'name' => 'Kaos Oversize',
        'slug' => 'kaos-oversize',
        'description' => 'Kaos streetwear premium',
        'price' => 250000,
        'stock' => 20
    ]);
}
}
