@extends('destinos.layout')

@section('title', 'Destinos Turísticos de El Salvador')

@section('content')
    <h1>Lugares Turísticos de El Salvador</h1>
    <p>Explora destinos cargados desde nuestra fuente de datos JSON mediante el patrón MVC en Laravel.</p>

    <form method="GET" action="{{ route('destinos.index') }}" style="margin-bottom: 20px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <label for="departamento" style="margin: 0;">Filtrar por departamento:</label>
        <select name="departamento" id="departamento" style="width: auto; min-width: 200px; margin: 0;">
            <option value="">Todos los departamentos</option>
            @foreach($departamentos as $depto)
                <option value="{{ $depto }}" @selected($departamentoSeleccionado === $depto)>{{ $depto }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn">Filtrar</button>
        @if($departamentoSeleccionado)
            <a href="{{ route('destinos.index') }}" class="btn btn-secondary">Limpiar</a>
        @endif
    </form>

    @if($destinos->isEmpty())
        <div class="card">No hay destinos registrados para el filtro seleccionado.</div>
    @else
        <div class="grid">
            @foreach($destinos as $destino)
                <article class="card">
                    <span class="badge">{{ $destino['departamento'] }}</span>
                    <h2>{{ $destino['titulo'] }}</h2>
                    <p><strong>Categoría:</strong> {{ $destino['categoria'] }}</p>
                    <p><strong>Entrada:</strong> {{ $destino['precio_entrada'] }}</p>
                    <p>{{ $destino['resumen'] }}</p>
                    <a href="{{ route('destinos.show', $destino['slug']) }}" class="btn">Ver detalle</a>
                </article>
            @endforeach
        </div>
    @endif
@endsection