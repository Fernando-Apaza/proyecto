<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lato&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/login.js', 'resources/js/flash_message.js'])
</head>

<body
    class="font-sans antialiased min-h-screen flex flex-col
           bg-sky-50 dark:bg-gray-900
           transition-colors duration-300"
    id="top"
>

    <!-- HEADER -->
    @include('layouts.header')

    <!-- MAIN -->
    <main
        class="flex-1
               pt-24 sm:pt-28
               pb-10 sm:pb-14
               px-4 sm:px-6 lg:px-8"
    >

        <div
            class="w-full max-w-4xl mx-auto
                   bg-white dark:bg-gray-800
                   border border-sky-100 dark:border-gray-700
                   shadow-lg
                   rounded-2xl sm:rounded-3xl
                   overflow-hidden"
        >

            <!-- FLASH MESSAGES -->
            @include('layouts.flash-messages')

            <!-- CONTENIDO -->
            {{ $slot }}

        </div>

    </main>

    <!-- BOTÓN SUBIR -->
    <x-scroll-to-top />

    <!-- FOOTER -->
    @include('layouts.footer')

</body>
</html>