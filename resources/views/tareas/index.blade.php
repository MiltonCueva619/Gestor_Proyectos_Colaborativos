<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Lista de Tareas</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
    <h1>Lista de Tareas</h1>

    <a href="{{ route('tareas.crear') }}" class="btn btn-primary mb-3">Crear Nueva Tarea</a>

    @if(count($tareas) > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Estado</th>
                    <th>Proyecto</th>
                    <th>Asignado a</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tareas as $tarea)
                    <tr>
                        <td>{{ $tarea['titulo'] }}</td>
                        <td>{{ ucfirst($tarea['estado']) }}</td>
                        <td>
                            @php
                                $proyecto = collect($proyectos)->firstWhere('id', $tarea['proyecto_id']);
                            @endphp
                            {{ $proyecto['nombre'] ?? 'Sin proyecto' }}
                        </td>
                        <td>
                            @php
                                $usuario = collect($usuarios)->firstWhere('id', $tarea['usuario_id']);
                            @endphp
                            {{ $usuario['nombre'] ?? 'Sin asignar' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No hay tareas registradas.</p>
    @endif
</div>
</body>
</html>
