<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo', 'Floristería')</title>
</head>
<body>
    <nav><a href="{{ route('flores.index') }}">Flores</a></nav>

    @if (session('mensaje'))
        <p><strong>{{ session('mensaje') }}</strong></p>
    @endif

    <main>
        @yield('contenido')
    </main>

</body>
</html>
