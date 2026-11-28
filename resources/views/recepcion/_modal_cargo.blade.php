<div class="modal fade" id="modalCargo" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formCargo" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Cobrar un inconveniente</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                @isset($reservas)
                    <label class="form-label fw-semibold small">Reserva (confirmadas o finalizadas)</label>
                    <select id="cargoReserva" class="form-select mb-3" required>
                        <option value="">Elige la reserva…</option>
                        @foreach($reservas as $rv)
                            <option value="{{ $rv->idReserva }}">{{ $rv->codigo }} · {{ $rv->cliente->nombre }} · {{ $rv->habitacion->nombre }}</option>
                        @endforeach
                    </select>
                @else
                    <p class="mb-3">Reserva <strong id="cargoCodigo"></strong> · <span id="cargoCliente"></span></p>
                @endisset
                <label class="form-label fw-semibold small">Concepto</label>
                <input name="concepto" class="form-control mb-3" maxlength="150" placeholder="Ej.: control remoto roto" required>
                <label class="form-label fw-semibold small">Monto a cobrar (S/)</label>
                <input type="number" name="monto" step="0.01" min="1" max="99999" class="form-control" required>
                <div class="text-suave small mt-2">El cargo queda <strong>por cobrar</strong> y el cliente lo verá en Mis reservas.</div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Volver</button><button class="btn btn-warning">Registrar cargo</button></div>
        </form>
    </div>
</div>
