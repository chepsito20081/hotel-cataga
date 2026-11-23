@extends('layouts.app')
@section('titulo', 'Registro')
@section('contenido')
<div class="card mx-auto shadow-sm" style="max-width:420px">
    <div class="card-body">
        <h4 class="mb-3">Registro de cliente</h4>
        <form method="POST" action="{{ route('registro') }}">
            @csrf
            <label class="form-label">Nombre completo</label>
            <input name="nombre" value="{{ old('nombre') }}" class="form-control mb-3" required>
            <label class="form-label">DNI</label>
            <input name="dni" value="{{ old('dni') }}" maxlength="12" class="form-control mb-3" required>
            <label class="form-label">Correo</label>
            <input type="email" name="correo" value="{{ old('correo') }}" class="form-control mb-3" required>
            <label class="form-label">Clave (mínimo 6 caracteres)</label>
            <input type="password" name="clave" class="form-control mb-3" required>
            <button class="btn btn-dark">Crear cuenta</button>
            <a href="{{ route('login') }}" class="ms-2">Volver</a>
        </form>
    </div>
</div>
@endsection
