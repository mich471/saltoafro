@extends('layouts.app')

@section('titulo', 'Convocatorias')

@section('contenido')
    <h2 class="text-2xl font-bold mb-6">Convocatorias Abiertas</h2>
    <div class="grid gap-6">
        @forelse($convocatorias as $convocatoria)
            <div class="p-4 border rounded bg-white shadow">
                <h3 class="text-xl font-semibold">
                    <a href="{{ route('convocatorias.show', $convocatoria) }}" class="text-[#3fb175] hover:underline">
                        {{ $convocatoria->titulo }}
                    </a>
                </h3>
                <p class="text-gray-600 mb-2">{{ $convocatoria->descripcion }}</p>
                <span class="text-xs text-gray-500">Desde {{ $convocatoria->fecha_inicio }} hasta {{ $convocatoria->fecha_fin }}</span>
            </div>
        @empty
            <p>No hay convocatorias disponibles.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $convocatorias->links() }}</div>
@endsection
