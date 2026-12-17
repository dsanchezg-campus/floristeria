<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Flor;
use App\Http\Controllers\FlorController;

Route::get('/', function () {
    return view('welcome');
});
/*
|--------------------------------------------------------------------------
|   RUTAS MVC
|--------------------------------------------------------------------------
*/

Route::resource('flores', FlorController::class)->parameters([
    'flores' => 'flor',
]);

/*
|--------------------------------------------------------------------------
| NIVEL 1: SQL DIRECTO
|--------------------------------------------------------------------------
*/

/*
 * Nivel 1: Consultas básicas
 */

/**
 * Rutas para consultar todas las flores, una flor por ID y filtrar flores por texto en nombre, color o temporada.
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

/**
 * Rutas para consultar flores con precio menor o igual a un valor dado y obtener estadísticas de las flores (flores, existencias, precios: máximo, mínimo, promedio).
 */
Route::get('/nivel1/flores/baratos/{precio}', function ($precio) {
    return response()->json(DB::select('SELECT * FROM flores WHERE precio <= ? ORDER BY precio ASC', [$precio]));
});
Route::get('/nivel1/flores/stats', function () {
    return response()->json(DB::select('SELECT COUNT(*) as total, SUM(stock) as stock_total, ROUND(AVG(precio), 2) as precio_promedio, MAX(precio) as max_precio, MIN(precio) as min_precio FROM flores'));
});

/*
 * Nivel 1: Modificaciones
 */

/**
 * Rutas para insertar flor, actualizar stock, actualizar precio y eliminar flor según su ID.
 */
Route::get('/nivel1/flores/insertar', function () {
    $data = [
        'nombre' => 'Lavanda',
        'color' => 'Violeta',
        'temporada' => 'Verano',
        'precio' => 6.50,
        'stock' => 90,
        'created_at' => now(),
        'updated_at' => now(),
    ];

    DB::insert('INSERT INTO flores (nombre, color, temporada, precio, stock, created_at, updated_at) VALUES (:nombre, :color, :temporada, :precio, :stock, :created_at, :updated_at)', $data);

    return response()->json(['Flor creada exitosamente']);
});
Route::get('/nivel1/flores/actualizar-stock/{id}/{stock}', function ($id, $stock) {
    DB::update('UPDATE flores SET stock = ? WHERE id = ?', [$stock, $id]);
    return response()->json(['Flor actualizada exitosamente']);
});
Route::get('/nivel1/flores/actualizar-precio/{id}/{precio}', function ($id, $precio) {
    DB::update('UPDATE flores SET precio = ?, updated_at = ? WHERE id = ?', [$precio, now(), $id]);
    return response()->json(['Flor actualizada exitosamente']);
});
Route::get('/nivel1/flores/eliminar/{id}', function ($id) {
    DB::delete('DELETE FROM flores WHERE id = ?', [$id]);
    return response()->json(['Flor eliminada exitosamente']);
});

/*
|--------------------------------------------------------------------------
| NIVEL 2: QUERY BUILDER
|--------------------------------------------------------------------------
*/

/*
 * Nivel 2: Consultas básicas
 */

/**
 * Rutas para consultar todas las flores, una flor por ID y filtrar flores por precio o stock.
 */
Route::get('/nivel2/flores', function () {
    return response()->json(DB::table('flores')->get());
});
Route::get('/nivel2/flores/{id}', function ($id) {
    return response()->json(DB::table('flores')->where('id', $id)->first());
})->whereNumber('id');
Route::get('/nivel2/flores/filtro/{valor}', function ($valor) {
    return response()->json(DB::table('flores')->where('precio', $valor)
    ->orWhere('stock', $valor)
    ->orderBy('precio', 'desc')->get());
});

/*
 * Nivel 2: consultas avanzadas
 */

/**
 * Rutas para obtener estadísticas de las flores (flores, existencias, precios: máximo, mínimo, promedio) y buscar por texto segun nombre, color o temporada.
 */
