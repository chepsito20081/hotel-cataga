@extends('layouts.app')
@section('titulo', 'Simulador BotPagos')
@section('contenido')
<div class="card shadow-sm" style="max-width:560px">
    <div class="card-body">
        <h4>Simulador de BotPagos</h4>
        <label class="form-label">Token del bot</label>
        <input id="token" class="form-control mb-3" value="CLAVE_SECRETA_HOTEL_CATAGA">
        <label class="form-label">Código QR</label>
        <select id="codigo" class="form-select mb-3">
            @foreach($pagos as $p)
                <option value="{{ $p->codigoQR }}" data-monto="{{ $p->monto }}">{{ $p->codigoQR }} (S/ {{ $p->monto }})</option>
            @endforeach
        </select>
        <label class="form-label">Monto</label>
        <input id="monto" class="form-control mb-3" value="{{ $pagos->first()->monto ?? '' }}">
        <label class="form-label">N° operación</label>
        <input id="op" class="form-control mb-3" value="98765432">
        <button class="btn btn-dark" id="enviar">Enviar notificación de pago</button>
        <pre class="mt-3 mb-0" id="resp"></pre>
    </div>
</div>
@endsection

@push('scripts')
<script>
const sel = document.getElementById('codigo');
sel.addEventListener('change', () => document.getElementById('monto').value = sel.selectedOptions[0].dataset.monto);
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
