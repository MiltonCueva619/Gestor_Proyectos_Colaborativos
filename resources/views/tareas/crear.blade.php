<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Crear Tarea</title>
    <!-- Bootstrap local CSS -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
    <h1 class="mb-4">Crear Nueva Tarea</h1>

    <form action="{{ route('tareas.guardar') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" name="titulo" id="titulo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="proyecto_id" class="form-label">Proyecto</label>
            <select name="proyecto_id" id="proyecto_id" class="form-select" required>
                <option value="">Seleccione un proyecto</option>
                @foreach ($proyectos as $proyecto)
                    <option value="{{ $proyecto['id'] }}">{{ $proyecto['nombre'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="usuario_id" class="form-label">Asignar a</label>
            <select name="usuario_id" id="usuario_id" class="form-select" required>
                <option value="">Seleccione un usuario</option>
                @foreach ($usuarios as $usuario)
                    <option value="{{ $usuario['id'] }}">{{ $usuario['nombre'] }} ({{ $usuario['rol'] }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select name="estado" id="estado" class="form-select" required>
                <option value="pendiente">Pendiente</option>
                <option value="en progreso">En progreso</option>
                <option value="completada">Completada</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Guardar Tarea</button>
    </form>
</div>

<!-- Bootstrap local JS -->
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
