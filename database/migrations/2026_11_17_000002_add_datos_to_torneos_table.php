<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('torneos', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('descripcion', 1000)->nullable();
            $table->string('formato', 30)->default('round_robin');
            $table->date('fecha_fin')->nullable();
            $table->string('visibilidad', 10)->default('publico');
        });
    }

    public function down(): void
    {
        Schema::table('torneos', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'descripcion', 'formato', 'fecha_fin', 'visibilidad']);
        });
    }
};
