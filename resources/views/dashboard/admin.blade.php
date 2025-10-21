@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Panel Administrativo</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <a href="{{ route('universidades.index') }}" class="block p-6 bg-white rounded shadow hover:bg-gray-100 transition">Universidades</a>
        <a href="{{ route('convocatorias.index') }}" class="block p-6 bg-white rounded shadow hover:bg-gray-100 transition">Convocatorias</a>
        <a href="{{ route('eventos.index') }}" class="block p-6 bg-white rounded shadow hover:bg-gray-100 transition">Eventos</a>
        <a href="{{ route('grupos.index') }}" class="block p-6 bg-white rounded shadow hover:bg-gray-100 transition">Grupos de Trabajo</a>
        <a href="{{ route('proyectos.index') }}" class="block p-6 bg-white rounded shadow hover:bg-gray-100 transition">Proyectos</a>
        <a href="{{ route('users.index') }}" class="block p-6 bg-white rounded shadow hover:bg-gray-100 transition">Usuarios</a>
    </div>
    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-100 p-4 rounded shadow">
            <div class="text-lg font-semibold">Universidades</div>
            <div class="text-3xl">{{ $universidades }}</div>
        </div>
        <div class="bg-green-100 p-4 rounded shadow">
            <div class="text-lg font-semibold">Convocatorias</div>
            <div class="text-3xl">{{ $convocatorias }}</div>
        </div>
        <div class="bg-yellow-100 p-4 rounded shadow">
            <div class="text-lg font-semibold">Eventos</div>
            <div class="text-3xl">{{ $eventos }}</div>
        </div>
        <div class="bg-purple-100 p-4 rounded shadow">
            <div class="text-lg font-semibold">Grupos de Trabajo</div>
            <div class="text-3xl">{{ $grupos }}</div>
        </div>
        <div class="bg-pink-100 p-4 rounded shadow">
            <div class="text-lg font-semibold">Proyectos</div>
            <div class="text-3xl">{{ $proyectos }}</div>
        </div>
        <div class="bg-gray-100 p-4 rounded shadow">
            <div class="text-lg font-semibold">Usuarios</div>
            <div class="text-3xl">{{ $usuarios }}</div>
        </div>
    </div>
</div>
@endsection
