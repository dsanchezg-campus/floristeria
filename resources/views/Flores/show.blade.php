@extends('layouts.app')

@section('titulo', $flor->nombre)

@section('contenido')
    <h1>{{ $flor->id }} - {{ $flor->nombre }}</h1>
    <p>Color: {{ $flor->color }}</p>
    <p>Temporada: {{ $flor->temporada }}</p>
    <p>Precio: {{ number_format($flor->precio, 2, ',', '.') }} €</p>
    <p>Disponible: {{ $flor->disponible() ? 'Sí' : 'No' }}</p>
    <p>Stock: {{ $flor->stock }}</p>
    <p>Ultima actualización: {{ $flor->updated_at }}</p>
    <p>Creado: {{ $flor->created_at }}</p>
    @if ($flor->imagen)
        <img src="{{ asset('storage/' . $flor->imagen) }}" alt="{{ $flor->nombre }}" width="100">
    @else
        Sin imagen
    @endif
    <br><a href="{{ route('flores.index') }}">Volver</a>
@endsection
