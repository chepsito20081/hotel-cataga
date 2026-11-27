@php
    $pend = $pagos->where('estado', 'Pendiente de validacion');
    $conBot = $pend->where('notificadoBot', true)->count();
    $pagados = $pagos->where('estado', 'Pagado');
    $cerrados = $pagos->whereIn('estado', ['Rechazado', 'Vencido', 'Cancelado', 'Reembolsado'])->count();
    $reembolsos = $pagos->where('estado', 'Reembolso pendiente');
@endphp
<div class="col-6 col-lg"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
    <div class="stat-ico bg-warning-subtle text-warning-emphasis"><i class="bi bi-hourglass-split"></i></div>
    <div><div class="stat-num">{{ $pend->count() }}</div><div class="small text-suave">Por validar</div>
        @if($conBot > 0)<div class="small text-success"><i class="bi bi-robot me-1"></i>{{ $conBot }} con aviso del bot</div>@endif</div>
</div></div></div>
<div class="col-6 col-lg"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
    <div class="stat-ico bg-success-subtle text-success-emphasis"><i class="bi bi-check-circle"></i></div>
    <div><div class="stat-num">{{ $pagados->count() }}</div><div class="small text-suave">Pagos confirmados</div></div>
</div></div></div>
<div class="col-6 col-lg"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
    <div class="stat-ico bg-info-subtle text-info-emphasis"><i class="bi bi-arrow-counterclockwise"></i></div>
    <div><div class="stat-num">{{ $reembolsos->count() }}</div><div class="small text-suave">Reembolsos pendientes</div>
        @if($reembolsos->count() > 0)<div class="small text-info-emphasis">S/ {{ number_format($reembolsos->sum('monto'), 2) }} por devolver</div>@endif</div>
</div></div></div>
<div class="col-6 col-lg"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
    <div class="stat-ico bg-danger-subtle text-danger-emphasis"><i class="bi bi-x-circle"></i></div>
    <div><div class="stat-num">{{ $cerrados }}</div><div class="small text-suave">Cancelados, rechazados o vencidos</div></div>
</div></div></div>
<div class="col-6 col-lg"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
    <div class="stat-ico" style="background:#f5ecd3;color:#7a5d12"><i class="bi bi-cash-stack"></i></div>
    <div><div class="stat-num">S/ {{ number_format($pagados->sum('monto'), 2) }}</div><div class="small text-suave">Total confirmado</div></div>
</div></div></div>
