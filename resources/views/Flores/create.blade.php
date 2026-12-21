@extends('layouts.app')

@section('titulo', 'Nueva flor')

@section('contenido')
    <h1>Nueva flor</h1>
    <form action="{{ route('flores.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('flores._form')
        <button type="submit">Guardar</button>
    </form>
@endsection
