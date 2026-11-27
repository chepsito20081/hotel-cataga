<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de reembolso {{ $pago->codigoReembolso }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        body{font-family:"Inter",Arial,sans-serif;background:#eceae4;margin:0;padding:30px;color:#1e2b30}
        .hoja{max-width:680px;margin:auto;background:#fff;border-radius:14px;padding:40px;position:relative;box-shadow:0 8px 30px rgba(0,0,0,.12);border-top:6px solid #c9a24b}
        .cab{display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e6e1d6;padding-bottom:18px;margin-bottom:22px}
        .cab img{width:70px;height:70px;border-radius:50%}
        h1{font-family:"Playfair Display",serif;font-size:26px;margin:0}
        .sello{position:absolute;right:36px;top:128px;border:4px solid #0b4f5c;color:#0b4f5c;padding:6px 16px;font-weight:700;transform:rotate(-10deg);font-size:22px;letter-spacing:.08em;border-radius:6px;opacity:.9}
        table{width:100%;border-collapse:collapse;margin-top:14px}
        td{padding:10px 0;border-bottom:1px solid #f0ede6;font-size:14px}
        td:first-child{color:#6b7a80;width:38%}
        .total{display:flex;justify-content:space-between;align-items:center;background:#0b4f5c;color:#fff;border-radius:10px;padding:16px 20px;margin-top:22px}
        .total strong{font-size:26px}
        .pie{margin-top:24px;text-align:center;font-size:12px;color:#6b7a80}
        .acciones{max-width:680px;margin:18px auto 0;text-align:center}
        button{background:#c9a24b;border:0;border-radius:8px;padding:11px 22px;font-weight:700;cursor:pointer}
        @media print{body{background:#fff;padding:0}.hoja{box-shadow:none}.acciones{display:none}}
    </style>
</head>
<body>
@php $r = $pago->reserva; @endphp
<div class="hoja">
    <div class="cab">
        <div><h1>Comprobante de reembolso</h1><div style="color:#6b7a80;margin-top:4px">{{ $pago->codigoReembolso }} · Catága Club</div></div>
        <img src="{{ asset('img/logo.png') }}" alt="Catága Club">
    </div>
    <div class="sello">REEMBOLSADO</div>
    <table>
        <tr><td>Huésped</td><td><strong>{{ $r->cliente->nombre }}</strong> (DNI {{ $r->cliente->dni }})</td></tr>
        <tr><td>Reserva cancelada</td><td>{{ $r->codigo }} · {{ $r->habitacion->nombre }} #{{ $r->habitacion->numero }}</td></tr>
        <tr><td>Fechas de la reserva</td><td>{{ $r->fechaCheckIn->format('d/m/Y') }} → {{ $r->fechaCheckOut->format('d/m/Y') }} ({{ $r->noches }} {{ $r->noches == 1 ? 'noche' : 'noches' }})</td></tr>
        <tr><td>Fecha del reembolso</td><td>{{ $pago->fechaReembolso ? $pago->fechaReembolso->format('d/m/Y H:i') : '—' }}</td></tr>
        <tr><td>Medio de devolución</td><td>{{ $pago->medioReembolso ?: '—' }}</td></tr>
        <tr><td>N° de operación</td><td>{{ $pago->refReembolso ?: '-' }}</td></tr>
        <tr><td>Pago original</td><td style="font-size:12px">{{ $pago->codigoQR }}</td></tr>
        <tr><td>Atendido por</td><td>{{ $pago->recepcionista->nombre ?? '—' }}</td></tr>
    </table>
    <div class="total"><span>Monto reembolsado</span><strong>S/ {{ number_format($pago->monto, 2) }}</strong></div>
    <div class="pie">Sauna · Restaurante · Gym · Hotel · Reservas: 967 051 543</div>
</div>
<div class="acciones"><button onclick="window.print()">Imprimir / Guardar PDF</button></div>
</body>
</html>
