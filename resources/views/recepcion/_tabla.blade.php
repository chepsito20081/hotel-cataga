@forelse($pagos as $p)
    @php $r = $p->reserva; @endphp
    <tr class="{{ $p->notificadoBot && $p->estado === 'Pendiente de validacion' ? 'fila-bot' : '' }}"
        data-estado="{{ $p->estado }}"
        data-hab="{{ $r->habitacion->nombre }}"
        data-texto="{{ mb_strtolower($r->codigo . ' ' . $r->cliente->nombre . ' ' . $r->cliente->dni . ' ' . $r->habitacion->nombre . ' ' . $r->habitacion->numero) }}">
        <td><div class="fw-semibold">{{ $r->codigo }}</div><small class="text-suave">{{ $p->fechaGeneracion->format('d/m H:i') }}</small></td>
        <td><div>{{ $r->cliente->nombre }}</div><small class="text-suave">DNI {{ $r->cliente->dni }}</small></td>
        <td><div class="d-flex align-items-center gap-2"><img src="{{ $r->habitacion->foto }}" class="thumb" alt="" loading="lazy"><div>{{ $r->habitacion->nombre }}<br><small class="text-suave">#{{ $r->habitacion->numero }}</small></div></div></td>
        <td class="small">{{ $r->fechaCheckIn->format('d/m/Y') }}<br>→ {{ $r->fechaCheckOut->format('d/m/Y') }}</td>
        <td class="fw-semibold">S/ {{ number_format($r->montoTotal, 2) }}</td>
        <td>
            @if($p->comprobante)
                <a target="_blank" class="btn btn-sm btn-outline-petroleo" href="{{ route('recepcion.comprobante', $p) }}"><i class="bi bi-paperclip me-1"></i>Ver</a>
            @else <span class="text-suave">—</span> @endif
            @if($p->nroOperacion)<div class="small text-suave mt-1">Op: {{ $p->nroOperacion }}</div>@endif
        </td>
        <td>
            @if($p->notificadoBot)
                <span class="badge rounded-pill text-bg-success"><i class="bi bi-robot me-1"></i>Notificado por BotPagos</span>
            @else
                <span class="badge rounded-pill text-bg-light border text-secondary">Sin notificación del Bot</span>
            @endif
        </td>
        <td><x-estado :valor="$p->estado" />@if($r->estado === 'Finalizada')<div class="small text-suave mt-1"><i class="bi bi-check2-all me-1"></i>Estadía finalizada</div>@endif</td>
        <td>
            <div class="d-flex flex-wrap gap-1">
                @if($p->estado === 'Pendiente de validacion')
                    <form method="POST" action="{{ route('recepcion.validar', $p) }}" onsubmit="return confirm('¿Validar este pago?')">@csrf
                        <button class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Validar</button></form>
                    <form method="POST" action="{{ route('recepcion.rechazar', $p) }}" onsubmit="return confirm('¿Rechazar este pago?')">@csrf
                        <button class="btn btn-sm btn-outline-danger" title="Rechazar pago"><i class="bi bi-x-lg"></i></button></form>
                @endif
                @if($p->estado === 'Reembolso pendiente')
                    <button type="button" class="btn btn-sm btn-info btn-reembolsar"
                        data-url="{{ route('recepcion.reembolsar', $p) }}" data-codigo="{{ $r->codigo }}" data-cliente="{{ $r->cliente->nombre }}" data-monto="{{ number_format($p->monto, 2) }}">
                        <i class="bi bi-cash-coin"></i> Marcar reembolsado</button>
                @endif
                @if($p->estado === 'Reembolsado')
                    <a target="_blank" class="btn btn-sm btn-outline-petroleo" href="{{ route('recepcion.reembolso.comprobante', $p) }}"><i class="bi bi-receipt me-1"></i>Comprobante</a>
                @endif
                @if($r->es_activa)
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-cambiar" title="Cambiar fecha"
                        data-url="{{ route('recepcion.reprogramar', $r) }}" data-codigo="{{ $r->codigo }}" data-cliente="{{ $r->cliente->nombre }}"
                        data-noches="{{ $r->noches }}" data-in="{{ $r->fechaCheckIn->format('d/m/Y') }}" data-out="{{ $r->fechaCheckOut->format('d/m/Y') }}">
                        <i class="bi bi-calendar2-week"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-cancelar" title="Cancelar reserva"
                        data-url="{{ route('recepcion.cancelar', $r) }}" data-codigo="{{ $r->codigo }}" data-cliente="{{ $r->cliente->nombre }}"
                        data-pagado="{{ $p->estado === 'Pagado' || ($p->estado === 'Pendiente de validacion' && $p->notificadoBot) ? 1 : 0 }}">
                        <i class="bi bi-slash-circle"></i></button>
                @endif
                @if(in_array($r->estado, ['Confirmada', 'Finalizada']))
                    <button type="button" class="btn btn-sm btn-outline-warning btn-cargo" title="Cobrar un inconveniente en la habitación"
                        data-url="{{ route('recepcion.cargo.crear', $r) }}" data-codigo="{{ $r->codigo }}" data-cliente="{{ $r->cliente->nombre }}">
                        <i class="bi bi-exclamation-triangle"></i></button>
                @endif
            </div>
        </td>
    </tr>
@empty
    <tr><td colspan="9" class="text-center text-suave py-5"><i class="bi bi-inbox fs-3 d-block"></i>Aún no hay pagos registrados</td></tr>
@endforelse
