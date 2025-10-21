@extends('layouts.app')

@section('titulo', $grupo->nombre)

@section('contenido')
    <div class="max-w-2xl mx-auto p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-bold mb-4">{{ $grupo->nombre }}</h2>
        <p class="mb-4">{{ $grupo->descripcion }}</p>
        <div class="mb-2 text-sm text-gray-500">Integrantes:</div>
        <ul class="list-disc pl-6">
            @forelse($grupo->estudiantes as $estudiante)
                <li>{{ $estudiante->name }} ({{ $estudiante->email }})</li>
            @empty
                <li>No hay integrantes en este grupo.</li>
            @endforelse
        </ul>
        <div class="mt-6">
            <a href="{{ route('grupos.index') }}" class="text-gray-500 hover:text-[#3fb175]">&larr; Volver a grupos</a>
        </div>
    </div>
@endsection
