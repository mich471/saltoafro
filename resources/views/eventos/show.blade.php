@extends('layouts.app')

@section('titulo', $evento->titulo)

@section('contenido')
    <div class="max-w-2xl mx-auto p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-bold mb-4">{{ $evento->titulo }}</h2>
        <div class="mb-2 text-sm text-gray-500">Fecha: {{ $evento->fecha }} @if($evento->universidad) | Universidad: {{ $evento->universidad->nombre }} @endif</div>
        <p class="mb-4">{{ $evento->descripcion }}</p>
        <div class="mb-2 text-sm text-gray-500">Lugar: {{ $evento->lugar }}</div>
        <div class="mt-6">
            <a href="{{ route('eventos.index') }}" class="text-gray-500 hover:text-[#3fb175]">&larr; Volver a eventos</a>
        </div>
    </div>
@endsection
