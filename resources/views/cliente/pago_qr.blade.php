@extends('layouts.app')
@section('titulo', 'Pago con QR')
@section('contenido')
@php $urlPago = url('/pagar/' . $pago->codigoQR); @endphp
<div class="card shadow-sm text-center mb-3">
    <div class="card-body">
        <h4>Reserva {{ $reserva->codigo }}</h4>
        <p>{{ $reserva->habitacion->tipoHabitacion }} #{{ $reserva->habitacion->numero }} · {{ $reserva->fechaCheckIn->format('Y-m-d') }} → {{ $reserva->fechaCheckOut->format('Y-m-d') }}</p>
        <div class="display-5 fw-bold">S/ {{ number_format($pago->monto, 2) }}</div>
        <p class="text-muted mt-2 mb-0">Escanea el QR con tu celular para pagar</p>
        <div id="qr" class="my-3 d-inline-block"></div>
        <div>
            <a class="btn btn-outline-dark btn-sm" href="{{ $urlPago }}" target="_blank">Abrir enlace de pago</a>
        </div>
        <p class="mt-2"><small class="text-muted">Código: {{ $pago->codigoQR }}</small></p>
        <div class="display-3 fw-bold font-monospace" id="timer">15:00</div>
        <p>Tiempo restante para pagar</p>
        <div id="expirado" class="alert alert-danger d-none">
            El tiempo de pago ha expirado. La reserva temporal ha sido liberada.
            <a href="{{ route('cliente.buscar') }}">Buscar de nuevo</a>
        </div>
    </div>
</div>

<div class="card shadow-sm" id="formBox">
    <div class="card-body">
        <h5>¿Pagaste por otro medio? Envía tu comprobante</h5>
        <form method="POST" action="{{ route('cliente.pago.comprobante', $reserva) }}" enctype="multipart/form-data">
            @csrf
            <label class="form-label">Captura o PDF del comprobante (.jpg, .png, .pdf)</label>
            <input type="file" name="comprobante" accept=".jpg,.jpeg,.png,.pdf" class="form-control mb-3" required>
            <label class="form-label">N° de operación (opcional)</label>
            <input name="nroOperacion" maxlength="50" class="form-control mb-3">
            <button id="btnEnviar" class="btn btn-dark">Ya pagué: enviar comprobante</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById('qr'), { text: @json($urlPago), width: 220, height: 220 });

let resto = {{ $restante }};
const timer = document.getElementById('timer');
const pintar = () => timer.textContent =
    String(Math.floor(resto / 60)).padStart(2, '0') + ':' + String(resto % 60).padStart(2, '0');

let intervaloEstado;
async function vencer() {
    clearInterval(intervaloEstado);
    document.getElementById('btnEnviar').disabled = true;
    document.getElementById('formBox').classList.add('d-none');
    document.getElementById('expirado').classList.remove('d-none');
    await fetch(@json(route('cliente.pago.expirar', $reserva)), {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json'}
    });
}
pintar();
if (resto <= 0) { vencer(); }
else {
    const i = setInterval(() => { resto--; pintar(); if (resto <= 0) { clearInterval(i); vencer(); } }, 1000);

    // Detecta el pago hecho desde el QR
    intervaloEstado = setInterval(async () => {
        const r = await fetch(@json(route('cliente.pago.estado', $reserva)), {headers: {'Accept': 'application/json'}});
        if (r.ok && (await r.json()).pagado) {
            clearInterval(intervaloEstado); clearInterval(i);
            window.location = @json(route('cliente.reservas'));
        }
    }, 3000);
}
</script>
@endpush
