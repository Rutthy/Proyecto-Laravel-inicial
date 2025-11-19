<?php

use App\Http\Controllers\Admin\NotaController;
use App\Http\Controllers\Admin\ProductoController as AdminProductoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductoController;

// 🔐 Ruta de autenticación (opcional)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// 🚀 Rutas de Productos API
Route::apiResource('products', AdminProductoController::class);

Route::apiResource('notas', NotaController::class); 