Route::get('/nivel2/flores/stats', function () {
    return response()->json([
        'total' => DB::table('flores')->count(),
        'stock_total' => DB::table('flores')->sum('stock'),
        'precio_promedio' => round(DB::table('flores')->avg('precio'), 2),
        'max_precio' => DB::table('flores')->max('precio'),
        'min_precio' => DB::table('flores')->min('precio'),
    ]);
});
Route::get('/nivel2/flores/buscar/{texto}', function ($texto) {
    return response()->json(DB::table('flores')->where('nombre', 'like', "%{$texto}%")
        ->orWhere('color', 'like', "%{$texto}%")
        ->orWhere('temporada', 'like', "%{$texto}%")
        ->get());
});

/*
 * Nivel 2: Modificaciones
 */

/**
 * Rutas para insertar flor, actualizar stock según su ID, actualizar precio según su ID y eliminar flor según su ID.
 */
Route::get('/nivel2/flores/insertar', function () {
    $data = [
        'nombre' => 'Hortensia',
        'color' => 'Azul',
        'temporada' => 'Verano',
        'precio' => 14.50,
        'stock' => 40,
        'created_at' => now(),
        'updated_at' => now(),
    ];

    DB::table('flores')->insert($data);
    return response()->json(['Flor creada exitosamente']);
});
Route::get('/nivel2/flores/actualizar-stock/{id}/{stock}', function ($id, $stock) {
    DB::table('flores')->where('id', $id)->update(['stock' => $stock, 'updated_at' => now()]);
    return response()->json(['Flor actualizada exitosamente']);
});
Route::get('/nivel2/flores/actualizar-precio/{id}/{precio}', function ($id, $precio) {
    DB::table('flores')->where('id', $id)->update(['precio' => $precio, 'updated_at' => now()]);
    return response()->json(['Flor actualizada exitosamente']);
});
Route::get('/nivel2/flores/eliminar/{id}', function ($id) {
    DB::table('flores')->where('id', $id)->delete();
    return response()->json(['Flor eliminada exitosamente']);
});

/*
|--------------------------------------------------------------------------
| NIVEL 3: Eloquent ORM
|--------------------------------------------------------------------------
*/

/**
 * a) Ruta para consultar todas las flores.
 * b) Ruta para consultar una flor por ID.
 * c) Ruta para filtrar flores por texto en nombre, color o temporada.
 * d) Ruta para insertar una nueva flor.
 * e) Rutas para actualizar stock y precio de una flor según su ID.
 * f) Ruta para eliminar una flor según su ID.
 */

// a)
Route::get('/nivel3/flores', function () {
    return response()->json(Flor::all());
});

// b)
Route::get('/nivel3/flores/{id}', function ($id) {
    return response()->json(Flor::findOrFail($id));
})->whereNumber('id');

// c)
Route::get('/nivel3/flores/filtro/{valor}', function ($valor) {
    $flores = Flor::where('nombre', 'LIKE', "%{$valor}%")
        ->orWhere('color', 'LIKE', "%{$valor}%")
        ->orWhere('temporada', 'LIKE', "%{$valor}%")
        ->get();

    return response()->json($flores);
});

// d)
Route::get('/nivel3/flores/insertar', function () {
    $data = [
        'nombre' => 'Camelia',
        'color' => 'Blanco',
        'temporada' => 'Invierno',
        'precio' => 11.75,
        'stock' => 55,
    ];

    Flor::create($data);
    return response()->json(['Flor creada exitosamente']);
});

// e)
Route::get('/nivel3/flores/actualizar-stock/{id}/{stock}', function ($id, $stock) {
    $flor = Flor::findOrFail($id);
    $flor->stock = $stock;
    $flor->save(); // Requiere 'stock' en $fillable

    return response()->json(['mensaje' => 'Stock actualizado', 'flor' => $flor]);
});
Route::get('/nivel3/flores/actualizar-precio/{id}/{precio}', function ($id, $precio) {
    $flor = Flor::findOrFail($id);
    $flor->precio = $precio;
    $flor->save(); // Requiere 'precio' en $fillable

    return response()->json(['mensaje' => 'Precio actualizado', 'flor' => $flor]);
});

// f)
Route::get('/nivel3/flores/eliminar/{id}', function ($id) {
    $flor = Flor::findOrFail($id);
    $flor->delete();

    return response()->json(['mensaje' => 'Flor eliminada', 'flor' => $flor]);
});
