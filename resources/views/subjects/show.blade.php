<h1>{{ $subject->nombre }}</h1>

<a href="{{ route('grades.create', ['subject_id' => $subject->id]) }}">
    Agregar actividad
</a>

<hr>

@foreach($subject->grades as $grade)
    <div style="border:1px solid black; margin:10px; padding:10px;">
        <p><b>Tipo:</b> {{ $grade->tipo }}</p>
        <p><b>Calificación:</b> {{ $grade->calificacion }}</p>
        <p><b>Fecha:</b> {{ $grade->fecha }}</p>
        <p><b>Observaciones:</b> {{ $grade->observaciones }}</p>

        <a href="{{ route('grades.edit', $grade->id) }}">Editar</a>

        <form action="{{ route('grades.destroy', $grade->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button>Eliminar</button>
        </form>
    </div>
@endforeach

<a href="{{ route('subjects.index') }}">Volver</a>