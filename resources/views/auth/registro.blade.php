@extends('layouts.auth')
@section('titulo', 'Crear cuenta')
@section('formulario')
<h2 class="mb-1">Crea tu cuenta</h2>
<p class="text-suave mb-4">Regístrate para reservar tu habitación en línea.</p>

<form method="POST" action="{{ route('registro') }}">
    @csrf
    <label class="form-label fw-semibold">Nombre completo</label>
    <div class="input-group mb-3"><span class="input-group-text"><i class="bi bi-person"></i></span>
        <input name="nombre" value="{{ old('nombre') }}" class="form-control" required></div>
    <label class="form-label fw-semibold">DNI</label>
    <div class="input-group mb-3"><span class="input-group-text"><i class="bi bi-card-text"></i></span>
        <input name="dni" value="{{ old('dni') }}" maxlength="12" inputmode="numeric" class="form-control" required></div>
    <label class="form-label fw-semibold">Correo electrónico</label>
    <div class="input-group mb-3"><span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" name="correo" value="{{ old('correo') }}" class="form-control" required></div>
    <label class="form-label fw-semibold">Clave <small class="text-suave fw-normal">(mínimo 6 caracteres)</small></label>
    <div class="input-group mb-4"><span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" name="clave" class="form-control" minlength="6" required></div>
    <button class="btn btn-gold w-100 py-2 fs-6">Crear cuenta</button>
</form>
<p class="text-center mt-3">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="fw-semibold">Inicia sesión</a></p>
@endsection
