@extends('layouts.app')
@section('titulo', 'Usuarios y roles')
@section('contenido')
<div class="mb-4">
    <h2 class="mb-1">Usuarios y roles</h2>
    <div class="text-suave small">Cambia el rol de una persona entre cliente y recepcionista. Su historial de reservas y pagos se conserva.</div>
</div>

<div class="row g-3 mb-4">
    <div class="col-4"><div class="card"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-ico bg-secondary-subtle text-secondary-emphasis"><i class="bi bi-person"></i></div>
        <div><div class="stat-num">{{ $clientes->count() }}</div><div class="small text-suave">Clientes</div></div></div></div></div>
    <div class="col-4"><div class="card"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-ico bg-info-subtle text-info-emphasis"><i class="bi bi-person-badge"></i></div>
        <div><div class="stat-num">{{ $recepcionistas->count() }}</div><div class="small text-suave">Recepcionistas</div></div></div></div></div>
    <div class="col-4"><div class="card"><div class="card-body d-flex align-items-center gap-3">
        <div class="stat-ico" style="background:#f5ecd3;color:#7a5d12"><i class="bi bi-shield-lock"></i></div>
        <div><div class="stat-num">{{ $admins->count() }}</div><div class="small text-suave">Administradores</div></div></div></div></div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center py-3" style="border-radius:16px 16px 0 0">
        <div class="d-flex flex-wrap gap-2" id="filtros">
            <button type="button" class="filter-chip active" data-f="todos">Todos</button>
            <button type="button" class="filter-chip" data-f="Cliente">Clientes</button>
            <button type="button" class="filter-chip" data-f="Recepcionista">Recepcionistas</button>
            <button type="button" class="filter-chip" data-f="Administrador">Administradores</button>
        </div>
        <div class="input-group input-group-sm" style="max-width:280px">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input id="buscar" class="form-control" placeholder="Buscar nombre, DNI o correo…">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Nombre</th><th>DNI</th><th>Correo</th><th>Rol</th><th>Acción</th></tr></thead>
            <tbody id="tabla">
                @foreach($admins as $a)
                    <tr data-rol="Administrador" data-texto="{{ mb_strtolower($a->nombre . ' ' . $a->dni . ' ' . $a->correo) }}">
                        <td class="fw-semibold">{{ $a->nombre }}</td><td>{{ $a->dni }}</td><td>{{ $a->correo }}</td>
                        <td><span class="badge rounded-pill text-bg-dark"><i class="bi bi-shield-lock me-1"></i>Administrador</span></td>
                        <td class="text-suave small">—</td>
                    </tr>
                @endforeach
                @foreach($recepcionistas as $rc)
                    <tr data-rol="Recepcionista" data-texto="{{ mb_strtolower($rc->nombre . ' ' . $rc->dni . ' ' . $rc->correo) }}">
                        <td class="fw-semibold">{{ $rc->nombre }}</td><td>{{ $rc->dni }}</td><td>{{ $rc->correo }}</td>
                        <td><span class="badge rounded-pill text-bg-info"><i class="bi bi-person-badge me-1"></i>Recepcionista</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.degradar', $rc) }}" onsubmit="return confirm('¿Cambiar el rol de este usuario a cliente?')">@csrf
                                <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-down-circle me-1"></i>Pasar a cliente</button></form>
                        </td>
                    </tr>
                @endforeach
                @foreach($clientes as $c)
                    <tr data-rol="Cliente" data-texto="{{ mb_strtolower($c->nombre . ' ' . $c->dni . ' ' . $c->correo) }}">
                        <td class="fw-semibold">{{ $c->nombre }}</td><td>{{ $c->dni }}</td><td>{{ $c->correo }}</td>
                        <td><span class="badge rounded-pill text-bg-secondary"><i class="bi bi-person me-1"></i>Cliente</span></td>
                        <td>
                            @if($c->activas_count > 0)
                                <button class="btn btn-sm btn-outline-secondary" disabled title="Tiene {{ $c->activas_count }} reserva(s) activa(s)"><i class="bi bi-arrow-up-circle me-1"></i>Hacer recepcionista</button>
                                <div class="small text-suave mt-1">Tiene {{ $c->activas_count }} reserva(s) activa(s)</div>
                            @else
                                <form method="POST" action="{{ route('admin.promover', $c) }}" onsubmit="return confirm('¿Cambiar el rol de este usuario a recepcionista?')">@csrf
                                    <button class="btn btn-sm btn-petroleo"><i class="bi bi-arrow-up-circle me-1"></i>Hacer recepcionista</button></form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div id="vacio" class="text-center text-suave p-4 d-none"><i class="bi bi-inbox fs-3 d-block"></i>Sin resultados</div>
</div>
@endsection

@push('scripts')
<script>
let filtro = 'todos';
const filtros = document.getElementById('filtros'), buscar = document.getElementById('buscar');
function aplicar() {
    const q = buscar.value.toLowerCase().trim();
    let n = 0;
    document.querySelectorAll('#tabla tr').forEach(tr => {
        const ok = (filtro === 'todos' || tr.dataset.rol === filtro) && (!q || tr.dataset.texto.includes(q));
        tr.classList.toggle('d-none', !ok);
        if (ok) n++;
    });
    document.getElementById('vacio').classList.toggle('d-none', n > 0);
}
filtros.addEventListener('click', e => {
    const b = e.target.closest('button'); if (!b) return;
    filtro = b.dataset.f;
    filtros.querySelectorAll('button').forEach(x => x.classList.toggle('active', x === b));
    aplicar();
});
buscar.addEventListener('input', aplicar);
</script>
@endpush
