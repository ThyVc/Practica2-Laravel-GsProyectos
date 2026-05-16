
<label>Nombre del Proyecto</label>
<input type="text" name="nombre_proyecto" value="{{ old('nombre_proyecto', optional($proyecto ?? null)->nombre_proyecto) }}"><br>

<label>Presupuesto</label>
<input type="number" name="presupuesto" value="{{ old('presupuesto', optional($proyecto ?? null)->presupuesto) }}"><br>

<label>Estado del Proyecto</label>
<input type="text" name="estado_proyecto" value="{{ old('estado_proyecto', optional($proyecto ?? null)->estado_proyecto) }}"><br>

