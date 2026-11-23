<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('recepcionista', function (Blueprint $t) {
            $t->id('idRecepcionista');
            $t->string('nombre', 100);
            $t->string('dni', 12)->unique();
            $t->string('correo', 100)->unique();
            $t->string('clave', 255);
        });
    }
    public function down(): void { Schema::dropIfExists('recepcionista'); }
};
