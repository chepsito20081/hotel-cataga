@extends('layouts.app')
@section('titulo', 'Iniciar sesión')
@section('contenido')
<div class="card mx-auto shadow-sm" style="max-width:420px">
    <div class="card-body">
        <h4 class="mb-3">Iniciar sesión</h4>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label class="form-label">Correo</label>
            <input type="email" name="correo" value="{{ old('correo') }}" class="form-control mb-3" required>
            <label class="form-label">Clave</label>
            <input type="password" name="clave" class="form-control mb-3" required>
            <button class="btn btn-dark">Ingresar</button>
            <a href="{{ route('registro') }}" class="ms-2">Registrarme como cliente</a>
        </form>
    </div>
</div>
@endsection
