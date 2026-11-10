<?php

namespace App\Http\Controllers;

use App\Models\Torneo;

class InicioController extends Controller
{
    // Página de inicio con los torneos de la base de datos
    public function index()
    {
        $torneos = Torneo::orderBy('fecha_inicio')->get();

        return view('inicio', compact('torneos'));
    }
}
