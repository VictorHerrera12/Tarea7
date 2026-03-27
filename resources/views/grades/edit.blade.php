<h1>Editar actividad</h1>

<form action="{{ route('grades.update', $grade->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Tipo:</label><br>
    <input type="text" name="tipo" value="{{ $grade->tipo }}"><br><br>

    <label>Calificación:</label><br>
    <input type="number" step="0.1" name="calificacion" value="{{ $grade->calificacion }}"><br><br>

    <label>Fecha:</label><br>
    <input type="date" name="fecha" value="{{ $grade->fecha }}"><br><br>

    <label>Observaciones:</label><br>
    <textarea name="observaciones">{{ $grade->observaciones }}</textarea><br><br>

    <button>Actualizar</button>
</form>