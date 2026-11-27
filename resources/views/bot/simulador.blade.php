@extends('layouts.app')
@section('titulo', 'Simulador BotPagos')
@section('contenido')
<div class="card mx-auto" style="max-width:600px">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="stat-ico bg-success-subtle text-success-emphasis"><i class="bi bi-robot"></i></div>
            <div><h4 class="mb-0">Simulador de BotPagos</h4><small class="text-suave">Envía la notificación de pago de un QR vigente</small></div>
        </div>
        <label class="form-label fw-semibold small">Token del bot</label>
        <input id="token" class="form-control mb-3" value="CLAVE_SECRETA_HOTEL_CATAGA">
        <label class="form-label fw-semibold small">Código QR</label>
        <select id="codigo" class="form-select mb-3">
            @forelse($pagos as $p)
                <option value="{{ $p->codigoQR }}" data-monto="{{ $p->monto }}">{{ $p->codigoQR }} (S/ {{ $p->monto }})</option>
            @empty
                <option value="">No hay QR vigentes</option>
            @endforelse
        </select>
        <div class="row g-3 mb-3">
            <div class="col-6"><label class="form-label fw-semibold small">Monto</label><input id="monto" class="form-control" value="{{ $pagos->first()->monto ?? '' }}"></div>
            <div class="col-6"><label class="form-label fw-semibold small">N° de operación</label><input id="op" class="form-control" value="98765432"></div>
        </div>
        <button class="btn btn-petroleo" id="enviar"><i class="bi bi-send me-1"></i>Enviar notificación de pago</button>
        <pre class="mt-3 mb-0 p-3 bg-light rounded small" id="resp">Respuesta del webhook…</pre>
    </div>
</div>
@endsection

@push('scripts')
<script>
const sel = document.getElementById('codigo');
sel.addEventListener('change', () => document.getElementById('monto').value = sel.selectedOptions[0].dataset.monto || '');
document.getElementById('enviar').addEventListener('click', async () => {
    const r = await fetch(@json(route('bot.webhook')), {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
        body: JSON.stringify({
            token_bot: document.getElementById('token').value,
            codigoQR: sel.value,
            monto: document.getElementById('monto').value,
            nroOperacion: document.getElementById('op').value
        })
    });
    document.getElementById('resp').textContent = 'HTTP ' + r.status + '\n' + await r.text();
});
</script>
@endpush
