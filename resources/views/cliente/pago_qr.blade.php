@extends('layouts.app')
@section('titulo', 'Pago con QR')
@section('contenido')
@include('partials.stepper', ['paso' => 3])
@php
    $urlPago = url('/pagar/' . $pago->codigoQR);
    $h = $reserva->habitacion;
@endphp

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card overflow-hidden h-100">
            <img src="{{ $h->foto }}" alt="{{ $h->nombre }}" style="height:210px;object-fit:cover;width:100%">
            <div class="card-body">
                <div class="text-suave small">{{ $reserva->codigo }}</div>
                <h4 class="mb-3">{{ $h->nombre }} <small class="text-suave fs-6 fw-normal">#{{ $h->numero }}</small></h4>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-suave">Check-in</span><strong>{{ $reserva->fechaCheckIn->format('d/m/Y') }}</strong></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-suave">Check-out</span><strong>{{ $reserva->fechaCheckOut->format('d/m/Y') }}</strong></div>
                <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-suave">S/ {{ number_format($h->precioNoche, 2) }} × {{ $reserva->noches }} {{ $reserva->noches == 1 ? 'noche' : 'noches' }}</span><strong>S/ {{ number_format($reserva->montoTotal, 2) }}</strong></div>
                <div class="d-flex justify-content-between align-items-center pt-3"><span class="fw-semibold">Total a pagar</span><span class="price-big">S/ {{ number_format($pago->monto, 2) }}</span></div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card" id="cajaPago">
            <div class="card-body p-4">
                <div id="contenidoPago">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6 text-center">
                            <div class="qr-frame"><div id="qr"></div></div>
                            <div class="mt-3"><a class="btn btn-outline-petroleo btn-sm" href="{{ $urlPago }}" target="_blank"><i class="bi bi-box-arrow-up-right me-1"></i>Abrir enlace de pago</a></div>
                            <div class="text-suave mt-2" style="font-size:.72rem;word-break:break-all">{{ $pago->codigoQR }}</div>
                        </div>
                        <div class="col-md-6 text-center" id="relojBox">
                            <div class="ring">
                                <svg viewBox="0 0 120 120" width="150" height="150">
                                    <circle cx="60" cy="60" r="54" class="ring-bg"/>
                                    <circle cx="60" cy="60" r="54" class="ring-fg" id="ring" transform="rotate(-90 60 60)"/>
                                </svg>
                                <div class="ring-text"><div class="font-monospace fw-bold fs-3" id="timer">15:00</div><small class="text-suave">restante</small></div>
                            </div>
                            <div class="mt-3 text-suave small">Tu reserva se libera si no pagas a tiempo</div>
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="row g-3">
                        <div class="col-md-4 d-flex gap-2"><span class="paso-num">1</span><small>Escanea el QR con tu celular</small></div>
                        <div class="col-md-4 d-flex gap-2"><span class="paso-num">2</span><small>Confirma el pago de S/ {{ number_format($pago->monto, 2) }}</small></div>
                        <div class="col-md-4 d-flex gap-2"><span class="paso-num">3</span><small>Esta pantalla avanza sola al detectar tu pago</small></div>
                    </div>
                </div>
                <div id="expirado" class="text-center py-4 d-none">
                    <i class="bi bi-clock-history display-3 text-danger"></i>
                    <h4 class="mt-3">El tiempo de pago ha expirado</h4>
                    <p class="text-suave">La reserva temporal ha sido liberada.</p>
                    <a href="{{ route('cliente.buscar') }}" class="btn btn-gold">Buscar de nuevo</a>
                </div>
            </div>
        </div>

        <div class="card mt-3" id="formBox">
            <div class="card-body">
                <a class="fw-semibold text-decoration-none" data-bs-toggle="collapse" href="#otroMedio"><i class="bi bi-upload me-2"></i>¿Pagaste por otro medio? Envía tu comprobante</a>
                <div class="collapse {{ $errors->has('comprobante') ? 'show' : '' }} mt-3" id="otroMedio">
                    <form method="POST" action="{{ route('cliente.pago.comprobante', $reserva) }}" enctype="multipart/form-data">
                        @csrf
                        <label class="form-label small fw-semibold">Captura o PDF del comprobante (.jpg, .png, .pdf)</label>
                        <input type="file" name="comprobante" accept=".jpg,.jpeg,.png,.pdf" class="form-control mb-3" required>
                        <label class="form-label small fw-semibold">N° de operación (opcional)</label>
                        <input name="nroOperacion" maxlength="50" class="form-control mb-3">
                        <button id="btnEnviar" class="btn btn-petroleo">Ya pagué: enviar comprobante</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
new QRCode(document.getElementById('qr'), { text: @json($urlPago), width: 210, height: 210 });

const TOTAL = {{ $total }};
let resto = {{ $restante }};
const timer = document.getElementById('timer'), ring = document.getElementById('ring'), caja = document.getElementById('relojBox');
const C = 2 * Math.PI * 54;
ring.style.strokeDasharray = C;

function pintar() {
    timer.textContent = String(Math.floor(resto / 60)).padStart(2, '0') + ':' + String(resto % 60).padStart(2, '0');
    ring.style.strokeDashoffset = C * (1 - Math.max(resto, 0) / TOTAL);
    caja.classList.toggle('urgente', resto <= 180);
}

let intervaloEstado;
async function vencer() {
    clearInterval(intervaloEstado);
    document.getElementById('btnEnviar').disabled = true;
    document.getElementById('formBox').classList.add('d-none');
    document.getElementById('contenidoPago').classList.add('d-none');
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
