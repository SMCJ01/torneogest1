<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('disciplinas', function (Blueprint $table) {
            $table->string('modalidad', 20)->default('equipos');
            $table->integer('puntos_victoria')->default(3);
            $table->integer('puntos_empate')->default(1);
            $table->boolean('permite_empate')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('disciplinas', function (Blueprint $table) {
            $table->dropColumn(['modalidad', 'puntos_victoria', 'puntos_empate', 'permite_empate']);
        });
    }
};
