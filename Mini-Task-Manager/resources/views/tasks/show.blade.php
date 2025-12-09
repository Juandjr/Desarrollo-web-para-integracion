<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ver Tarea</title>
</head>
<body>
    <h1>{{ $task->title }}</h1>

    <p><strong>Descripción:</strong> {{ $task->description ?? '-' }}</p>
    <p><strong>Fecha (due_date):</strong> {{ $task->due_date ? $task->due_date->format('Y-m-d') : '-' }}</p>
    <p><strong>Hecho:</strong> {{ $task->is_done ? 'Sí' : 'No' }}</p>

    <p>
        <a href="{{ route('tasks.edit', $task) }}">Editar</a>
        <a href="{{ route('tasks.index') }}">Volver</a>
    </p>

</body>
</html>
