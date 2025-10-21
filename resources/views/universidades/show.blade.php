@extends('layouts.app')

@section('titulo', $universidad->nombre)

@section('contenido')
    <div class="max-w-2xl mx-auto p-6 bg-white rounded shadow flex flex-col items-center">
        @if($universidad->logo)
            <img src="{{ asset('storage/' . $universidad->logo) }}" alt="Logo {{ $universidad->nombre }}" class="h-24 mb-4">
        @endif
        <h2 class="text-2xl font-bold mb-2">{{ $universidad->nombre }}</h2>
        <p class="mb-4 text-center">{{ $universidad->descripcion }}</p>
        @if($universidad->enlace)
            <a href="{{ $universidad->enlace }}" class="text-[#3fb175] underline" target="_blank">Visitar sitio web</a>
        @endif
        <div class="mt-6">
            <a href="{{ route('universidades.index') }}" class="text-gray-500 hover:text-[#3fb175]">&larr; Volver a universidades</a>
        </div>
    </div>
@endsection
