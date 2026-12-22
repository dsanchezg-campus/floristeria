<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flor extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'flores';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombre',
        'color',
        'temporada',
        'precio',
        'stock',
        'imagen'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
        'nombre' => 'string',
        'color' => 'string',
        'temporada' => \App\Enums\Temporadas::class,
        'precio' => 'decimal:2',
        'stock' => 'integer',
        'imagen' => 'string'
    ];

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Determine if the flower is available.
     *
     * @return bool
     */
    public function disponible(): bool
    {
    return $this->stock > 0;
    }

}
