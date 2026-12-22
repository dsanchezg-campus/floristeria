@extends('layouts.app')

@section('titulo', 'Editar flor')

@section('contenido')
    <h1>Editar {{ $flor->nombre }}</h1>
    <form action="{{ route('flores.update', $flor) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('flores._form')
        @if ($flor->imagen)
            <img src="{{ asset('storage/' . $flor->imagen) }}" alt="{{ $flor->nombre }}" width="100">
        @else
            Sin imagen
        @endif
        <br><button type="submit">Actualizar</button>
    </form>
@endsection
