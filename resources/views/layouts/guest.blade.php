<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="flex h-screen">
            <!-- Left Side -->
            <div class="w-1/2 bg-cover bg-center flex items-center justify-center text-white"
                style="background-image: url('/images/image.png');">
                <div class="bg-black bg-opacity-40 p-6 rounded text-center">
                    <h1 class="text-5xl font-bold">
                        Welcome to Student System
                    </h1>
                    <h1 class="mt-2 text-2xl">
                        Where logging in is easier than passing finals.
                    </h1>
                </div>
            </div>


            <!-- Right Side -->
            <div class="w-1/2 flex items-center justify-center bg-gray-100">
                <div class="w-3/4 bg-white p-8 rounded shadow">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
