@extends('layouts.app')

@section('titulo', 'Blog de Proyectos')

@section('contenido')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Proyectos de Estudiantes</h2>
        @auth
            <a href="{{ route('proyectos.create') }}" class="bg-[#3fb175] text-white px-4 py-2 rounded font-semibold hover:bg-[#31915c] transition">Publicar Proyecto</a>
        @endauth
    </div>
    <div class="grid gap-6">
        @forelse($proyectos as $proyecto)
            <div class="p-4 border rounded bg-white shadow">
                <h3 class="text-xl font-semibold">
                    <a href="{{ route('proyectos.show', $proyecto) }}" class="text-[#3fb175] hover:underline">
                        {{ $proyecto->titulo }}
                    </a>
                </h3>
                <p class="text-gray-600 mb-2">{{ $proyecto->descripcion }}</p>
                <span class="text-xs text-gray-500">Por: {{ $proyecto->estudiante->name ?? 'Desconocido' }}</span>
            </div>
        @empty
            <p>No hay proyectos publicados.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $proyectos->links() }}</div>
@endsection
