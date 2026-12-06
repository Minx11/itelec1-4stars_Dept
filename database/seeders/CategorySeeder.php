<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
    ['name' => 'Rice Meals', 'description' => 'Ulam with rice'],
    ['name' => 'Snacks',     'description' => 'Quick bites and fried food'],
    ['name' => 'Drinks',     'description' => 'Juices, tea and water'],
    ['name' => 'Desserts',   'description' => 'Sweet treats'],
] as $c) {
    \App\Models\Category::create($c);
}
    }
}
