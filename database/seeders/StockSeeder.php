<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Stock;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        $stocks = [
            ['Pork Sisig with Rice',    30],
            ['Chicken Adobo with Rice', 40],
            ['Fried Chicken with Rice', 35],
            ['Hotdog on Stick',         50],
            ['Siomai (4 pcs)',          60],
            ['Banana Cue',              45],
            ['Iced Tea',                80],
            ['Bottled Water',          100],
            ['Buko Juice',              40],
            ['Halo-Halo',               25],
            ['Leche Flan',              30],
        ];

        foreach ($stocks as [$itemName, $quantity]) {
            Stock::create([
                'menu_item_id'  => MenuItem::where('name', $itemName)->first()->id,
                'quantity'      => $quantity,
                'date_received' => '2026-12-01',
            ]);
        }
    }
}
