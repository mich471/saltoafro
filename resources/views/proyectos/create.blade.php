@extends('layouts.app')

@section('titulo', 'Publicar Proyecto')

@section('contenido')
    <div class="max-w-2xl mx-auto p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-bold mb-4">Publicar Nuevo Proyecto</h2>
        <form method="POST" action="{{ route('proyectos.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block font-semibold mb-1" for="titulo">Título</label>
                <input type="text" name="titulo" id="titulo" class="w-full border rounded p-2" value="{{ old('titulo') }}" required>
                @error('titulo')<div class="text-red-500 text-xs">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="block font-semibold mb-1" for="descripcion">Descripción</label>
                <textarea name="descripcion" id="descripcion" class="w-full border rounded p-2" required>{{ old('descripcion') }}</textarea>
                @error('descripcion')<div class="text-red-500 text-xs">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="block font-semibold mb-1" for="grupo_trabajo_id">Grupo de Trabajo (opcional)</label>
                <select name="grupo_trabajo_id" id="grupo_trabajo_id" class="w-full border rounded p-2">
                    <option value="">Sin grupo</option>
                    @foreach($grupos as $grupo)
                        <option value="{{ $grupo->id }}" @selected(old('grupo_trabajo_id') == $grupo->id)>{{ $grupo->nombre }}</option>
                    @endforeach
                </select>
                @error('grupo_trabajo_id')<div class="text-red-500 text-xs">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="block font-semibold mb-1" for="archivo">Archivo adjunto (opcional)</label>
                <input type="file" name="archivo" id="archivo" class="w-full">
                @error('archivo')<div class="text-red-500 text-xs">{{ $message }}</div>@enderror
            </div>
            <x-primary-button class="w-full justify-center">Publicar Proyecto</x-primary-button>
        </form>
    </div>
@endsection
