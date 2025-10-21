@extends('layouts.app')

@section('titulo', 'Mis Calificaciones')

@section('contenido')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Mis Calificaciones</h1>
    @if(isset($calificaciones) && count($calificaciones) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white rounded shadow">
                <thead>
                    <tr>
                        <th class="px-4 py-2">Proyecto</th>
                        <th class="px-4 py-2">Calificación</th>
                        <th class="px-4 py-2">Comentario</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($calificaciones as $calificacion)
                        <tr>
                            <td class="border px-4 py-2">{{ $calificacion->proyecto->titulo ?? '-' }}</td>
                            <td class="border px-4 py-2">{{ $calificacion->valor ?? '-' }}</td>
                            <td class="border px-4 py-2">{{ $calificacion->comentario ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-gray-600">No tienes calificaciones registradas.</p>
    @endif
</div>
@endsection
