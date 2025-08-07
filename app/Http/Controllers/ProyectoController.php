<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    // Simulación de datos
    private $usuarios = [
        ['id' => 1, 'nombre' => 'Ana López', 'rol' => 'Desarrollador'],
        ['id' => 2, 'nombre' => 'Luis Pérez', 'rol' => 'Diseñador'],
        ['id' => 3, 'nombre' => 'María Gómez', 'rol' => 'Tester'],
    ];

    private $proyectos = [
        ['id' => 1, 'nombre' => 'Proyecto A', 'colaboradores' => [1, 2]],
    ];

    public function index()
    {
        // Listar proyectos con sus colaboradores detallados
        $proyectosConColaboradores = [];

        foreach ($this->proyectos as $proyecto) {
            $colaboradores = array_filter($this->usuarios, function ($u) use ($proyecto) {
                return in_array($u['id'], $proyecto['colaboradores']);
            });
            $proyecto['colaboradores'] = $colaboradores;
            $proyectosConColaboradores[] = $proyecto;
        }

        return view('proyectos.index', ['proyectos' => $proyectosConColaboradores]);
    }

    public function crear()
    {
        // Enviar usuarios para asignar como colaboradores
        return view('proyectos.crear', ['usuarios' => $this->usuarios]);
    }

    public function guardar(Request $request)
    {
        // Aquí realiza la validacion al formulario, simula la creación y redirige
        $request->validate([
            'nombre' => 'required|min:3',
            'colaboradores' => 'required|array|min:1'
        ]);

        $nombre = $request->input('nombre');
        $colaboradores = $request->input('colaboradores', []); // array de ids usuario

        // En un DB real guardar proyecto y relacion colaboradores

        return redirect('/proyectos')->with('mensaje', "Proyecto '$nombre' creado con colaboradores!");
    }
}
