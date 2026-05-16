<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Crear Proyecto</title>
</head>
<body>
    <h3>nuevo proyecto</h3>
    <form action="{{route('proyectos.store')}}" method="POST">
    @csrf
    @include('proyectos._form')
    <a href="{{route('proyectos.index')}}">Cancelar</a>
    <button type="submit">Guardar</button>
    </form>

</body>
</html>