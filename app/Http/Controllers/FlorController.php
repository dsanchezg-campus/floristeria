<?php

namespace App\Http\Controllers;

use App\Models\Flor;
use Illuminate\Http\Request;
use App\Enums\Temporadas;
use App\Http\Requests\FlorPostRequest;

class FlorController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(FlorPostRequest $request)
    {
        $flores = Flor::query();

        if ($request->hasAny(['nombre', 'color', 'temporada', 'disponible'])) {
            $filter = $request->validated();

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
    public function store(FlorPostRequest $request)
    {
        $datos = $request->validated();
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
        $temporadas = Temporadas::values();
        return view('flores.edit', compact('flor', 'temporadas'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(FlorPostRequest $request, Flor $flor)
    {
        $datos = $request->validated();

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

}
