<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        $usuarios = [
            ['id' => 1, 'nombre' => 'Administrador TorneoGest', 'email' => 'admin@torneogest.test', 'telefono' => '962000001', 'rol' => 'administrador', 'activo' => true],
            ['id' => 2, 'nombre' => 'Organizador Demo', 'email' => 'organizador@torneogest.test', 'telefono' => '962000002', 'rol' => 'organizador', 'activo' => true],
            ['id' => 3, 'nombre' => 'Participante Demo', 'email' => 'participante@torneogest.test', 'telefono' => '962000003', 'rol' => 'participante', 'activo' => true],
            ['id' => 4, 'nombre' => 'Lucía Ramírez', 'email' => 'lucia@correo.test', 'telefono' => '962000004', 'rol' => 'participante', 'activo' => false],
        ];

        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        $roles = ['administrador' => 'Administrador', 'organizador' => 'Organizador', 'participante' => 'Participante'];

        return view('admin.usuarios.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telefono' => ['nullable', 'digits:9'],
            'rol' => ['required', 'in:administrador,organizador,participante'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        return redirect()->route('admin.usuarios.index')
            ->with('exito', 'Datos del usuario validados correctamente. El guardado se implementará en el siguiente hito.');
    }
}
