<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // Lista todos los usuarios registrados.
    // Devuelve: la pantalla con la tabla de usuarios.
    public function index()
    {
        $usuarios = User::orderBy('id')->get();

        return view('admin.usuarios.index', compact('usuarios'));
    }

    // Muestra el formulario para registrar un usuario.
    // Devuelve: el formulario con la lista de roles.
    public function create()
    {
        $roles = ['administrador' => 'Administrador', 'organizador' => 'Organizador', 'participante' => 'Participante'];

        return view('admin.usuarios.create', compact('roles'));
    }

    // Valida y guarda un usuario nuevo con el rol elegido.
    // Recibe: datos del formulario (nombre, correo, teléfono, rol y contraseña).
    // Devuelve: regresa a la lista con un mensaje de éxito.
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'telefono' => 'nullable|digits:9',
            'rol' => 'required|in:administrador,organizador,participante',
            'password' => 'required|string|min:8|confirmed',
        ], [], [
            'name' => 'nombre',
            'email' => 'correo',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'rol' => $request->rol,
            'password' => $request->password,
        ]);

        return redirect()->route('admin.usuarios.index')
            ->with('exito', 'Usuario registrado correctamente.');
    }
}
