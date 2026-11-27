<?php

namespace Database\Seeders;

use App\Models\Administrador;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdministradorSeeder extends Seeder
{
    public function run(): void
    {
        Administrador::firstOrCreate(
            ['correo' => 'admin@hotelcataga.pe'],
            ['nombre' => 'Administrador Catága', 'dni' => '10000001', 'clave' => Hash::make('123456')]
        );
    }
}
