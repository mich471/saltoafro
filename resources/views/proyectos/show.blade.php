@extends('layouts.app')

@section('titulo', $proyecto->titulo)

@section('contenido')
    <div class="max-w-2xl mx-auto p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-bold mb-4">{{ $proyecto->titulo }}</h2>
        <p class="mb-4">{{ $proyecto->descripcion }}</p>
        <div class="mb-2 text-sm text-gray-500">Por: {{ $proyecto->estudiante->name ?? 'Desconocido' }}</div>
        @if($proyecto->grupoTrabajo)
            <div class="mb-2 text-sm text-gray-500">Grupo: {{ $proyecto->grupoTrabajo->nombre }}</div>
        @endif
        @if($proyecto->archivo)
            <a href="{{ asset('storage/' . $proyecto->archivo) }}" class="text-[#3fb175] underline" target="_blank">Ver archivo adjunto</a>
        @endif
        <hr class="my-6">
        <h3 class="text-lg font-semibold mb-2">Calificaciones y Comentarios</h3>
        <div>
            @forelse($proyecto->calificaciones as $calificacion)
                <div class="mb-4 p-3 border rounded bg-gray-50">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="font-bold">{{ $calificacion->usuario->name ?? 'Anónimo' }}</span>
                        <span class="text-yellow-500">@for($i=0; $i<$calificacion->valor; $i++)★@endfor</span>
                    </div>
                    <div class="text-sm text-gray-700">{{ $calificacion->comentario }}</div>
                </div>
            @empty
                <p>No hay calificaciones aún.</p>
            @endforelse
        </div>
        @auth
        <hr class="my-6">
        <h3 class="text-lg font-semibold mb-2">Calificar este proyecto</h3>
        <form method="POST" action="{{ route('proyectos.calificar', $proyecto) }}">
            @csrf
            <div class="mb-3">
                <label for="valor" class="block font-semibold mb-1">Calificación</label>
                <select name="valor" id="valor" class="w-full border rounded p-2" required>
                    <option value="">Selecciona una calificación</option>
                    @for($i=1; $i<=5; $i++)
                        <option value="{{ $i }}">{{ $i }} estrella{{ $i > 1 ? 's' : '' }}</option>
                    @endfor
                </select>
                @error('valor')<div class="text-red-500 text-xs">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="comentario" class="block font-semibold mb-1">Comentario (opcional)</label>
                <textarea name="comentario" id="comentario" class="w-full border rounded p-2">{{ old('comentario') }}</textarea>
                @error('comentario')<div class="text-red-500 text-xs">{{ $message }}</div>@enderror
            </div>
            <x-primary-button class="w-full justify-center">Enviar Calificación</x-primary-button>
        </form>
        @endauth
        <div class="mt-6">
            <a href="{{ route('proyectos.index') }}" class="text-gray-500 hover:text-[#3fb175]">&larr; Volver a proyectos</a>
        </div>
    </div>
@endsection
