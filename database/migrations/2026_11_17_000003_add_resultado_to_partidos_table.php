<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partidos', function (Blueprint $table) {
            $table->integer('goles_local')->nullable();
            $table->integer('goles_visitante')->nullable();
            $table->string('observaciones', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('partidos', function (Blueprint $table) {
            $table->dropColumn(['goles_local', 'goles_visitante', 'observaciones']);
        });
    }
};
