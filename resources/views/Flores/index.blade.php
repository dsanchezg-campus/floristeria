@extends('layouts.app')

@section('titulo', 'Flores')

@section('contenido')
    <h1>Flores</h1>
    <a href="{{ route('flores.create') }}">Nueva flor</a>

    <form action="{{ route('flores.index') }}" method="GET">
        @csrf
        @include('flores._buscador')
        <button type="submit">Buscar</button>
    </form>

    <table border="1" cellpadding="6">
        <tr>
            <th>Nombre</th><th>Temporada</th><th>Precio</th><th>Disponible</th><th>Imagen</th><th></th>
        </tr>

        @forelse ($flores as $flor)
            <tr>
                <td>{{ $flor->nombre }}</td>
                <td>{{ $flor->temporada }}</td>
                <td>{{ number_format($flor->precio, 2, ',', '.') }} €</td>
                <td>{{ $flor->disponible() ? 'Sí' : 'No' }}</td>
                <td>
                    @if ($flor->imagen)
                        <img src="{{ asset('storage/' . $flor->imagen) }}" alt="{{ $flor->nombre }}" width="100">
                    @else
                        Sin imagen
                    @endif
                <td>
                    <a href="{{ route('flores.show', $flor) }}">Ver</a>
                    <a href="{{ route('flores.edit', $flor) }}">Editar</a>
                    <form action="{{ route('flores.destroy', $flor) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Seguro que quieres borrar la flor «{{ $flor->nombre }}»? Esta acción no se puede deshacer.')">Borrar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No hay flores.</td></tr>
        @endforelse
    </table>

    {{ $flores->links() }}

@endsection
