<h1>Agregar actividad</h1>

<form action="{{ route('grades.store') }}" method="POST">
    @csrf

    <input type="hidden" name="subject_id" value="{{ $subject_id }}">

    <label>Tipo de actividad:</label><br>
    <input type="text" name="tipo"><br><br>

    <label>Calificación:</label><br>
    <input type="number" step="0.1" name="calificacion"><br><br>

    <label>Fecha:</label><br>
    <input type="date" name="fecha"><br><br>

    <label>Observaciones:</label><br>
    <textarea name="observaciones"></textarea><br><br>

    <button>Guardar</button>
</form>