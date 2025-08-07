<?php

namespace App\Http\Controllers;


class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'resumen' => [
                'total_proyectos' => 5,
                'total_tareas' => 12,
                'usuarios' => 7
            ]
        ]);
    }
}
