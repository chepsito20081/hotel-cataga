<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante {{ $reserva->codigo }}</title>
    <style>
        body{font-family:Arial,sans-serif;max-width:600px;margin:30px auto;border:2px solid #0f3d3e;padding:30px;position:relative}
        .sello{position:absolute;right:30px;top:30px;border:4px solid #1b7f3b;color:#1b7f3b;padding:6px 14px;font-weight:700;transform:rotate(-12deg);font-size:22px}
        td{padding:6px 12px 6px 0}
        @media print{button{display:none}}
    </style>
</head>
<body>
    <div class="sello">PAGADO</div>
    <h2>Hotel Cataga Club</h2>
    <h3>Comprobante de reserva {{ $reserva->codigo }}</h3>
    <table>
        <tr><td><b>Huésped:</b></td><td>{{ $reserva->cliente->nombre }} (DNI {{ $reserva->cliente->dni }})</td></tr>
        <tr><td><b>Habitación:</b></td><td>{{ $reserva->habitacion->tipoHabitacion }} #{{ $reserva->habitacion->numero }}</td></tr>
        <tr><td><b>Check-in:</b></td><td>{{ $reserva->fechaCheckIn->format('Y-m-d') }}</td></tr>
        <tr><td><b>Check-out:</b></td><td>{{ $reserva->fechaCheckOut->format('Y-m-d') }} ({{ $reserva->noches }} noches)</td></tr>
        <tr><td><b>Monto pagado:</b></td><td>S/ {{ number_format($pago->monto, 2) }}</td></tr>
        <tr><td><b>N° operación:</b></td><td>{{ $pago->nroOperacion ?: '-' }}</td></tr>
        <tr><td><b>Código QR:</b></td><td>{{ $pago->codigoQR }}</td></tr>
    </table>
    <p><button onclick="window.print()">Imprimir / Guardar PDF</button></p>
</body>
</html>
