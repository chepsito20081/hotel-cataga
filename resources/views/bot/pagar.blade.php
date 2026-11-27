@extends('layouts.app')
@section('titulo', 'Pagar reserva')
@section('contenido')
<div class="pay-phone mx-auto my-3">
    <div class="pay-head">
        <span><i class="bi bi-phone me-2"></i>Pago con Yape</span>
        <span class="badge text-bg-light">Simulado</span>
    </div>
    <div class="pay-body text-center">
        <img src="{{ asset('img/logo.png') }}" width="72" height="72" class="rounded-circle mb-2" alt="">
        <div class="text-suave small">Pagarás a</div>
        <h4 class="mb-3">Catága Club</h4>
        <div class="display-5 fw-bold mb-1" style="color:#742284">S/ {{ number_format($pago->monto, 2) }}</div>
        <div class="text-suave small mb-4">{{ $pago->reserva->codigo }} · {{ $pago->reserva->habitacion->nombre }}</div>

        @if($estado === 'pagado')
            <div class="alert alert-success mb-0">
                <i class="bi bi-check-circle-fill fs-3 d-block mb-1"></i>
                <strong>¡Pago recibido!</strong><br>
                @if($pago->nroOperacion)<small>Operación {{ $pago->nroOperacion }}</small><br>@endif
                <small>Recepción confirmará tu reserva en breve.</small>
            </div>
        @elseif($estado === 'cancelado')
            <div class="alert alert-secondary mb-0"><i class="bi bi-slash-circle fs-3 d-block mb-1"></i>Esta reserva fue cancelada. Ya no se puede pagar.</div>
        @elseif($estado === 'vencido')
            <div class="alert alert-danger mb-0"><i class="bi bi-clock-history fs-3 d-block mb-1"></i>Este QR ha vencido. Genera una nueva reserva.</div>
        @else
            @if($errors->any())<div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ route('pagar.confirmar', $pago->codigoQR) }}">
                @csrf
                <button class="btn btn-yape w-100 py-3 fs-5 rounded-pill">Pagar S/ {{ number_format($pago->monto, 2) }}</button>
            </form>
            <p class="text-suave mt-3 mb-0 small">Es una simulación: no se cobra dinero real.</p>
        @endif
    </div>
</div>
@endsection
