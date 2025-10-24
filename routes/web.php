<?php

use App\Http\Controllers\Admin\BlogArticuloController;
use App\Http\Controllers\Admin\NotaController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\VehiculoController;
use App\Http\Controllers\Admin\RestauranteController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});
Route::prefix('admin')->group(function () {
    Route::resource('producto', ProductoController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->names('admin.producto');
});
Route::prefix('admin')->group(function () {
    Route::resource('vehiculo', VehiculoController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->names('admin.vehiculo');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('blog-articulo', BlogArticuloController::class);
});
Route::prefix('admin')->group(function () {
    Route::resource('nota', NotaController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->names('admin.nota');
});

Route::prefix('admin')->group(function () {
    Route::resource('restaurante', RestauranteController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->names('admin.restaurante');
});


require __DIR__.'/auth.php';
