<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Discount;

class DiscountSeeder extends Seeder
{
    
public function run(): void
{
    Discount::create([
        'name' => 'Diskon 10%',
        'type' => 'percentage',
        'value' => 10,
        'min_purchase' => 100000,
        'is_active' => true
    ]);

    Discount::create([
        'name' => 'Potongan 20 Ribu',
        'type' => 'nominal',
        'value' => 20000,
        'min_purchase' => 150000,
        'is_active' => true
    ]);
}
}
