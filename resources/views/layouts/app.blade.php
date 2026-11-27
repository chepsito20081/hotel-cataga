<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Reservas') · Catága Club</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/cataga.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
@php
    $rol = session('rol');
    $inicio = match ($rol) {
        'recepcionista' => route('recepcion.panel'),
        'cliente' => route('cliente.buscar'),
        'administrador' => route('admin.panel'),
        default => route('login'),
    };
    $nombreRol = ['cliente' => 'Cliente', 'recepcionista' => 'Recepcionista', 'administrador' => 'Administrador'][$rol] ?? '';
@endphp
<nav class="navbar navbar-expand-lg navbar-dark navbar-cataga sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ $inicio }}">
            <img src="{{ asset('img/logo.png') }}" width="40" height="40" alt="Catága Club" class="rounded-circle">
            <span class="serif fs-4">Catága <span class="text-gold">Club</span></span>
        </a>
        @if(session('usuario_id'))
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto ms-lg-4">
                    @if($rol === 'cliente')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('cliente.buscar', 'cliente.catalogo', 'cliente.pago') ? 'active' : '' }}" href="{{ route('cliente.buscar') }}"><i class="bi bi-search me-1"></i>Reservar</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('cliente.reservas') ? 'active' : '' }}" href="{{ route('cliente.reservas') }}"><i class="bi bi-journal-check me-1"></i>Mis reservas</a></li>
                    @elseif($rol === 'recepcionista')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('recepcion.panel') ? 'active' : '' }}" href="{{ route('recepcion.panel') }}"><i class="bi bi-cash-coin me-1"></i>Pagos</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('recepcion.cargos') ? 'active' : '' }}" href="{{ route('recepcion.cargos') }}"><i class="bi bi-exclamation-triangle me-1"></i>Cargos</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('recepcion.habitaciones') ? 'active' : '' }}" href="{{ route('recepcion.habitaciones') }}"><i class="bi bi-door-open me-1"></i>Habitaciones</a></li>
                    @elseif($rol === 'administrador')
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.panel') ? 'active' : '' }}" href="{{ route('admin.panel') }}"><i class="bi bi-people me-1"></i>Usuarios y roles</a></li>
                    @endif
                </ul>
                <div class="d-flex align-items-center gap-3 text-white">
                    <div class="text-end lh-sm d-none d-lg-block">
                        <div class="fw-semibold">{{ session('nombre') }}</div>
                        <small class="text-gold">{{ $nombreRol }}</small>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right me-1"></i>Salir</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</nav>

<main class="flex-grow-1">
    @yield('hero')
    <div class="container py-4">
        @if(session('ok'))
            <div class="alert alert-success d-flex align-items-center gap-2 shadow-sm"><i class="bi bi-check-circle-fill"></i>{{ session('ok') }}</div>
        @endif
        @if($errors->any() && !$__env->hasSection('sin_errores'))
            <div class="alert alert-danger shadow-sm d-flex gap-2">
                <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            </div>
        @endif
        @yield('contenido')
    </div>
</main>

<footer class="footer-cataga py-4 mt-auto">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('img/logo.png') }}" width="46" height="46" class="rounded-circle" alt="">
            <div><div class="serif text-white fs-5">Catága Club</div><small>Sauna · Restaurante · Gym · Hotel</small></div>
        </div>
        <div class="text-end"><i class="bi bi-telephone-fill me-1"></i>Reservas: <a href="tel:967051543">967 051 543</a><br><small>© {{ date('Y') }} Catága Club. Todos los derechos reservados.</small></div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
