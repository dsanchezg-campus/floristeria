<?php

namespace App\Http\Controllers;

use App\Models\Flor;
use Illuminate\Http\Request;

class FlorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $flores = Flor::orderBy('nombre')->get();
        return view('flores.index', compact('flores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('flores.create');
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
            'temporada' => 'required|in:primavera,verano,otoño,invierno',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ];
    }
}
