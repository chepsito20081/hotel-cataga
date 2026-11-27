@extends('layouts.app')
@section('titulo', 'Panel de recepción')
@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="mb-1">Conciliación de pagos</h2>
        <div class="text-suave small"><span class="live-dot"></span>En vivo · se actualiza cada 5 segundos</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('recepcion.cargos') }}" class="btn btn-outline-petroleo"><i class="bi bi-exclamation-triangle me-1"></i>Cargos</a>
        <a href="{{ route('recepcion.habitaciones') }}" class="btn btn-outline-petroleo"><i class="bi bi-door-open me-1"></i>Habitaciones</a>
    </div>
</div>

<div class="row g-3 mb-4" id="stats">@include('recepcion._stats')</div>

<div class="card">
    <div class="card-header bg-white py-3" style="border-radius:16px 16px 0 0">
        <div class="d-flex flex-wrap gap-2 mb-3" id="filtros">
            <button type="button" class="filter-chip active" data-f="todos">Todos</button>
            <button type="button" class="filter-chip" data-f="Pendiente de validacion">Por validar</button>
            <button type="button" class="filter-chip" data-f="Pagado">Pagados</button>
            <button type="button" class="filter-chip" data-f="Reembolso pendiente">Reembolsos</button>
            <button type="button" class="filter-chip" data-f="Cancelado,Reembolsado">Cancelados</button>
            <button type="button" class="filter-chip" data-f="Rechazado">Rechazados</button>
            <button type="button" class="filter-chip" data-f="Vencido">Vencidos</button>
        </div>
        <div class="row g-2">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input id="buscar" class="form-control" placeholder="Buscar huésped, DNI o reserva…">
                </div>
            </div>
            <div class="col-md-4">
                <select id="fHab" class="form-select form-select-sm">
                    <option value="">Todas las habitaciones</option>
                    @foreach($habitaciones as $h)
                        <option value="{{ $h->nombre }}">{{ $h->nombre }} (#{{ $h->numero }})</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Reserva</th><th>Huésped</th><th>Habitación</th><th>Fechas</th><th>Monto</th><th>Comprobante</th><th>Bot</th><th>Estado</th><th>Acción</th></tr></thead>
            <tbody id="tabla">@include('recepcion._tabla')</tbody>
        </table>
    </div>
    <div id="vacio" class="text-center text-suave p-4 d-none"><i class="bi bi-inbox fs-3 d-block"></i>Sin resultados con ese filtro</div>
</div>

{{-- Modales fuera de la tabla para que no se cierren al actualizarse --}}
<div class="modal fade" id="modalCambiar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formCambiar" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title"><i class="bi bi-calendar2-week me-2"></i>Cambiar fecha de la reserva</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="mb-1"><strong id="camCodigo"></strong> · <span id="camCliente"></span></p>
                <p class="text-suave small mb-3">Actual: <strong id="camActual"></strong>. Se mantienen la misma habitación y las <strong id="camNoches"></strong> noche(s); el monto no cambia.</p>
                <label class="form-label fw-semibold small">Nueva fecha de check-in</label>
                <input type="date" name="fechaCheckIn" id="nuevoIn" class="form-control" min="{{ now()->toDateString() }}" required>
                <div class="mt-2 small">Nuevo check-out: <strong id="nuevoOut">—</strong></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Volver</button><button class="btn btn-petroleo">Guardar cambio</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalCancelar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formCancelar" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title"><i class="bi bi-slash-circle text-danger me-2"></i>Cancelar reserva</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p>¿Cancelar la reserva <strong id="cancCodigo"></strong> de <strong id="cancCliente"></strong>? La habitación quedará libre.</p>
                <div id="cancAviso" class="alert alert-info small mb-0 d-none">Hay un pago registrado: pasará a <strong>Reembolso pendiente</strong> para que devuelvas el dinero al cliente.</div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">No, volver</button><button class="btn btn-danger">Sí, cancelar reserva</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalReembolso" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formReembolso" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title"><i class="bi bi-cash-coin me-2"></i>Registrar reembolso</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="mb-3">Devolución de <strong>S/ <span id="reeMonto"></span></strong> a <strong id="reeCliente"></strong> (<span id="reeCodigo"></span>).</p>
                <label class="form-label fw-semibold small">¿Cómo le devolviste el dinero?</label>
                <select name="medioReembolso" class="form-select mb-3" required>
                    <option value="Yape">Yape</option><option value="Transferencia BCP">Transferencia BCP</option>
                    <option value="Efectivo">Efectivo</option><option value="Otro">Otro</option>
                </select>
                <label class="form-label fw-semibold small">N° de operación (opcional)</label>
                <input name="refReembolso" class="form-control" maxlength="50">
                <div class="text-suave small mt-2">Al guardar se genera el comprobante de reembolso.</div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Volver</button><button class="btn btn-info">Registrar reembolso</button></div>
        </form>
    </div>
</div>

@include('recepcion._modal_cargo')
@endsection

@push('scripts')
<script>
let filtro = 'todos', nochesCambio = 1;
const filtros = document.getElementById('filtros'), buscar = document.getElementById('buscar'), fHab = document.getElementById('fHab');
const p2 = x => String(x).padStart(2, '0');
const abrir = id => bootstrap.Modal.getOrCreateInstance(document.getElementById(id)).show();

function aplicar() {
    const q = buscar.value.toLowerCase().trim();
    const lista = filtro.split(',');
    const filas = document.querySelectorAll('#tabla tr[data-estado]');
    let visibles = 0;
    filas.forEach(tr => {
        const ok = (filtro === 'todos' || lista.includes(tr.dataset.estado))
            && (!q || tr.dataset.texto.includes(q))
            && (!fHab.value || tr.dataset.hab === fHab.value);
        tr.classList.toggle('d-none', !ok);
        if (ok) visibles++;
    });
    document.getElementById('vacio').classList.toggle('d-none', visibles > 0 || filas.length === 0);
}
filtros.addEventListener('click', e => {
    const b = e.target.closest('button'); if (!b) return;
    filtro = b.dataset.f;
    filtros.querySelectorAll('button').forEach(x => x.classList.toggle('active', x === b));
    aplicar();
});
buscar.addEventListener('input', aplicar);
fHab.addEventListener('change', aplicar);

// Botones de las filas (la tabla se vuelve a dibujar, por eso se usa delegación de eventos)
document.addEventListener('click', e => {
    const cam = e.target.closest('.btn-cambiar');
    if (cam) {
        document.getElementById('formCambiar').action = cam.dataset.url;
        document.getElementById('camCodigo').textContent = cam.dataset.codigo;
        document.getElementById('camCliente').textContent = cam.dataset.cliente;
        document.getElementById('camActual').textContent = cam.dataset.in + ' → ' + cam.dataset.out;
        document.getElementById('camNoches').textContent = cam.dataset.noches;
        nochesCambio = parseInt(cam.dataset.noches, 10);
        document.getElementById('nuevoIn').value = '';
        document.getElementById('nuevoOut').textContent = '—';
        return abrir('modalCambiar');
    }
    const can = e.target.closest('.btn-cancelar');
    if (can) {
        document.getElementById('formCancelar').action = can.dataset.url;
        document.getElementById('cancCodigo').textContent = can.dataset.codigo;
        document.getElementById('cancCliente').textContent = can.dataset.cliente;
        document.getElementById('cancAviso').classList.toggle('d-none', can.dataset.pagado !== '1');
        return abrir('modalCancelar');
    }
    const ree = e.target.closest('.btn-reembolsar');
    if (ree) {
        document.getElementById('formReembolso').action = ree.dataset.url;
        document.getElementById('reeMonto').textContent = ree.dataset.monto;
        document.getElementById('reeCliente').textContent = ree.dataset.cliente;
        document.getElementById('reeCodigo').textContent = ree.dataset.codigo;
        return abrir('modalReembolso');
    }
    const car = e.target.closest('.btn-cargo');
    if (car) {
        document.getElementById('formCargo').action = car.dataset.url;
        document.getElementById('cargoCodigo').textContent = car.dataset.codigo;
        document.getElementById('cargoCliente').textContent = car.dataset.cliente;
        return abrir('modalCargo');
    }
});

document.getElementById('nuevoIn').addEventListener('change', e => {
    const out = document.getElementById('nuevoOut');
    if (!e.target.value) { out.textContent = '—'; return; }
    const d = new Date(e.target.value + 'T00:00:00');
    d.setDate(d.getDate() + nochesCambio);
    out.textContent = p2(d.getDate()) + '/' + p2(d.getMonth() + 1) + '/' + d.getFullYear();
});

setInterval(async () => {
    try {
        const r = await fetch(@json(route('recepcion.tabla')), {headers: {'Accept': 'application/json'}});
        if (!r.ok) return;
        const d = await r.json();
        document.getElementById('stats').innerHTML = d.stats;
        document.getElementById('tabla').innerHTML = d.filas;
        aplicar();
    } catch (e) {}
}, 5000);
</script>
@endpush
