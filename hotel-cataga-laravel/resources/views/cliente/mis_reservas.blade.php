@extends('layouts.app')
@section('titulo', 'Mis reservas')
@section('contenido')
<h4 class="mb-3">Mis reservas</h4>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table align-middle mb-0">
    <thead><tr><th>#</th><th>Habitación</th><th>Fechas</th><th>Monto</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    @forelse($reservas as $r)
        <tr>
            <td>{{ $r->codigo }}</td>
            <td>{{ $r->habitacion->tipoHabitacion }} #{{ $r->habitacion->numero }}</td>
            <td>{{ $r->fechaCheckIn->format('Y-m-d') }} → {{ $r->fechaCheckOut->format('Y-m-d') }}</td>
            <td>S/ {{ number_format($r->montoTotal, 2) }}</td>
            <td><span class="badge text-bg-secondary">{{ $r->estado }}</span></td>
            <td>
                @if($r->estado === 'Temporal')
                    <a class="btn btn-sm btn-dark" href="{{ route('cliente.pago', $r) }}">Pagar</a>
                @elseif($r->estado === 'Confirmada')
                    <a class="btn btn-sm btn-success" target="_blank" href="{{ route('cliente.comprobante', $r) }}">Comprobante</a>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Aún no tienes reservas.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
@endsection
