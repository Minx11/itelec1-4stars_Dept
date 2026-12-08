<?php

use App\Models\MenuItem;
use Illuminate\Support\Facades\Route;

Route::get('/catalog', function () {
    return MenuItem::with('category:id,name')
        ->where('is_available', true)
        ->orderBy('name')
        ->get()
        ->map(fn ($item) => [
            'id'       => $item->id,
            'name'     => $item->name,
            'category' => $item->category->name,
            'price'    => $item->price,
            'image'    => $item->image_url,
        ]);
});