<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProductoController;

Route::post('/guardar-categoria',  [CategoriaController:: class, 'store']);
Route::get('/todas-las-categorias',  [CategoriaController:: class, 'index']); 
Route::get('/categorias/{categoria}',  [CategoriaController:: class, 'show']);
Route::delete('/categorias/{categoria}',  [CategoriaController:: class, 'destroy']);
Route::put('/categorias/{categoria}',  [CategoriaController:: class, 'update']);


// ---------------- PRODUCTOS ----------------
Route::post('/guardar-producto', [ProductoController::class, 'store']);
Route::get('/todos-los-productos', [ProductoController::class, 'index']);
Route::get('/producto/{producto}', [ProductoController::class, 'show']);
Route::put('/producto/{producto}', [ProductoController::class, 'update']);
Route::delete('/producto/{producto}', [ProductoController::class,'destroy']);