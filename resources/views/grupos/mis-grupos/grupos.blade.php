@extends('layouts.app')

@section('titulo', 'Mis Grupos')

@section('contenido')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Mis Grupos</h1>
    @if(isset($grupos) && count($grupos) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($grupos as $grupo)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-2">{{ $grupo->nombre }}</h2>
                    <p class="text-gray-700 mb-4">{{ $grupo->descripcion }}</p>
                    <a href="{{ route('grupos.show', $grupo) }}" class="text-blue-600 hover:underline">Ver detalles</a>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600">No perteneces a ningún grupo.</p>
    @endif
</div>
@endsection
