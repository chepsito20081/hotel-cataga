<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · Catága Club</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/cataga.css') }}" rel="stylesheet">
</head>
<body>
<div class="auth-wrap">
    <div class="auth-hero d-none d-lg-flex"
         style="background-image:linear-gradient(rgba(8,51,60,.78),rgba(10,31,38,.9)),url('{{ asset('img/habitaciones/suite-pres-a.jpg') }}')">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('img/logo.png') }}" width="64" height="64" class="rounded-circle" alt="Catága Club">
            <div><div class="serif fs-3 lh-1">Catága <span class="text-gold">Club</span></div><small class="text-white-50">Sauna · Restaurante · Gym · Hotel</small></div>
        </div>
        <div>
            <span class="eyebrow">Reservas en línea</span>
            <h1 class="display-5 mb-3">Descansa. Reserva.<br>Paga seguro.</h1>
            <p class="lead text-white-75" style="max-width:460px;color:#d7e2e5">Elige tu habitación, paga con QR en minutos y recibe tu confirmación al instante.</p>
            <ul class="list-unstyled mt-4 mb-0" style="color:#d7e2e5">
                <li class="mb-2"><i class="bi bi-shield-check text-gold me-2"></i>Pagos verificados por recepción</li>
                <li class="mb-2"><i class="bi bi-qr-code text-gold me-2"></i>QR único para cada reserva</li>
                <li><i class="bi bi-clock text-gold me-2"></i>Confirmación en minutos</li>
            </ul>
        </div>
        <small class="text-white-50"><i class="bi bi-telephone me-1"></i>Reservas: 967 051 543</small>
    </div>
    <div class="auth-form">
        <div class="d-lg-none text-center mb-4">
            <img src="{{ asset('img/logo.png') }}" width="84" height="84" class="rounded-circle mb-2" alt="Catága Club">
        </div>
        @if(session('ok'))
            <div class="alert alert-success d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i>{{ session('ok') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger d-flex gap-2"><i class="bi bi-exclamation-triangle-fill mt-1"></i>
                <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div></div>
        @endif
        @yield('formulario')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
