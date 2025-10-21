@extends('layouts.app')

@section('titulo', $convocatoria->titulo)

@section('contenido')
    <div class="max-w-2xl mx-auto p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-bold mb-4">{{ $convocatoria->titulo }}</h2>
        <p class="mb-4">{{ $convocatoria->descripcion }}</p>
        <div class="mb-2 text-sm text-gray-500">
            Vigencia: {{ $convocatoria->fecha_inicio }} - {{ $convocatoria->fecha_fin }}
        </div>
        @if($convocatoria->archivo)
            <a href="{{ asset('storage/' . $convocatoria->archivo) }}" class="text-[#3fb175] underline" target="_blank">Ver archivo adjunto</a>
        @endif
        <div class="mt-6">
            <a href="{{ route('convocatorias.index') }}" class="text-gray-500 hover:text-[#3fb175]">&larr; Volver a convocatorias</a>
        </div>
    </div>
@endsection
