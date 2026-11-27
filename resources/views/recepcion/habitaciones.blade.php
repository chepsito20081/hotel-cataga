@extends('layouts.app')
@section('titulo', 'Habitaciones')
@section('contenido')
@php
    $disp = $habitaciones->where('estado', 'Disponible')->count();
    $proc = $habitaciones->where('estado', 'Bloqueada')->count();
    $res = $habitaciones->where('estado', 'Reservada')->count();
@endphp
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="mb-0">Estado de habitaciones</h2>
    <a href="{{ route('recepcion.panel') }}" class="btn btn-outline-petroleo"><i class="bi bi-arrow-left me-1"></i>Volver a pagos</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-4"><div class="card"><div class="card-body text-center"><div class="stat-num text-success">{{ $disp }}</div><small class="text-suave">Disponibles</small></div></div></div>
    <div class="col-4"><div class="card"><div class="card-body text-center"><div class="stat-num text-warning">{{ $proc }}</div><small class="text-suave">En proceso de pago</small></div></div></div>
    <div class="col-4"><div class="card"><div class="card-body text-center"><div class="stat-num text-danger">{{ $res }}</div><small class="text-suave">Reservadas</small></div></div></div>
</div>

<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <div class="d-flex flex-wrap gap-2" id="filtros">
        <button type="button" class="filter-chip active" data-f="todos">Todas</button>
        <button type="button" class="filter-chip" data-f="Disponible">Disponibles</button>
        <button type="button" class="filter-chip" data-f="Bloqueada">En proceso de pago</button>
        <button type="button" class="filter-chip" data-f="Reservada">Reservadas</button>
    </div>
    <div class="input-group input-group-sm" style="max-width:280px">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input id="buscar" class="form-control" placeholder="Buscar por nombre de habitación…">
    </div>
</div>

<div class="row g-4" id="lista">
    @foreach($habitaciones as $h)
        <div class="col-md-6 col-xl-4 hab" data-estado="{{ $h->estado }}" data-texto="{{ mb_strtolower($h->nombre . ' ' . $h->numero . ' ' . $h->tipoHabitacion) }}">
            <div class="card room-card h-100">
                <div class="position-relative">
                    <img src="{{ $h->foto }}" class="room-img" style="height:190px" alt="{{ $h->nombre }}" loading="lazy">
                    <span class="badge-tipo">{{ $h->tipoHabitacion }}</span>
                </div>
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">{{ $h->nombre }}</h5>
                        <small class="text-suave">#{{ $h->numero }} · S/ {{ number_format($h->precioNoche, 2) }} por noche</small>
                    </div>
                    <x-estado :valor="$h->estado" />
                </div>
            </div>
        </div>
    @endforeach
</div>
<div id="vacio" class="text-center text-suave p-5 d-none"><i class="bi bi-inbox fs-3 d-block"></i>No hay habitaciones con ese filtro</div>
@endsection

@push('scripts')
<script>
let filtro = 'todos';
const filtros = document.getElementById('filtros'), buscar = document.getElementById('buscar');
function aplicar() {
    const q = buscar.value.toLowerCase().trim();
    let n = 0;
    document.querySelectorAll('.hab').forEach(c => {
        const ok = (filtro === 'todos' || c.dataset.estado === filtro) && (!q || c.dataset.texto.includes(q));
        c.classList.toggle('d-none', !ok);
        if (ok) n++;
    });
    document.getElementById('vacio').classList.toggle('d-none', n > 0);
}
filtros.addEventListener('click', e => {
    const b = e.target.closest('button'); if (!b) return;
    filtro = b.dataset.f;
    filtros.querySelectorAll('button').forEach(x => x.classList.toggle('active', x === b));
    aplicar();
});
buscar.addEventListener('input', aplicar);
</script>
@endpush
