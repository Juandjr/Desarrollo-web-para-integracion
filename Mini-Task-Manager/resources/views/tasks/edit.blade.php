<!doctype html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Editar Tarea</title>
</head>
<body>
	<h1>Editar Tarea</h1>

	@if ($errors->any())
		<div style="color:red">
			<ul>
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<form action="{{ route('tasks.update', $task) }}" method="POST">
		@csrf
		@method('PUT')

		<div>
			<label for="title">Título *</label><br>
			<input type="text" name="title" id="title" value="{{ old('title', $task->title) }}" required minlength="3">
		</div>

		<div>
			<label for="description">Descripción</label><br>
			<textarea name="description" id="description">{{ old('description', $task->description) }}</textarea>
		</div>

		<div>
			<label for="due_date">Fecha (due_date)</label><br>
			<input type="date" name="due_date" id="due_date" value="{{ old('due_date', $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">
		</div>

		<div>
			<label for="is_done">
				<input type="checkbox" name="is_done" id="is_done" value="1" {{ old('is_done', $task->is_done) ? 'checked' : '' }}>
				Hecho
			</label>
		</div>

		<div>
			<button type="submit">Actualizar</button>
			<a href="{{ route('tasks.index') }}">Volver</a>
		</div>
	</form>

</body>
</html>
