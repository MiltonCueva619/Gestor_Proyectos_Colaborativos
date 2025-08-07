<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = [
            ['nombre' => 'Ana López', 'rol' => 'Desarrollador'],
        ];
        return view('usuarios.index', compact('usuarios'));
    }

    public function crear()
    {
        return view('usuarios.crear');
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|min:3',
            'rol' => 'required'
        ]);

        return redirect('/usuarios')->with('mensaje', 'Usuario agregado!');

    }
}
