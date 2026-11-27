<?php

return [
    'bot_token'        => env('BOT_TOKEN', 'CLAVE_SECRETA_HOTEL_CATAGA'),
    'qr_secret'        => env('QR_SECRET', 'cataga-hmac-secreto'),
    'minutos_pago'     => 15,
    // El cliente puede cancelar o cambiar una reserva confirmada hasta X días antes del check-in
    'dias_cancelacion' => 1,
];
