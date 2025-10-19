<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PedidoController;

/*
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('public', function (Request $request) {
    return response()->json(['message' => 'Hola.']);
});
*/

// Endpoints para crear usuarios y pedidos
Route::post('/usuarios', [UsuarioController::class, 'store']);
Route::post('/pedidos', [PedidoController::class, 'store']);

// Obtener pedidos por usuario
Route::get('/usuarios/{id}/pedidos', [PedidoController::class, 'getByUser']);

// Obtener todos los pedidos paginados con detalle del usuario
Route::get('/pedidos', [PedidoController::class, 'index']);

// Filtrar pedidos por rango de total
Route::get('/pedidos/rango', [PedidoController::class, 'filterByTotalRango']);

// Buscar usuarios por prefijo de nombre
Route::get('/usuarios/search', [UsuarioController::class, 'searchByName']);

// Contar pedidos por usuario
Route::get('/usuarios/{id}/pedidos/count', [PedidoController::class, 'countByUser']);

// Obtener todos los pedidos ordenados por total descendente
Route::get('/pedidos/ordenados', [PedidoController::class, 'getAllOrderedByTotal']);

// Obtener la suma total del campo 'total' en pedidos
Route::get('/pedidos/suma-total', [PedidoController::class, 'sumTotal']);

// Pedido mas económico con usuario
Route::get('/pedidos/economico', [PedidoController::class, 'getMenorTotalUser']);

// Obtener pedidos agrupados por usuario (Eloquent)
Route::get('/pedidos/agrupados', [PedidoController::class, 'groupByPedidosUsuario']);

