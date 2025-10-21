@extends('layouts.app')

@section('titulo', 'Eventos del Programa')

@section('contenido')
    <h2 class="text-2xl font-bold mb-6">Próximos Eventos</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($eventos as $evento)
            <div class="p-4 border rounded bg-white shadow">
                <h3 class="text-lg font-semibold mb-1">
                    <a href="{{ route('eventos.show', $evento) }}" class="text-[#3fb175] hover:underline">
                        {{ $evento->titulo }}
                    </a>
                </h3>
                <div class="text-xs text-gray-500 mb-1">{{ $evento->fecha }} @if($evento->universidad) | {{ $evento->universidad->nombre }} @endif</div>
                <p class="text-gray-600 text-sm mb-2">{{ $evento->descripcion }}</p>
                <span class="text-xs text-gray-500">Lugar: {{ $evento->lugar }}</span>
            </div>
        @empty
            <p>No hay eventos programados.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $eventos->links() }}</div>
@endsection
