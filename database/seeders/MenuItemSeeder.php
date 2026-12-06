<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
    ['Rice Meals', 'Pork Sisig with Rice',    65],
    ['Rice Meals', 'Chicken Adobo with Rice', 60],
    ['Rice Meals', 'Fried Chicken with Rice', 70],
    ['Snacks',     'Hotdog on Stick',         20],
    ['Snacks',     'Siomai (4 pcs)',          30],
    ['Snacks',     'Banana Cue',              15],
    ['Drinks',     'Iced Tea',                20],
    ['Drinks',     'Bottled Water',           15],
    ['Drinks',     'Buko Juice',              25],
    ['Desserts',   'Halo-Halo',               45],
    ['Desserts',   'Leche Flan',              35],
];

foreach ($items as [$cat, $name, $price]) {
    \App\Models\MenuItem::create([
        'category_id' => \App\Models\Category::where('name', $cat)->first()->id,
        'name'        => $name,
        'price'       => $price,
    ]);
}
    }
}
