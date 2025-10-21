@extends('layouts.app')

@section('titulo', 'Universidades Vinculadas')

@section('contenido')
    <h2 class="text-2xl font-bold mb-6">Universidades Vinculadas</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($universidades as $universidad)
            <div class="p-4 border rounded bg-white shadow flex flex-col items-center">
                @if($universidad->logo)
                    <img src="{{ asset('storage/' . $universidad->logo) }}" alt="Logo {{ $universidad->nombre }}" class="h-20 mb-2">
                @endif
                <h3 class="text-lg font-semibold mb-1">
                    <a href="{{ route('universidades.show', $universidad) }}" class="text-[#3fb175] hover:underline">
                        {{ $universidad->nombre }}
                    </a>
                </h3>
                <p class="text-gray-600 text-sm mb-2 text-center">{{ $universidad->descripcion }}</p>
                @if($universidad->enlace)
                    <a href="{{ $universidad->enlace }}" class="text-xs text-blue-500 underline" target="_blank">Sitio web</a>
                @endif
            </div>
        @empty
            <p>No hay universidades registradas.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $universidades->links() }}</div>
@endsection
