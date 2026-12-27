<?php

namespace Database\Seeders;

use App\Models\Pet;
use Illuminate\Database\Seeder;

class PetSeeder extends Seeder
{
    public function run(): void
    {
        Pet::create(['code' => 'KCG01', 'name' => 'Kucing Persia', 'species' => 'Kucing', 'price' => 1500000, 'stock' => 3]);
        Pet::create(['code' => 'ANJ01', 'name' => 'Anjing Pomeranian', 'species' => 'Anjing', 'price' => 3500000, 'stock' => 2]);
        Pet::create(['code' => 'KLC01', 'name' => 'Kelinci Anggora', 'species' => 'Kelinci', 'price' => 250000, 'stock' => 5]);
        Pet::create(['code' => 'BRG01', 'name' => 'Lovebird', 'species' => 'Burung', 'price' => 200000, 'stock' => 8]);
        Pet::create(['code' => 'IKN01', 'name' => 'Ikan Cupang', 'species' => 'Ikan', 'price' => 35000, 'stock' => 20]);
        Pet::create(['code' => 'HMS01', 'name' => 'Hamster Syrian', 'species' => 'Hamster', 'price' => 75000, 'stock' => 10]);
    }
}