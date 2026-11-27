@extends('layouts.app')
@section('titulo', 'Cargos adicionales')
@section('contenido')
@php
    $porCobrar = $cargos->where('estado', 'Por cobrar');
    $cobrados = $cargos->where('estado', 'Cobrado');
@endphp
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="mb-1">Cargos por inconvenientes</h2>
        <div class="text-suave small">Cobra lo que se rompió o se perdió en una habitación (por ejemplo, un control remoto).</div>
    </div>
    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalCargo"><i class="bi bi-plus-lg me-1"></i>Nuevo cargo</button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-ico bg-warning-subtle text-warning-emphasis"><i class="bi bi-exclamation-triangle"></i></div>
        <div><div class="stat-num">{{ $porCobrar->count() }}</div><div class="small text-suave">Por cobrar · S/ {{ number_format($porCobrar->sum('monto'), 2) }}</div></div></div></div></div>
    <div class="col-md-4"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-ico bg-success-subtle text-success-emphasis"><i class="bi bi-check-circle"></i></div>
        <div><div class="stat-num">{{ $cobrados->count() }}</div><div class="small text-suave">Cobrados</div></div></div></div></div>
    <div class="col-md-4"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-ico" style="background:#f5ecd3;color:#7a5d12"><i class="bi bi-cash-stack"></i></div>
        <div><div class="stat-num">S/ {{ number_format($cobrados->sum('monto'), 2) }}</div><div class="small text-suave">Total cobrado</div></div></div></div></div>
</div>

