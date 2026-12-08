<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Models\MenuItem;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/order', [OrderController::class, 'create'])->name('orders.create');
Route::post('/order', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::redirect('/admin', '/admin/menu-items');
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('menu-items', MenuItemController::class)->except(['show']);
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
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