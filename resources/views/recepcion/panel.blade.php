@extends('layouts.app')
@section('titulo', 'Panel de recepción')
@section('contenido')
<h4>Conciliación de pagos</h4>
<p class="text-muted"><small>Se actualiza cada 5 segundos.</small></p>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table align-middle mb-0">
    <thead><tr><th>Reserva</th><th>Huésped</th><th>Habitación</th><th>Fechas</th><th>Monto</th><th>Comprobante</th><th>Bot</th><th>Estado</th><th>Acción</th></tr></thead>
    <tbody id="tabla">@include('recepcion._tabla')</tbody>
</table></div></div>
@endsection

@push('scripts')
<script>
setInterval(async () => {
    const r = await fetch(@json(route('recepcion.tabla')), {headers: {'X-Requested-With': 'XMLHttpRequest'}});
    if (r.ok) document.getElementById('tabla').innerHTML = await r.text();
}, 5000);
</script>
@endpush
