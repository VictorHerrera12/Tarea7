<h1>Materias</h1>

<a href="{{ route('subjects.create') }}">Crear nueva materia</a>

<hr>

@foreach($subjects as $subject)
    <div style="border:1px solid black; margin:10px; padding:10px;">
        <h3>{{ $subject->nombre }}</h3>

        <a href="{{ route('subjects.show', $subject->id) }}">Ver calificaciones</a>
        <a href="{{ route('subjects.edit', $subject->id) }}">Editar</a>

        <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button>Eliminar</button>
        </form>
    </div>
@endforeach