<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Cargos adicionales: inconvenientes en la habitación (algo roto, pérdida, etc.)
return new class extends Migration {
    public function up(): void
    {
        Schema::create('cargo', function (Blueprint $t) {
            $t->id('idCargo');
            $t->unsignedBigInteger('idReserva');
            $t->string('concepto', 150);
            $t->decimal('monto', 10, 2);
            $t->string('estado', 45)->default('Por cobrar'); // Por cobrar, Cobrado, Anulado
            $t->dateTime('fechaRegistro');
            $t->dateTime('fechaPago')->nullable();
            $t->string('medioPago', 45)->nullable();
            $t->string('refPago', 50)->nullable();
            $t->unsignedBigInteger('idRecepcionista')->nullable();
            $t->foreign('idReserva')->references('idReserva')->on('reserva');
            $t->foreign('idRecepcionista')->references('idRecepcionista')->on('recepcionista');
        });
    }
    public function down(): void { Schema::dropIfExists('cargo'); }
};
