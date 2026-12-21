<?php

namespace App\Http\Controllers;

use App\Models\Flor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use App\Enums\Temporadas;

class FlorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $flores = Flor::query();

        if ($request->hasAny(['nombre', 'color', 'temporada', 'disponible'])) {
            $filter = $request->validate([
                'nombre' => 'nullable|string|max:255',
                'color' => 'nullable|string|max:255',
                'temporada' => ['nullable', new Enum(Temporadas::class)],
                'disponible' => 'nullable|in:disponible,no disponible',
            ], [
                'nombre.string' => 'El nombre debe ser una cadena de texto',
                'color.string' => 'El color debe ser una cadena de texto',
                'temporada' => 'La temporada debe ser Primavera, Verano, Otoño o Invierno',
                'disponible.in' => 'El valor de disponible debe ser "disponible" o "no disponible"',
            ]);

            $flores = $flores->when($filter['nombre'] ?? null, fn ($query, $nombre) => $query->where('nombre', 'like', "%{$nombre}%"))
                ->when($filter['color'] ?? null, fn ($query, $color) => $query->where('color', 'like', "%{$color}%"))
                ->when($filter['temporada'] ?? null, fn ($query, $temporada) => $query->where('temporada', $temporada))
                ->when($filter['disponible'] ?? null, fn ($query, $disponible) => $disponible === 'disponible' ? $query->where('stock', '>', 0) : $query->where('stock', '=', 0));
        }

        $flores = $flores->orderBy('nombre')->paginate(5)->withQueryString();
        $temporadas = Temporadas::values();
        return view('flores.index', compact('flores'), compact('temporadas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $temporadas = Temporadas::values();
        return view('flores.create', compact('temporadas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate($this->reglas(), [
            'nombre.required' => 'El nombre es obligatorio',
            'color.required' => 'El color es obligatorio',
            'temporada.required' => 'La temporada es obligatoria',
            'temporada.in' => 'La temporada debe ser primavera, verano, otoño o invierno',
            'precio.required' => 'El precio es obligatorio',
            'precio.numeric' => 'El precio debe ser un número',
            'precio.min' => 'El precio debe ser mayor o igual a 0',
            'stock.required' => 'El stock es obligatorio',
            'stock.integer' => 'El stock debe ser un número entero',
            'stock.min' => 'El stock debe ser mayor o igual a 0',
        ]);
        Flor::create($datos);

        return redirect()->route('flores.index')->with('mensaje', 'Flor creada');
    }

    /**
     * Display the specified resource.
     */
    public function show(Flor $flor)
    {
        return view('flores.show', compact('flor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Flor $flor)
    {
        return view('flores.edit', compact('flor'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Flor $flor)
    {
        $datos = $request->validate($this->reglas());

        $flor->update($datos);

        return redirect()->route('flores.index')->with('mensaje', 'Flor actualizada');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Flor $flor)
    {
        $flor->delete();

        return redirect()->route('flores.index')->with('mensaje', 'Flor eliminada');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function reglas(): array
    {
        return [
            'nombre' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'temporada' => ['required', new Enum(Temporadas::class)],
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ];
    }
}
