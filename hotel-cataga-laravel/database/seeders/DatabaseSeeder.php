<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Habitacion;
use App\Models\Recepcionista;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $clave = Hash::make('123456');

        Cliente::create(['nombre' => 'Juan Pérez',   'dni' => '70123456', 'correo' => 'juan@gmail.com',  'clave' => $clave]);
        Cliente::create(['nombre' => 'María Torres', 'dni' => '70654321', 'correo' => 'maria@gmail.com', 'clave' => $clave]);

        Recepcionista::create(['nombre' => 'Carla Ruiz',    'dni' => '45123456', 'correo' => 'recep01@hotelcataga.pe', 'clave' => $clave]);
        Recepcionista::create(['nombre' => 'Luis Mendoza',  'dni' => '45654321', 'correo' => 'recep02@hotelcataga.pe', 'clave' => $clave]);

        $habs = [
            ['101', 'Simple', 'Cama de 1 plaza, baño privado, WiFi y TV.', 120],
            ['102', 'Simple', 'Cama de 1.5 plazas, escritorio, WiFi y TV.', 130],
            ['201', 'Doble', 'Dos camas de 2 plazas, vista a la ciudad, desayuno incluido.', 220],
            ['202', 'Doble', 'Cama king, frigobar, desayuno incluido.', 240],
            ['301', 'Suite Presidencial', 'Sala, jacuzzi, balcón y atención personalizada.', 560],
            ['302', 'Suite Presidencial', 'Dos ambientes, jacuzzi, vista panorámica y minibar.', 600],
        ];
        foreach ($habs as [$num, $tipo, $desc, $precio]) {
            Habitacion::create(['numero' => $num, 'tipoHabitacion' => $tipo, 'descripcion' => $desc,
                'precioNoche' => $precio, 'estado' => 'Disponible']);
        }
    }
}
