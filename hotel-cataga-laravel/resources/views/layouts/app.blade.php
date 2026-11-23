<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Hotel Cataga Club')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark mb-4" style="background:#0f3d3e">
    <div class="container">
        <span class="navbar-brand">🏨 Hotel Cataga Club</span>
        @if(session('usuario_id'))
            <div class="d-flex align-items-center gap-3 text-white">
                <span>{{ session('nombre') }}</span>
                @if(session('rol') === 'cliente')
                    <a class="text-warning text-decoration-none" href="{{ route('cliente.buscar') }}">Reservar</a>
                    <a class="text-warning text-decoration-none" href="{{ route('cliente.reservas') }}">Mis reservas</a>
                @else
                    <a class="text-warning text-decoration-none" href="{{ route('recepcion.panel') }}">Panel</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="btn btn-sm btn-outline-light">Salir</button>
                </form>
            </div>
        @endif
    </div>
</nav>
<main class="container pb-5">
    @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    @yield('contenido')
</main>
@stack('scripts')
</body>
</html>
