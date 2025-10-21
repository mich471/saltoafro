@extends('layouts.app')

@section('titulo')
Mis Proyectos
@endsection

@section('contenido')
<div class="container mx-auto py-8">
    @if(isset($proyectos) && count($proyectos) > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($proyectos as $proyecto)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-2">{{ $proyecto->titulo }}</h2>
                    <p class="text-gray-700 mb-4">{{ $proyecto->descripcion }}</p>
                    <a href="{{ route('proyectos.show', $proyecto) }}" class="text-blue-600 hover:underline">Ver detalles</a>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600">No tienes proyectos registrados.</p>
    @endif
</div>
@endsection
