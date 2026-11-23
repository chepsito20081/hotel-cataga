<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pago', function (Blueprint $t) {
            $t->id('idPago');
            $t->decimal('monto', 10, 2);
            // Generado, Pendiente de validacion, Pagado, Rechazado, Vencido
            $t->string('estado', 45)->default('Generado');
            $t->string('codigoQR', 150);
            $t->string('comprobante', 255)->nullable();
            $t->string('nroOperacion', 50)->nullable();
            $t->boolean('notificadoBot')->default(false);
            $t->dateTime('fechaGeneracion');
            $t->dateTime('fechaExpiracion');
            $t->unsignedBigInteger('idReserva');
            $t->unsignedBigInteger('idRecepcionista')->nullable();
            $t->foreign('idReserva')->references('idReserva')->on('reserva');
            $t->foreign('idRecepcionista')->references('idRecepcionista')->on('recepcionista');
        });
    }
    public function down(): void { Schema::dropIfExists('pago'); }
};
