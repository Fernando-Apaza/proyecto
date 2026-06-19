<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Adopciones') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lato&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/flash_message.js', 'resources/js/code.js'])
</head>

<body class="font-sans antialiased min-h-screen
             bg-gray-50 dark:bg-gray-900
             flex flex-col
             transition-colors duration-300"
      id="top">

    <div>
    <!-- HEADER -->
    @include('layouts.header')

    <!-- NAV (Según el tipo de usuario) -->
    @auth
        @if(auth()->user()->tipo_usuario == 'admin')

            @include('layouts.nav-admin')

        @else

            @include('layouts.nav-user')

        @endif
    @endauth
    </div>
    <!-- MAIN -->
    <main class="flex-1
                 w-full
                 pt-36 sm:pt-40
                 pb-10
                 px-4 sm:px-6 lg:px-8">

        <div class="max-w-7xl mx-auto">

            <!-- FLASH MESSAGES -->
            @include('layouts.flash-messages')

            <!-- CONTENIDO DINÁMICO -->
            {{ $slot }}

        </div>

    </main>

    <!-- BOTÓN SCROLL TOP -->
    <x-scroll-to-top />

    <!-- FOOTER -->
    @include('layouts.footer')

</body>
</html>