<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<div>
    <h2>Proyectos</h2>
    <a href="{{route('proyectos.create')}}" class="btn btn-success">Nuevo Proyecto</a>
</div>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre del Proyecto</th>
            <th>Presupuesto</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
</thead>
    <tbody>@foreach($proyectos as $proyecto)
        <tr>
            <td>{{$proyecto->id}}</td>
            <td>{{$proyecto->nombre_proyecto}}</td>
            <td>{{$proyecto->presupuesto}}</td>
            <td>{{$proyecto->estado_proyecto}}</td>
            <td>
                <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-primary">Editar</a>
                <form action="{{route ('proyectos.destroy', $proyecto)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('¿Estás seguro?')" class="btn btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>



    