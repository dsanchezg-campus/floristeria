<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
 * Nivel 1: Consultas básicas
 */
Route::get('/nivel1/flores', function () {
    return response()->json(DB::select('SELECT * FROM flores'));
});
Route::get('/nivel1/flores/{id}', function ($id) {
    return response()->json(DB::select('SELECT * FROM flores WHERE id = ?', [$id]));
})->whereNumber('id');
Route::get('/nivel1/flores/filtro/{texto}', function ($texto) {
    return response()->json(DB::select('SELECT * FROM flores WHERE nombre LIKE ? OR color LIKE ? OR temporada LIKE ?', ["%{$texto}%", "%{$texto}%", "%{$texto}%"]));
});

/*
 * Nivel 1: Consultas con filtros
 */
Route::get('/nivel1/flores/baratos/{precio}', function ($precio) {
    return response()->json(DB::select('SELECT * FROM flores WHERE precio <= ? ORDER BY precio ASC', [$precio]));
});
Route::get('/nivel1/flores/stats', function () {
    return response()->json(DB::select('SELECT COUNT(*) as total, SUM(stock) as stock_total, ROUND(AVG(precio), 2) as precio_promedio FROM flores'));
});
