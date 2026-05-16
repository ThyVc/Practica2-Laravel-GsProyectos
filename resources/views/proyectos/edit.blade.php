<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Proyecto</title>
</head>
<body>

<h3>Editar Proyecto</h3>

<form action="{{ route('proyectos.update', $proyecto->id) }}" method="POST">
    
    @csrf
    @method('PUT')

    @include('proyectos._form')

    <a href="{{ route('proyectos.index') }}">Cancelar</a>
    <button type="submit">Actualizar</button>

</form>

</body>
</html>