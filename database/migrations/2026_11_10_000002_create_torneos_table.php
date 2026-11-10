<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('torneos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->foreignId('disciplina_id')->constrained('disciplinas');
            $table->date('fecha_inicio');
            $table->integer('cupos');
            // Estados: Inscripciones, En curso, Finalizado
            $table->string('estado', 20)->default('Inscripciones');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('torneos');
    }
};
