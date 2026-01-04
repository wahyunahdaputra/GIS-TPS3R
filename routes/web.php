<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

// // Ganti rute '/' Anda dengan ini
// Route::get('/', function () {
//     // Arahkan ke panel admin Filament, tempat dashboard berada
//     return redirect('/admin'); 
// });

// Anda juga bisa mengubah rute '/dashboard' bawaan Breeze
// Route::get('/dashboard', function () {
//     return redirect('/admin');
// })->middleware(['auth', 'verified'])->name('dashboard');

// ... sisa rute Anda
require __DIR__.'/auth.php';

Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');

