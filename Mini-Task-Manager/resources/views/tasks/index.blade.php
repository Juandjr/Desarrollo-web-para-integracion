<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listado de Tareas</title>
</head>
<body>
    <h1>Actividad tareas JuanJ</h1>

    @if(session('success'))
        <div style="color:green">{{ session('success') }}</div>
    @endif

    <p><a href="{{ route('tasks.create') }}">Crear nueva tarea</a></p>

    @if($tasks->isEmpty())
        <p>No hay tareas registradas.</p>
    @else
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Descripción</th>
                    <th>Due Date</th>
                    <th>Hecho</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($task->description, 80) }}</td>
                    <td>{{ $task->due_date ? $task->due_date->format('Y-m-d') : '-' }}</td>
                    <td>{{ $task->is_done ? 'Sí' : 'No' }}</td>
                    <td>
                        <a href="{{ route('tasks.edit', $task) }}">Editar</a>
                        |
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline" onsubmit="return confirm('Eliminar esta tarea?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>