<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notif_activos')->default(true);
            $table->string('notif_canal', 20)->default('correo');
            $table->integer('notif_anticipacion')->default(24);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['notif_activos', 'notif_canal', 'notif_anticipacion']);
        });
    }
};
