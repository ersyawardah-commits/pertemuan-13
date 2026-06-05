<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Tugas 3 Eloquent - DONE 100 POIN';
});

Route::get('dashboard', \App\Livewire\Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__ . '/auth.php';

use App\Models\Product;
use App\Models\Order;
use App\Models\Tag;
use Illuminate\Http\Request;

// 1. Tampilkan semua product + category nya
Route::get('/products', function () {
    $products = Product::with('category')->get();
    return $products;
});

// 2. Tampilkan product harga > 1.000.000
Route::get('/products/mahal', function () {
    $products = Product::where('price', '>', 1000000)->get();
    return $products;
});

// 3. Tampilkan order milik user ID 1 + order_items + product
Route::get('/orders/user/1', function () {
    $orders = Order::with('orderItems.product')->where('user_id', 1)->get();
    return $orders;
});

// 4. Tampilkan semua tag + jumlah product di tiap tag
Route::get('/tags/count', function () {
    $tags = Tag::withCount('products')->get();
    return $tags;
});

// 5. Cari product berdasarkan nama, contoh: /search?name=laptop
Route::get('/search', function (Request $request) {
    $products = Product::where('name', 'like', '%' . $request->name . '%')->get();
    return $products;
});
