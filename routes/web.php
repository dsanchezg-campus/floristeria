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
});
Route::get('/nivel1/flores/filtro/{texto}', function ($texto) {
    return response()->json(DB::select('SELECT * FROM flores WHERE nombre LIKE ? OR color LIKE ? OR temporada LIKE ?', ["%{$texto}%", "%{$texto}%", "%{$texto}%"]));
});

