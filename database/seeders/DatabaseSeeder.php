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

        Recepcionista::create(['nombre' => 'Carla Ruiz',   'dni' => '45123456', 'correo' => 'recep01@hotelcataga.pe', 'clave' => $clave]);
        Recepcionista::create(['nombre' => 'Luis Mendoza', 'dni' => '45654321', 'correo' => 'recep02@hotelcataga.pe', 'clave' => $clave]);

        // Precios por noche (ajústalos a la tarifa real del hotel)
        $habs = [
            ['101', 'Simple', 'Ambiente acogedor con cabecera tapizada, cama matrimonial, baño privado, TV y WiFi.', 120],
            ['102', 'Simple', 'Cama matrimonial, barra con TV, baño privado y WiFi.', 130],
            ['201', 'Doble', 'Habitación amplia con cabecera de cuero, espejo, TV con barra, baño privado y WiFi.', 220],
            ['202', 'Doble', 'Cama amplia con colcha azul, cortinas gruesas, baño privado, TV y WiFi.', 240],
            ['301', 'Suite Presidencial', 'Jacuzzi privado, techo con espejo, TV, baño privado y vista a la ciudad.', 600],
            ['302', 'Suite Presidencial', 'Sauna privado, jacuzzi privado, sillón tántrico, TV Smart, baño privado y cama Queen.', 520],
            ['303', 'Suite Presidencial', 'Jacuzzi privado, sillón tántrico, TV y baño privado.', 450],
        ];
        foreach ($habs as [$num, $tipo, $desc, $precio]) {
            Habitacion::create(['numero' => $num, 'tipoHabitacion' => $tipo, 'descripcion' => $desc,
                'precioNoche' => $precio, 'estado' => 'Disponible']);
        }

        $this->call(AdministradorSeeder::class);
    }
}
