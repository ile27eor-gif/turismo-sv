@extends('destinos.layout')

@section('title', $destino['titulo'] . ' - Detalle')

@section('content')
    <div style="margin-bottom: 16px;">
        <a href="{{ route('destinos.index') }}" class="btn btn-secondary">← Volver al listado</a>
    </div>

    <article class="card">
        <span class="badge">{{ $destino['departamento'] }} · {{ $destino['categoria'] }}</span>
        <h1>{{ $destino['titulo'] }}</h1>
        <p><strong>Precio de entrada:</strong> {{ $destino['precio_entrada'] }}</p>
        <p><strong>Rango estimado de gastos:</strong> {{ $destino['rango_precios_estimado'] }}</p>
        <p><strong>Horario:</strong> {{ $destino['horario'] }}</p>
        <hr>
        <p>{{ $destino['descripcion'] }}</p>
        <p><strong>Recomendaciones:</strong> {{ $destino['recomendaciones'] }}</p>

        <div style="margin-top: 20px;">
            <a href="{{ route('contacto.form', ['destino' => $destino['titulo']]) }}" class="btn">Solicitar información de este lugar</a>
        </div>
    </article>
@endsection