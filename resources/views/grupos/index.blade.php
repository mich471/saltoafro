@extends('layouts.app')

@section('titulo', 'Grupos de Trabajo')

@section('contenido')
    <h2 class="text-2xl font-bold mb-6">Grupos de Trabajo</h2>
    <div class="grid gap-6">
        @forelse($grupos as $grupo)
            <div class="p-4 border rounded bg-white shadow">
                <h3 class="text-xl font-semibold">
                    <a href="{{ route('grupos.show', $grupo) }}" class="text-[#3fb175] hover:underline">
                        {{ $grupo->nombre }}
                    </a>
                </h3>
                <p class="text-gray-600 mb-2">{{ $grupo->descripcion }}</p>
                <span class="text-xs text-gray-500">Integrantes: {{ $grupo->estudiantes->count() }}</span>
            </div>
        @empty
            <p>No hay grupos de trabajo registrados.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $grupos->links() }}</div>
@endsection
