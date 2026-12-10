<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FloresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('flores')->insert([[
            'nombre' => 'Rosa',
            'color' => 'Rojo',
            'temporada' => 'Primavera',
            'precio' => 10.99,
            'stock' => 100,
            'created_at' => now(),
            'updated_at' => now()
        ], [
            'nombre' => 'Tulipán',
            'color' => 'Amarillo',
            'temporada' => 'Primavera',
            'precio' => 8.99,
            'stock' => 50,
            'created_at' => now(),
            'updated_at' => now()
        ], [
            'nombre' => 'Girasol',
            'color' => 'Amarillo',
            'temporada' => 'Verano',
            'precio' => 5.99,
            'stock' => 75,
            'created_at' => now(),
            'updated_at' => now()
        ], [
            'nombre' => 'Orquídea',
            'color' => 'Morado',
            'temporada' => 'Invierno',
            'precio' => 15.99,
            'stock' => 30,
            'created_at' => now(),
            'updated_at' => now()
        ], [
            'nombre' => 'Lirio',
            'color' => 'Blanco',
            'temporada' => 'Verano',
            'precio' => 12.99,
            'stock' => 60,
            'created_at' => now(),
            'updated_at' => now()
        ], [
            'nombre' => 'Margarita',
            'color' => 'Blanco',
            'temporada' => 'Verano',
            'precio' => 4.99,
            'stock' => 80,
            'created_at' => now(),
            'updated_at' => now()
        ]]);
    }
}
