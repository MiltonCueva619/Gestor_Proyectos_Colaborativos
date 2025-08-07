<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TareaController extends Controller
{
    private $proyectos = [
        ['id' => 1, 'nombre' => 'Proyecto A', 'colaboradores' => [1, 2]],
    ];

    private $usuarios = [
        ['id' => 1, 'nombre' => 'Ana López', 'rol' => 'Desarrollador'],
        ['id' => 2, 'nombre' => 'Luis Pérez', 'rol' => 'Diseñador'],
    ];

    private $tareas = [
        ['id' => 1, 'titulo' => 'Diseñar UI', 'estado' => 'pendiente', 'proyecto_id' => 1, 'usuario_id' => 2],
    ];

    public function index()
    {
        return view('tareas.index', ['tareas' => $this->tareas, 'usuarios' => $this->usuarios, 'proyectos' => $this->proyectos]);
    }

    public function crear()
    {
        return view('tareas.crear', ['usuarios' => $this->usuarios, 'proyectos' => $this->proyectos]);
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'titulo' => 'required|min:3',
            'proyecto_id' => 'required|numeric',
            'usuario_id' => 'required|numeric',
            'estado' => 'required'
        ]);

        $titulo = $request->input('titulo');
        $proyecto_id = $request->input('proyecto_id');
        $usuario_id = $request->input('usuario_id');
        $estado = $request->input('estado');

        // Guardar en DB o simular

        return redirect('/tareas')->with('mensaje', "Tarea '$titulo' creada y asignada!");
    }
}


