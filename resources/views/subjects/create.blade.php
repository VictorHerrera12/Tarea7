<h1>Crear Materia</h1>

<form action="{{ route('subjects.store') }}" method="POST">
    @csrf

    <label>Nombre de la materia:</label><br>
    <input type="text" name="nombre"><br><br>

    <button type="submit">Guardar</button>
</form>

<a href="{{ route('subjects.index') }}">Volver</a>