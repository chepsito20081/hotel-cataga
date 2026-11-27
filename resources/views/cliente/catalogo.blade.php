@extends('layouts.app')
@section('titulo', 'Habitaciones disponibles')
@section('contenido')
@include('partials.stepper', ['paso' => 2])
@php
    $fIn = \Carbon\Carbon::parse($in)->locale('es')->isoFormat('ddd D MMM YYYY');
    $fOut = \Carbon\Carbon::parse($out)->locale('es')->isoFormat('ddd D MMM YYYY');
    $tipos = $habitaciones->pluck('tipoHabitacion')->unique();
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <h2 class="mb-1">Habitaciones disponibles</h2>
        <div class="text-suave"><i class="bi bi-calendar-event me-1"></i>{{ $fIn }} → {{ $fOut }} · <strong>{{ $noches }} {{ $noches == 1 ? 'noche' : 'noches' }}</strong></div>
    </div>
    <a href="{{ route('cliente.buscar') }}" class="btn btn-outline-petroleo btn-sm"><i class="bi bi-pencil me-1"></i>Cambiar fechas</a>
</div>

@if($habitaciones->isEmpty())
    <div class="card"><div class="card-body text-center py-5">
        <i class="bi bi-calendar-x display-4 text-danger"></i>
        <h4 class="mt-3">No hay habitaciones libres para esas fechas</h4>
        <p class="text-suave">Prueba con otro rango de fechas.</p>
        <a href="{{ route('cliente.buscar') }}" class="btn btn-gold">Seleccionar otras fechas</a>
    </div></div>
@else
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
        <div class="d-flex flex-wrap gap-2" id="filtros">
            <button type="button" class="filter-chip active" data-tipo="todos">Todas ({{ $habitaciones->count() }})</button>
            @foreach($tipos as $t)
                <button type="button" class="filter-chip" data-tipo="{{ $t }}">{{ $t }}</button>
            @endforeach
        </div>
        <div class="input-group input-group-sm" style="max-width:300px">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input id="buscarHab" class="form-control" placeholder="Buscar por nombre (ej.: Oasis, Doble…)">
        </div>
    </div>
    <div id="sinResultados" class="card d-none mb-4"><div class="card-body text-center text-suave py-4"><i class="bi bi-search fs-3 d-block"></i>Ninguna habitación coincide con tu búsqueda.</div></div>

    <div class="row g-4">
        @foreach($habitaciones as $h)
            <div class="col-md-6 col-xl-4 hab" data-tipo="{{ $h->tipoHabitacion }}" data-nombre="{{ mb_strtolower($h->nombre . ' ' . $h->numero . ' ' . $h->tipoHabitacion) }}">
                <div class="card room-card h-100">
                    <div id="car{{ $h->idHabitacion }}" class="carousel slide">
                        <span class="badge-tipo">{{ $h->tipoHabitacion }}</span>
                        <div class="carousel-inner">
                            @foreach($h->fotos as $k => $foto)
                                <div class="carousel-item {{ $k === 0 ? 'active' : '' }}"><img src="{{ $foto }}" class="room-img" alt="{{ $h->nombre }}" loading="lazy"></div>
                            @endforeach
                        </div>
                        @if(count($h->fotos) > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#car{{ $h->idHabitacion }}" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
                            <button class="carousel-control-next" type="button" data-bs-target="#car{{ $h->idHabitacion }}" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h4 class="mb-1">{{ $h->nombre }} <small class="text-suave fs-6 fw-normal">#{{ $h->numero }}</small></h4>
                        <p class="text-suave small">{{ $h->descripcion }}</p>
                        <div class="mb-3">
                            @foreach($h->amenidades as $am)
                                <span class="chip"><i class="bi {{ $am[0] }}"></i>{{ $am[1] }}</span>
                            @endforeach
                        </div>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-end mb-3">
                                <div><div class="text-suave small">S/ {{ number_format($h->precioNoche, 2) }} por noche</div>
                                    <div class="price-big">S/ {{ number_format($h->precioNoche * $noches, 2) }}</div></div>
                                <small class="text-suave">{{ $noches }} {{ $noches == 1 ? 'noche' : 'noches' }}</small>
                            </div>
                            <form method="POST" action="{{ route('cliente.reservar') }}">
                                @csrf
                                <input type="hidden" name="fechaCheckIn" value="{{ $in }}">
                                <input type="hidden" name="fechaCheckOut" value="{{ $out }}">
                                <input type="hidden" name="idHabitacion" value="{{ $h->idHabitacion }}">
                                <button class="btn btn-petroleo w-100 py-2">Reservar y pagar <i class="bi bi-arrow-right ms-1"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection

@push('scripts')
<script>
let tipoSel = 'todos';
const filtros = document.getElementById('filtros'), buscarHab = document.getElementById('buscarHab');
function aplicar() {
    const q = buscarHab.value.toLowerCase().trim();
    let n = 0;
    document.querySelectorAll('.hab').forEach(c => {
        const ok = (tipoSel === 'todos' || c.dataset.tipo === tipoSel) && (!q || c.dataset.nombre.includes(q));
        c.classList.toggle('d-none', !ok);
        if (ok) n++;
    });
    document.getElementById('sinResultados').classList.toggle('d-none', n > 0);
}
if (filtros) {
    filtros.addEventListener('click', e => {
        const b = e.target.closest('button'); if (!b) return;
        tipoSel = b.dataset.tipo;
        filtros.querySelectorAll('button').forEach(x => x.classList.toggle('active', x === b));
        aplicar();
    });
    buscarHab.addEventListener('input', aplicar);
}
</script>
@endpush