<div class="card">
    <div class="card-header bg-white py-3" style="border-radius:16px 16px 0 0">
        <div class="d-flex flex-wrap gap-2 mb-3" id="filtros">
            <button type="button" class="filter-chip active" data-f="todos">Todos</button>
            <button type="button" class="filter-chip" data-f="Por cobrar">Por cobrar</button>
            <button type="button" class="filter-chip" data-f="Cobrado">Cobrados</button>
            <button type="button" class="filter-chip" data-f="Anulado">Anulados</button>
        </div>
        <div class="row g-2">
            <div class="col-md-5"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-search"></i></span>
                <input id="buscar" class="form-control" placeholder="Buscar huésped, concepto o reserva…"></div></div>
            <div class="col-md-4">
                <select id="fHab" class="form-select form-select-sm">
                    <option value="">Todas las habitaciones</option>
                    @foreach($habitaciones as $h)<option value="{{ $h->nombre }}">{{ $h->nombre }} (#{{ $h->numero }})</option>@endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Cargo</th><th>Reserva</th><th>Huésped</th><th>Habitación</th><th>Concepto</th><th>Monto</th><th>Estado</th><th>Acción</th></tr></thead>
            <tbody id="tabla">
                @forelse($cargos as $c)
                    @php $r = $c->reserva; @endphp
                    <tr data-estado="{{ $c->estado }}" data-hab="{{ $r->habitacion->nombre }}"
                        data-texto="{{ mb_strtolower($c->codigo . ' ' . $r->codigo . ' ' . $r->cliente->nombre . ' ' . $r->cliente->dni . ' ' . $c->concepto . ' ' . $r->habitacion->nombre) }}">
                        <td><div class="fw-semibold">{{ $c->codigo }}</div><small class="text-suave">{{ $c->fechaRegistro->format('d/m H:i') }}</small></td>
                        <td>{{ $r->codigo }}</td>
                        <td>{{ $r->cliente->nombre }}<br><small class="text-suave">DNI {{ $r->cliente->dni }}</small></td>
                        <td>{{ $r->habitacion->nombre }}<br><small class="text-suave">#{{ $r->habitacion->numero }}</small></td>
                        <td>{{ $c->concepto }}</td>
                        <td class="fw-semibold">S/ {{ number_format($c->monto, 2) }}</td>
                        <td><x-estado :valor="$c->estado" /></td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @if($c->estado === 'Por cobrar')
                                    <button type="button" class="btn btn-sm btn-success btn-cobrar"
                                        data-url="{{ route('recepcion.cargo.cobrar', $c) }}" data-codigo="{{ $c->codigo }}" data-concepto="{{ $c->concepto }}" data-monto="{{ number_format($c->monto, 2) }}">
                                        <i class="bi bi-cash-coin"></i> Cobrar</button>
                                    <form method="POST" action="{{ route('recepcion.cargo.anular', $c) }}" onsubmit="return confirm('¿Anular este cargo?')">@csrf
                                        <button class="btn btn-sm btn-outline-danger" title="Anular cargo"><i class="bi bi-x-lg"></i></button></form>
                                @elseif($c->estado === 'Cobrado')
                                    <a target="_blank" class="btn btn-sm btn-outline-petroleo" href="{{ route('recepcion.cargo.comprobante', $c) }}"><i class="bi bi-receipt me-1"></i>Comprobante</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-suave py-5"><i class="bi bi-inbox fs-3 d-block"></i>Aún no hay cargos registrados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div id="vacio" class="text-center text-suave p-4 d-none"><i class="bi bi-inbox fs-3 d-block"></i>Sin resultados con ese filtro</div>
</div>

<div class="modal fade" id="modalCobrar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formCobrar" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title"><i class="bi bi-cash-coin me-2"></i>Cobrar cargo</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="mb-3"><strong id="cobCodigo"></strong> · <span id="cobConcepto"></span><br>Monto: <strong>S/ <span id="cobMonto"></span></strong></p>
                <label class="form-label fw-semibold small">Medio de pago</label>
                <select name="medioPago" class="form-select mb-3" required>
                    <option value="Efectivo">Efectivo</option><option value="Yape">Yape</option>
                    <option value="Transferencia BCP">Transferencia BCP</option><option value="Otro">Otro</option>
                </select>
                <label class="form-label fw-semibold small">N° de operación (opcional)</label>
                <input name="refPago" class="form-control" maxlength="50">
                <div class="text-suave small mt-2">Al guardar se genera el comprobante de cargo.</div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Volver</button><button class="btn btn-success">Confirmar cobro</button></div>
        </form>
    </div>
</div>

@include('recepcion._modal_cargo', ['reservas' => $reservas])
@endsection

@push('scripts')
<script>
let filtro = 'todos';
const filtros = document.getElementById('filtros'), buscar = document.getElementById('buscar'), fHab = document.getElementById('fHab');
function aplicar() {
    const q = buscar.value.toLowerCase().trim();
    const filas = document.querySelectorAll('#tabla tr[data-estado]');
    let n = 0;
    filas.forEach(tr => {
        const ok = (filtro === 'todos' || tr.dataset.estado === filtro) && (!q || tr.dataset.texto.includes(q)) && (!fHab.value || tr.dataset.hab === fHab.value);
        tr.classList.toggle('d-none', !ok);
        if (ok) n++;
    });
    document.getElementById('vacio').classList.toggle('d-none', n > 0 || filas.length === 0);
}
filtros.addEventListener('click', e => {
    const b = e.target.closest('button'); if (!b) return;
    filtro = b.dataset.f;
    filtros.querySelectorAll('button').forEach(x => x.classList.toggle('active', x === b));
    aplicar();
});
buscar.addEventListener('input', aplicar);
fHab.addEventListener('change', aplicar);

document.querySelectorAll('.btn-cobrar').forEach(b => b.addEventListener('click', () => {
    document.getElementById('formCobrar').action = b.dataset.url;
    document.getElementById('cobCodigo').textContent = b.dataset.codigo;
    document.getElementById('cobConcepto').textContent = b.dataset.concepto;
    document.getElementById('cobMonto').textContent = b.dataset.monto;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalCobrar')).show();
}));

// Nuevo cargo: la URL depende de la reserva elegida
const baseCrear = @json(route('recepcion.cargo.crear', ['reserva' => '__ID__']));
document.getElementById('cargoReserva').addEventListener('change', e => {
    document.getElementById('formCargo').action = baseCrear.replace('__ID__', e.target.value);
});
</script>
@endpush
