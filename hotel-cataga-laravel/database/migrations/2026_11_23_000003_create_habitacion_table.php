<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('habitacion', function (Blueprint $t) {
            $t->id('idHabitacion');
            $t->string('numero', 10)->unique();
            $t->string('tipoHabitacion', 45); // Simple, Doble, Suite Presidencial
            $t->text('descripcion')->nullable();
            $t->decimal('precioNoche', 10, 2);
            $t->string('estado', 45)->default('Disponible'); // Disponible, Bloqueada, Reservada
        });
    }
    public function down(): void { Schema::dropIfExists('habitacion'); }
};
