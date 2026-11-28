@props(['valor'])
@php
$mapa = [
    'Temporal'               => ['warning', 'bi-hourglass-split', 'Pago pendiente'],
    'Pendiente de validacion'=> ['info', 'bi-search', 'En validación'],
    'Confirmada'             => ['success', 'bi-check-circle-fill', 'Confirmada'],
    'Pagado'                 => ['success', 'bi-check-circle-fill', 'Pagado'],
    'Rechazada'              => ['danger', 'bi-x-circle-fill', 'Rechazada'],
    'Rechazado'              => ['danger', 'bi-x-circle-fill', 'Rechazado'],
    'Liberada'               => ['secondary', 'bi-clock-history', 'Expirada'],
    'Vencido'                => ['secondary', 'bi-clock-history', 'Vencido'],
    'Generado'               => ['warning', 'bi-qr-code', 'QR generado'],
    'Cancelada'              => ['dark', 'bi-slash-circle', 'Cancelada'],
    'Cancelado'              => ['dark', 'bi-slash-circle', 'Cancelado'],
    'Reembolso pendiente'    => ['info', 'bi-arrow-counterclockwise', 'Reembolso pendiente'],
    'Reembolsado'            => ['primary', 'bi-cash-coin', 'Reembolsado'],
    'Finalizada'             => ['secondary', 'bi-check2-all', 'Estadía finalizada'],
    'Por cobrar'             => ['warning', 'bi-exclamation-triangle', 'Por cobrar'],
    'Cobrado'                => ['success', 'bi-check-circle-fill', 'Cobrado'],
    'Anulado'                => ['secondary', 'bi-slash-circle', 'Anulado'],
    'Disponible'             => ['success', 'bi-check-circle', 'Disponible'],
    'Bloqueada'              => ['warning', 'bi-hourglass-split', 'En proceso de pago'],
    'Reservada'              => ['danger', 'bi-lock-fill', 'Reservada'],
];
[$color, $icono, $texto] = $mapa[$valor] ?? ['secondary', 'bi-circle', $valor];
@endphp
<span class="badge rounded-pill text-bg-{{ $color }}"><i class="bi {{ $icono }} me-1"></i>{{ $texto }}</span>
