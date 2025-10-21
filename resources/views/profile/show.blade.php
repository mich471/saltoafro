@extends('layouts.app')

@section('titulo', 'Mi Perfil')

@section('contenido')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Mi Perfil</h1>
    <div class="bg-white rounded-lg shadow p-6 max-w-lg mx-auto">
        <div class="mb-4">
            <span class="font-semibold">Nombre:</span>
            <span>{{ $user->name }}</span>
        </div>
        <div class="mb-4">
            <span class="font-semibold">Email:</span>
            <span>{{ $user->email }}</span>
        </div>
        @if(isset($user->username))
        <div class="mb-4">
            <span class="font-semibold">Usuario:</span>
            <span>{{ $user->username }}</span>
        </div>
        @endif
        <div class="mb-4">
            <span class="font-semibold">Rol:</span>
            <span>{{ $user->role ?? 'Estudiante' }}</span>
        </div>
        <a href="{{ route('profile.edit') }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Editar Perfil</a>
    </div>
</div>
@endsection
