@php
$clases = ['Pendiente de validacion' => 'warning', 'Pagado' => 'success', 'Rechazado' => 'danger', 'Vencido' => 'secondary', 'Generado' => 'secondary'];
@endphp
@forelse($pagos as $p)
<tr>
    <td>{{ $p->reserva->codigo }}</td>
    <td>{{ $p->reserva->cliente->nombre }}<br><small class="text-muted">DNI {{ $p->reserva->cliente->dni }}</small></td>
    <td>{{ $p->reserva->habitacion->tipoHabitacion }} #{{ $p->reserva->habitacion->numero }}</td>
    <td>{{ $p->reserva->fechaCheckIn->format('Y-m-d') }}<br>→ {{ $p->reserva->fechaCheckOut->format('Y-m-d') }}</td>
    <td>S/ {{ number_format($p->reserva->montoTotal, 2) }}</td>
    <td>
        @if($p->comprobante)
            <a target="_blank" href="{{ route('recepcion.comprobante', $p) }}">Ver archivo</a><br>
            <small class="text-muted">Op: {{ $p->nroOperacion ?: '-' }}</small>
        @else — @endif
    </td>
    <td>
        @if($p->notificadoBot)
            <span class="badge text-bg-success">Notificado por BotPagos</span>
        @else
            <span class="badge text-bg-secondary">Sin notificación del Bot</span>
        @endif
    </td>
    <td><span class="badge text-bg-{{ $clases[$p->estado] ?? 'secondary' }}">{{ $p->estado }}</span></td>
    <td>
        @if($p->estado === 'Pendiente de validacion')
        <div class="d-flex gap-1">
            <form method="POST" action="{{ route('recepcion.validar', $p) }}" onsubmit="return confirm('¿Validar este pago?')">@csrf
                <button class="btn btn-sm btn-success">Validar</button></form>
            <form method="POST" action="{{ route('recepcion.rechazar', $p) }}" onsubmit="return confirm('¿Rechazar este pago?')">@csrf
                <button class="btn btn-sm btn-danger">Rechazar</button></form>
        </div>
        @endif
    </td>
</tr>
@empty
<tr><td colspan="9">No hay pagos registrados.</td></tr>
@endforelse
