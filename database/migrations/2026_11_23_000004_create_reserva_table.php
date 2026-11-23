<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reserva', function (Blueprint $t) {
            $t->id('idReserva');
            $t->date('fechaCheckIn');
            $t->date('fechaCheckOut');
            $t->integer('noches');
            $t->decimal('montoTotal', 10, 2);
            // Temporal, Pendiente de validacion, Confirmada, Rechazada, Liberada
            $t->string('estado', 45)->default('Temporal');
            $t->dateTime('fechaCreacion')->nullable();
            $t->unsignedBigInteger('idCliente');
            $t->unsignedBigInteger('idHabitacion');
            $t->foreign('idCliente')->references('idCliente')->on('cliente');
            $t->foreign('idHabitacion')->references('idHabitacion')->on('habitacion');
        });
    }
    public function down(): void { Schema::dropIfExists('reserva'); }
};
