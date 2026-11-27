<?php

// Datos visuales de cada habitación (nombre, fotos y servicios), según su número.
// Las fotos están en public/img/habitaciones/
return [
    'cuartos' => [
        '101' => ['nombre' => 'Simple Clásica', 'fotos' => ['simple-1a', 'simple-1b', 'simple-1c'],
            'amenidades' => [['bi-moon-stars', 'Cama matrimonial'], ['bi-tv', 'TV'], ['bi-droplet', 'Baño privado'], ['bi-wifi', 'WiFi']]],
        '102' => ['nombre' => 'Simple Confort', 'fotos' => ['simple-2a', 'simple-2b', 'simple-2c'],
            'amenidades' => [['bi-moon-stars', 'Cama matrimonial'], ['bi-tv', 'TV con barra'], ['bi-droplet', 'Baño privado'], ['bi-wifi', 'WiFi']]],
        '201' => ['nombre' => 'Doble Premium', 'fotos' => ['doble-1a', 'doble-1b'],
            'amenidades' => [['bi-moon-stars', 'Cama amplia'], ['bi-tv', 'TV con barra'], ['bi-droplet', 'Baño privado'], ['bi-wifi', 'WiFi']]],
        '202' => ['nombre' => 'Doble Azul', 'fotos' => ['doble-2a'],
            'amenidades' => [['bi-moon-stars', 'Cama amplia'], ['bi-tv', 'TV'], ['bi-droplet', 'Baño privado'], ['bi-wifi', 'WiFi']]],
        '301' => ['nombre' => 'Suite Presidencial', 'fotos' => ['suite-pres-a', 'suite-pres-b'],
            'amenidades' => [['bi-water', 'Jacuzzi privado'], ['bi-stars', 'Techo con espejo'], ['bi-tv', 'TV'], ['bi-droplet', 'Baño privado'], ['bi-wifi', 'WiFi']]],
        '302' => ['nombre' => 'Suite Oasis', 'fotos' => ['suite-oasis'],
            'amenidades' => [['bi-thermometer-sun', 'Sauna privado'], ['bi-water', 'Jacuzzi privado'], ['bi-star', 'Sillón tántrico'], ['bi-tv', 'TV Smart'], ['bi-droplet', 'Baño privado'], ['bi-moon-stars', 'Cama Queen']]],
        '303' => ['nombre' => 'Suite Manantial', 'fotos' => ['suite-manantial', 'suite-manantial-b', 'suite-manantial-c'],
            'amenidades' => [['bi-water', 'Jacuzzi privado'], ['bi-star', 'Sillón tántrico'], ['bi-tv', 'TV'], ['bi-droplet', 'Baño privado']]],
    ],
    'defecto' => ['nombre' => 'Habitación', 'fotos' => ['simple-1a'], 'amenidades' => [['bi-wifi', 'WiFi']]],
];
