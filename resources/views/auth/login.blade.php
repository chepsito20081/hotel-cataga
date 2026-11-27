@extends('layouts.auth')
@section('titulo', 'Iniciar sesión')
@section('formulario')
<h2 class="mb-1">Bienvenido</h2>
<p class="text-suave mb-4">Ingresa para reservar o gestionar pagos.</p>

<form method="POST" action="{{ route('login') }}">
    @csrf
    <label class="form-label fw-semibold">Correo electrónico</label>
    <div class="input-group mb-3">
        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" name="correo" id="correo" value="{{ old('correo') }}" class="form-control" placeholder="tucorreo@ejemplo.com" required autofocus>
    </div>
    <label class="form-label fw-semibold">Clave</label>
    <div class="input-group mb-4">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" name="clave" id="clave" class="form-control" placeholder="••••••••" required>
        <button class="btn btn-outline-secondary" type="button" id="ver"><i class="bi bi-eye"></i></button>
    </div>
    <button class="btn btn-gold w-100 py-2 fs-6">Ingresar</button>
</form>

<p class="text-center mt-3 mb-4">¿No tienes cuenta? <a href="{{ route('registro') }}" class="fw-semibold">Regístrate como cliente</a></p>

<div class="card border-0 bg-light">
    <div class="card-body py-3">
        <a class="text-decoration-none small fw-semibold" data-bs-toggle="collapse" href="#demo"><i class="bi bi-lightning-charge text-gold me-1"></i>Cuentas de prueba</a>
        <div class="collapse mt-2" id="demo">
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm btn-outline-petroleo" onclick="rellenar('juan@gmail.com')"><i class="bi bi-person me-1"></i>Cliente</button>
                <button type="button" class="btn btn-sm btn-outline-petroleo" onclick="rellenar('recep01@hotelcataga.pe')"><i class="bi bi-person-badge me-1"></i>Recepcionista</button>
                <button type="button" class="btn btn-sm btn-outline-petroleo" onclick="rellenar('admin@hotelcataga.pe')"><i class="bi bi-shield-lock me-1"></i>Administrador</button>
            </div>
            <small class="text-suave d-block mt-2">Clave de ambas: 123456</small>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.getElementById('ver').addEventListener('click', () => {
    const c = document.getElementById('clave');
    c.type = c.type === 'password' ? 'text' : 'password';
});
function rellenar(correo) {
    document.getElementById('correo').value = correo;
    document.getElementById('clave').value = '123456';
}
</script>
@endpush
