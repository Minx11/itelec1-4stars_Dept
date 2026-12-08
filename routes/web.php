<?php

use App\Http\Controllers\Admin\AdminMenuItemController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/order', [OrderController::class, 'create'])->name('orders.create');
Route::post('/order', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/menu-items');
    Route::resource('menu-items', AdminMenuItemController::class)->except(['show']);
    Route::resource('orders', AdminOrderController::class)->only(['index', 'update']);
});
Route::get('/api/catalog', function () {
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