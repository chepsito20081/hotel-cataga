<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// "activo" permite cambiar el rol de una persona sin borrar su historial de reservas ni pagos.
return new class extends Migration {
    public function up(): void
    {
        Schema::table('cliente', fn (Blueprint $t) => $t->boolean('activo')->default(true));
        Schema::table('recepcionista', fn (Blueprint $t) => $t->boolean('activo')->default(true));
    }
    public function down(): void
    {
        Schema::table('cliente', fn (Blueprint $t) => $t->dropColumn('activo'));
        Schema::table('recepcionista', fn (Blueprint $t) => $t->dropColumn('activo'));
    }
};
