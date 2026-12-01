<?php

use App\Http\Controllers\Admin\DisciplinaController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Organizador\InscripcionController as OrganizadorInscripcionController;
use App\Http\Controllers\Organizador\PartidoController;
use App\Http\Controllers\Organizador\TorneoController;
use App\Http\Controllers\Participante\CalendarioController;
use App\Http\Controllers\Participante\EquipoController;
use App\Http\Controllers\Participante\InscripcionController as ParticipanteInscripcionController;
use App\Http\Controllers\Participante\NotificacionController;
use App\Http\Controllers\PublicoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/torneos-publicos', [PublicoController::class, 'torneos'])->name('publico.torneos');
Route::get('/posiciones', [PublicoController::class, 'posiciones'])->name('publico.posiciones');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('rol:administrador')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('/disciplinas', [DisciplinaController::class, 'index'])->name('disciplinas.index');
        Route::get('/disciplinas/crear', [DisciplinaController::class, 'create'])->name('disciplinas.create');
        Route::post('/disciplinas', [DisciplinaController::class, 'store'])->name('disciplinas.store');
    });

    Route::middleware('rol:organizador')->prefix('organizador')->name('organizador.')->group(function () {
        Route::get('/torneos', [TorneoController::class, 'index'])->name('torneos.index');
        Route::get('/torneos/crear', [TorneoController::class, 'create'])->name('torneos.create');
        Route::post('/torneos', [TorneoController::class, 'store'])->name('torneos.store');
        Route::post('/torneos/{id}/fixture', [TorneoController::class, 'generarFixture'])->whereNumber('id')->name('torneos.fixture');
        Route::get('/inscripciones', [OrganizadorInscripcionController::class, 'index'])->name('inscripciones.index');
        Route::post('/inscripciones/revisar', [OrganizadorInscripcionController::class, 'revisar'])->name('inscripciones.revisar');
        Route::get('/partidos', [PartidoController::class, 'index'])->name('partidos.index');
        Route::post('/partidos/recordatorios', [PartidoController::class, 'enviarRecordatorios'])->name('partidos.recordatorios');
        Route::get('/partidos/{id}/resultado', [PartidoController::class, 'resultado'])->whereNumber('id')->name('partidos.resultado');
        Route::post('/partidos/{id}/resultado', [PartidoController::class, 'guardarResultado'])->whereNumber('id')->name('partidos.guardar-resultado');
    });

    Route::middleware('rol:participante')->prefix('participante')->name('participante.')->group(function () {
        Route::get('/equipos', [EquipoController::class, 'index'])->name('equipos.index');
        Route::get('/equipos/crear', [EquipoController::class, 'create'])->name('equipos.create');
        Route::post('/equipos', [EquipoController::class, 'store'])->name('equipos.store');
        Route::get('/inscripciones', [ParticipanteInscripcionController::class, 'index'])->name('inscripciones.index');
        Route::get('/inscripciones/solicitar', [ParticipanteInscripcionController::class, 'create'])->name('inscripciones.create');
        Route::post('/inscripciones', [ParticipanteInscripcionController::class, 'store'])->name('inscripciones.store');
        Route::post('/inscripciones/{id}/cancelar', [ParticipanteInscripcionController::class, 'cancelar'])->whereNumber('id')->name('inscripciones.cancelar');
        Route::get('/calendario', [CalendarioController::class, 'index'])->name('calendario.index');
        Route::get('/notificaciones', [NotificacionController::class, 'edit'])->name('notificaciones.edit');
        Route::post('/notificaciones', [NotificacionController::class, 'update'])->name('notificaciones.update');
    });
});

require __DIR__.'/settings.php';
