@extends('layouts.app')

@section('titulo')
Panel de Estudiante
@endsection

@section('contenido')
<div class="container mx-auto py-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <a href="{{ route('proyectos.mis') }}" class="block p-6 bg-white rounded shadow hover:bg-gray-100 transition">Mis Proyectos</a>
        <a href="{{ route('grupos.mis') }}" class="block p-6 bg-white rounded shadow hover:bg-gray-100 transition">Mis Grupos</a>
        <a href="{{ route('profile.show') }}" class="block p-6 bg-white rounded shadow hover:bg-gray-100 transition">Mi Perfil</a>
        <a href="{{ route('calificaciones.mis') }}" class="block p-6 bg-white rounded shadow hover:bg-gray-100 transition">Mis Calificaciones</a>
    </div>
    <div class="mt-10">
        <h2 class="text-xl font-semibold mb-4">Resumen de Actividad</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-blue-100 rounded p-4 text-center">
                <div class="text-3xl font-bold">{{ $proyectos }}</div>
                <div class="text-gray-700">Proyectos</div>
            </div>
            <div class="bg-green-100 rounded p-4 text-center">
                <div class="text-3xl font-bold">{{ $grupos }}</div>
                <div class="text-gray-700">Grupos</div>
            </div>
            <div class="bg-yellow-100 rounded p-4 text-center">
                <div class="text-3xl font-bold">{{ $calificaciones }}</div>
                <div class="text-gray-700">Calificaciones</div>
            </div>
        </div>
        <div class="mt-6 text-center">
            <span class="font-semibold">Bienvenido,</span> {{ $user->name }}
        </div>
    </div>
</div>
@endsection
