<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name') }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('images/northbeam-mark.svg') }}">
        <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('images/northbeam-mark.svg') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans nb-grain antialiased bg-darkmode text-grey overflow-x-hidden relative z-[1]">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <header class="border-b border-white/5 bg-surface/80 backdrop-blur-xl">
                <div class="max-w-screen-xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>

            <main class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative z-[1]">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
