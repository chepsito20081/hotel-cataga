@extends('layouts.app')
@section('titulo', 'Pagar reserva')
@section('contenido')
<div class="card mx-auto shadow-sm text-center" style="max-width:420px">
    <div class="card-body">
        <div class="fs-1">📱</div>
        <h4>Pago con Yape <small class="text-muted fs-6">(simulado)</small></h4>
        <p class="mb-1">Hotel Cataga Club</p>
        <p class="text-muted">Reserva {{ $pago->reserva->codigo }} · {{ $pago->reserva->habitacion->tipoHabitacion }} #{{ $pago->reserva->habitacion->numero }}</p>
        <div class="display-5 fw-bold mb-3">S/ {{ number_format($pago->monto, 2) }}</div>

        @if($estado === 'pagado')
            <div class="alert alert-success">
                ✅ Pago recibido{{ $pago->nroOperacion ? ' (op. ' . $pago->nroOperacion . ')' : '' }}.<br>
                Recepción confirmará tu reserva en breve.
            </div>
        @elseif($estado === 'vencido')
            <div class="alert alert-danger">Este QR ha vencido. Genera una nueva reserva.</div>
        @else
            <form method="POST" action="{{ route('pagar.confirmar', $pago->codigoQR) }}">
                @csrf
                <button class="btn btn-success btn-lg w-100">Pagar S/ {{ number_format($pago->monto, 2) }}</button>
            </form>
            <p class="text-muted mt-3 mb-0"><small>Es una simulación: no se cobra dinero real.</small></p>
        @endif
    </div>
</div>
@endsection
