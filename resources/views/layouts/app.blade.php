<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Salto Afro - @yield('titulo')</title>
        @stack('styles')
        @vite('resources/css/app.css')
        @vite('resources/js/app.js')
        {{-- @livewireStyles --- agrega los estilos --}}
    </head>
    <body>
        <header class="p-5 border-b bg-[#3fb175] shadow">
            <div class="container mx-auto flex justify-between items-center">
                <!-- Espacio vacío para empujar el menú al centro -->
                <div class="flex-1"></div>
            
                <!-- Menú principal centrado -->
                <nav class="flex gap-10 items-center justify-center flex-1">
                    <a class="font-bold uppercase text-white text-sm" href="#">Nosotros</a>
                    <a href="{{ route('universidades.index') }}" class="font-bold uppercase text-white text-sm">Universidades</a>
                    <a href="{{ route('convocatorias.index') }}" class="font-bold uppercase text-white text-sm">Convocatorias</a>
                    <a href="{{ route('eventos.index') }}" class="font-bold uppercase text-white text-sm">Eventos</a>
                    <a href="{{ route('proyectos.index') }}" class="font-bold uppercase text-white text-sm">Blog</a>
                </nav>
            
                <!-- Enlaces alineados a la derecha -->
                <nav class="flex gap-2 items-center flex-1 justify-end">
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="font-bold uppercase text-white text-sm">Cerrar sesión</button>
                        </form>
                    @else
                        {{-- No mostrar enlaces de login ni registro para usuarios no autenticados --}}
                    @endauth
                </nav>
            </div>
            
            
        </header>
        <main class="container mx-auto mt-10">
            <h2 class="font-black text-center text-3xl mb-10">
                @yield('titulo')
            </h2>
                @yield('contenido')

        </main>
        <footer class="mt-10 text-center p-5 text-gray-500 font-bold">
            SaltoAfro todos los derechos reservados {{now()->year}}
        </footer>

        
        {{-- @livewireScriptsAgrega el javascripts --}}
    </body>

</html>