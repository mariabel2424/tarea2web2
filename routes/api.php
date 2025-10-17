<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProductoController;

//Route::get('/user', function (Request $request) {
 //   return $request->user();
//})->middleware('auth:sanctum');

//Declarar rutas de categoria
Route::post('/guardar-categoria', [CategoriaController::class, 'store']);
Route::get('/consultar-todas-categorias', [CategoriaController::class, 'index']);
Route::get('/consultar-una-categoria/{categoria}', [CategoriaController::class, 'show']);
Route::put('/actualizar-categoria/{categoria}', [CategoriaController::class, 'update']);
Route::delete('/eliminar-categoria/{categoria}', [CategoriaController::class, 'destroy']);

//Declarar las rutas de producto

Route::get('/consultar-todos-productos', [ProductoController::class, 'index']);
Route::get('/consultar-un-producto/{producto}', [ProductoController::class, 'show']);
Route::post('/guardar-producto', [ProductoController::class, 'store']);
Route::put('/actualizar-producto/{producto}', [ProductoController::class, 'update']);
Route::delete('/eliminar-producto/{producto}', [ProductoController::class, 'destroy']);
