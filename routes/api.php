<?php

use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

// Registra automáticamente las rutas GET, POST, PUT/PATCH y DELETE para productos
Route::apiResource('productos', ProductoController::class);
