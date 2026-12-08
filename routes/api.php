<?php

use App\Models\MenuItem;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Routes in this file are loaded by bootstrap/app.php and are
| automatically prefixed with /api. They are stateless (no sessions).
*/

// GET /api/catalog
// Returns the list of available menu items as JSON, with their category names

Route::get('/catalog', function () {
    // Start a query on the menu_items table through the MenuItem model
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
     // Laravel automatically converts the returned collection to a JSON response
});
