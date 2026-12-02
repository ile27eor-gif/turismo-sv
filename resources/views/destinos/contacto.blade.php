@extends('destinos.layout')

@section('title', 'Solicitar Información')

@section('content')
    <h1>Formulario de Contacto y Consulta Turística</h1>
    <p>Solicita detalles adicionales sobre rutas, horarios o visitas a cualquier destino.</p>

    @if(session('mensaje_enviado'))
        <div class="alert">{{ session('mensaje_enviado') }}</div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('contacto.enviar') }}">
            @csrf

            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
            @error('nombre') <div class="error">{{ $message }}</div> @enderror

            <label for="correo">Correo electrónico</label>
            <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
            @error('correo') <div class="error">{{ $message }}</div> @enderror

            <label for="destino">Destino de interés</label>
            <select id="destino" name="destino">
                <option value="">Consulta general</option>
                @foreach($destinos as $item)
                    <option value="{{ $item['titulo'] }}" @selected(old('destino', $destinoPreseleccionado) === $item['titulo'])>
                        {{ $item['titulo'] }} ({{ $item['departamento'] }})
                    </option>
                @endforeach
            </select>

            <label for="mensaje">Mensaje o consulta</label>
            <textarea id="mensaje" name="mensaje" rows="4" required>{{ old('mensaje') }}</textarea>
            @error('mensaje') <div class="error">{{ $message }}</div> @enderror

            <div style="margin-top: 16px;">
                <button type="submit" class="btn">Enviar consulta</button>
            </div>
        </form>
    </div>
@endsection