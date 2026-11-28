@extends('layouts.app')
@section('titulo', 'Mis reservas')
@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h2 class="mb-0">Mis reservas</h2>
    <a href="{{ route('cliente.buscar') }}" class="btn btn-gold"><i class="bi bi-plus-lg me-1"></i>Nueva reserva</a>
</div>

@forelse($reservas as $r)
    @php
        $ultimo = $r->pagos->sortByDesc('idPago')->first();
        $puede = $r->puedeModificarCliente();
        $cargos = $r->cargos->where('estado', '!=', 'Anulado');
    @endphp
    <div class="card mb-3">
        <div class="row g-0">
            <div class="col-md-3"><img src="{{ $r->habitacion->foto }}" class="res-img" alt="{{ $r->habitacion->nombre }}" loading="lazy"></div>
            <div class="col-md-9">
                <div class="card-body d-flex flex-wrap justify-content-between gap-3 h-100">
                    <div>
                        <div class="text-suave small">{{ $r->codigo }}</div>
                        <h4 class="mb-1">{{ $r->habitacion->nombre }} <small class="text-suave fs-6 fw-normal">#{{ $r->habitacion->numero }}</small></h4>
                        <div class="text-suave"><i class="bi bi-calendar-event me-1"></i>{{ $r->fechaCheckIn->format('d/m/Y') }} → {{ $r->fechaCheckOut->format('d/m/Y') }} · {{ $r->noches }} {{ $r->noches == 1 ? 'noche' : 'noches' }}</div>
                        @if($r->estado === 'Pendiente de validacion')
                            <div class="small mt-2 text-info-emphasis"><i class="bi bi-info-circle me-1"></i>Recepción está validando tu pago.</div>
                        @elseif($r->estado === 'Rechazada')
                            <div class="small mt-2 text-danger"><i class="bi bi-info-circle me-1"></i>Tu pago no pudo ser validado. Comunícate al 967 051 543.</div>
                        @elseif($r->estado === 'Cancelada' && $ultimo && $ultimo->estado === 'Reembolso pendiente')
                            <div class="small mt-2 text-info-emphasis"><i class="bi bi-arrow-counterclockwise me-1"></i>Reembolso pendiente: recepción coordinará la devolución.</div>
                        @elseif($r->estado === 'Cancelada' && $ultimo && $ultimo->estado === 'Reembolsado')
                            <div class="small mt-2 text-success"><i class="bi bi-cash-coin me-1"></i>Reembolso realizado. <a target="_blank" href="{{ route('cliente.reembolso.comprobante', $ultimo) }}">Ver comprobante</a></div>
                        @elseif($r->estado === 'Confirmada' && !$puede)
                            <div class="small mt-2 text-suave"><i class="bi bi-info-circle me-1"></i>Para cambios o cancelación llama al 967 051 543.</div>
                        @elseif($r->estado === 'Finalizada')
                            <div class="small mt-2 text-suave"><i class="bi bi-heart me-1"></i>Gracias por visitarnos. Esperamos verte pronto.</div>
                        @endif
                    </div>
                    <div class="text-md-end">
                        <x-estado :valor="$r->estado" />
                        <div class="fs-4 fw-bold mt-2">S/ {{ number_format($r->montoTotal, 2) }}</div>
                        <div class="mt-2 d-flex flex-wrap gap-1 justify-content-md-end">
                            @if($r->estado === 'Temporal')
                                <a class="btn btn-sm btn-petroleo" href="{{ route('cliente.pago', $r) }}"><i class="bi bi-qr-code me-1"></i>Pagar ahora</a>
                            @elseif(in_array($r->estado, ['Confirmada', 'Finalizada']))
                                <a class="btn btn-sm btn-gold" target="_blank" href="{{ route('cliente.comprobante', $r) }}"><i class="bi bi-file-earmark-text me-1"></i>Comprobante</a>
                            @endif
                            @if($puede)
                                <button type="button" class="btn btn-sm btn-outline-petroleo" data-bs-toggle="modal" data-bs-target="#cambiar{{ $r->idReserva }}"><i class="bi bi-calendar2-week me-1"></i>Cambiar fecha</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelar{{ $r->idReserva }}"><i class="bi bi-x-circle me-1"></i>Cancelar</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if($cargos->count())
            <div class="card-footer bg-white" style="border-radius:0 0 16px 16px">
                <div class="small fw-semibold mb-2"><i class="bi bi-exclamation-triangle text-warning me-1"></i>Cargos adicionales</div>
                @foreach($cargos as $cg)
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-1">
                        <div>{{ $cg->concepto }} <span class="text-suave small">· {{ $cg->codigo }}</span></div>
                        <div class="d-flex align-items-center gap-2">
                            <strong>S/ {{ number_format($cg->monto, 2) }}</strong>
                            <x-estado :valor="$cg->estado" />
                            @if($cg->estado === 'Cobrado')
                                <a target="_blank" class="btn btn-sm btn-outline-petroleo" href="{{ route('cliente.cargo.comprobante', $cg) }}" title="Ver comprobante"><i class="bi bi-receipt"></i></a>
                            @else
                                <small class="text-suave">Se paga en recepción</small>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @if($puede)
        <div class="modal fade" id="cambiar{{ $r->idReserva }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('cliente.reprogramar', $r) }}" class="modal-content">
                    @csrf
                    <div class="modal-header"><h5 class="modal-title"><i class="bi bi-calendar2-week me-2"></i>Cambiar fecha · {{ $r->codigo }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <p class="mb-1"><strong>{{ $r->habitacion->nombre }}</strong> · actual: {{ $r->fechaCheckIn->format('d/m/Y') }} → {{ $r->fechaCheckOut->format('d/m/Y') }}</p>
                        <p class="text-suave small">Se mantienen la misma habitación y las <strong>{{ $r->noches }} {{ $r->noches == 1 ? 'noche' : 'noches' }}</strong>. No pagas nada extra.</p>
                        <label class="form-label fw-semibold small">Nueva fecha de check-in</label>
                        <input type="date" name="fechaCheckIn" class="form-control nuevo-in" min="{{ now()->toDateString() }}" data-noches="{{ $r->noches }}" data-out="out{{ $r->idReserva }}" required>
                        <div class="mt-2 small">Nuevo check-out: <strong id="out{{ $r->idReserva }}">—</strong></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Volver</button><button class="btn btn-petroleo">Guardar cambio</button></div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="cancelar{{ $r->idReserva }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <form method="POST" action="{{ route('cliente.cancelar', $r) }}" class="modal-content">
                    @csrf
                    <div class="modal-header"><h5 class="modal-title"><i class="bi bi-x-circle text-danger me-2"></i>Cancelar reserva</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <p>¿Seguro que quieres cancelar la reserva <strong>{{ $r->codigo }}</strong> ({{ $r->habitacion->nombre }}, {{ $r->fechaCheckIn->format('d/m/Y') }} → {{ $r->fechaCheckOut->format('d/m/Y') }})?</p>
                        @if($r->estado === 'Temporal')
                            <div class="alert alert-info small mb-0">Aún no has pagado: se cancela sin costo y la habitación se libera.</div>
                        @elseif($r->estado === 'Pendiente de validacion')
                            <div class="alert alert-info small mb-0">Tu pago está en validación. Si ya pagaste, recepción coordinará tu reembolso.</div>
                        @else
                            <div class="alert alert-info small mb-0">Tu pago de S/ {{ number_format($r->montoTotal, 2) }} quedará como reembolso pendiente y recepción coordinará la devolución.</div>
                        @endif
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">No, volver</button><button class="btn btn-danger">Sí, cancelar reserva</button></div>
                </form>
            </div>
        </div>
    @endif
@empty
    <div class="card"><div class="card-body text-center py-5">
        <i class="bi bi-journal-x display-4 text-suave"></i>
        <h4 class="mt-3">Aún no tienes reservas</h4>
        <p class="text-suave">Elige tus fechas y reserva tu habitación.</p>
        <a href="{{ route('cliente.buscar') }}" class="btn btn-gold">Reservar ahora</a>
    </div></div>
@endforelse

@if($reservas->contains(fn ($x) => $x->estado === 'Confirmada'))
    <p class="text-suave small mt-3"><i class="bi bi-info-circle me-1"></i>Las reservas confirmadas se pueden cambiar o cancelar hasta {{ config('cataga.dias_cancelacion') }} {{ config('cataga.dias_cancelacion') == 1 ? 'día' : 'días' }} antes del check-in.</p>
@endif
@endsection

@push('scripts')
<script>
const p2 = x => String(x).padStart(2, '0');
document.querySelectorAll('.nuevo-in').forEach(inp => inp.addEventListener('change', () => {
    const salida = document.getElementById(inp.dataset.out);
    if (!inp.value) { salida.textContent = '—'; return; }
    const d = new Date(inp.value + 'T00:00:00');
    d.setDate(d.getDate() + parseInt(inp.dataset.noches, 10));
    salida.textContent = p2(d.getDate()) + '/' + p2(d.getMonth() + 1) + '/' + d.getFullYear();
}));
</script>
@endpush
