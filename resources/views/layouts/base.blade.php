<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'CashTrackr') }} - @yield('title')</title>

        

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body>

        <header class="bg-purple-950 py-5">
            <div class="max-w-6xl mx-auto flex flex-col lg:flex-row items-center lg:justify-between">
                <div class="w-64">

                    {{-- se usa {{}} para traer la imagen--}}
                    <img src="{{ asset('img/logo.svg') }}" alt="Logo CashTrackr" class="w-full block"/>

                </div>
                <nav class="flex flex-col lg:flex-row items-center gap-4">

                    @auth
                        <p class="text-white text-xl">Hola: {{ auth()->user()->name }}</p>
                    @endauth
                    @if(Route::has('login'))

                        <a href="{{ route('login') }}"
                        class="text-white font-bold uppercase p-2"
                        >Iniciar Sesión</a>

                        <a href="{{ route('register') }}"
                        class="font-bold uppercase border-2 border-amber-500 py-2 text-amber-500"
                        >Registrarse</a>
                    
                    @endif
                </nav>
            </div>
        </header>
        {{-- se usa @yield para inyectar codigo en la vista principal @yield('contents') --}}
        @yield('contents')
        
    </body>
</html>