<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Homepage;
use App\Livewire\Products;



// Public homepage (everyone can see)
Route::get('/', Homepage::class)->name('homepage');
Route::get('/products', Products::class)->name('products');




// Protected dashboard





// Protected profile
Route::view('/profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Include auth routes (Volt/Breeze)
require __DIR__.'/auth.php';