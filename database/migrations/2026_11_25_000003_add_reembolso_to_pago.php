<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pago', function (Blueprint $t) {
            $t->dateTime('fechaReembolso')->nullable();
            $t->string('medioReembolso', 45)->nullable();
            $t->string('refReembolso', 50)->nullable();
        });
    }
    public function down(): void
    {
        Schema::table('pago', fn (Blueprint $t) => $t->dropColumn(['fechaReembolso', 'medioReembolso', 'refReembolso']));
    }
};
