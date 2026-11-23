@extends('layouts.app')
@section('titulo', 'Habitaciones disponibles')
@section('contenido')
@php $iconos = ['Simple' => '🛏️', 'Doble' => '🛏️🛏️', 'Suite Presidencial' => '👑']; @endphp
<h4 class="mb-3">Del {{ $in }} al {{ $out }} ({{ $noches }} {{ $noches == 1 ? 'noche' : 'noches' }})</h4>

@if($habitaciones->isEmpty())
    <div class="alert alert-danger">No hay habitaciones libres para ese rango. <a href="{{ route('cliente.buscar') }}">Selecciona otras fechas</a>.</div>
@else
<div class="row g-3">
    @foreach($habitaciones as $h)
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body">
                <div class="fs-1">{{ $iconos[$h->tipoHabitacion] ?? '🛏️' }}</div>
                <h5>{{ $h->tipoHabitacion }} #{{ $h->numero }}</h5>
                <p class="text-muted">{{ $h->descripcion }}</p>
                <p class="mb-1">S/ {{ number_format($h->precioNoche, 2) }} por noche</p>
                <p class="fw-bold fs-5">Total: S/ {{ number_format($h->precioNoche * $noches, 2) }}</p>
                <form method="POST" action="{{ route('cliente.reservar') }}">
                    @csrf
                    <input type="hidden" name="fechaCheckIn" value="{{ $in }}">
                    <input type="hidden" name="fechaCheckOut" value="{{ $out }}">
                    <input type="hidden" name="idHabitacion" value="{{ $h->idHabitacion }}">
                    <button class="btn btn-dark">Reservar</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
