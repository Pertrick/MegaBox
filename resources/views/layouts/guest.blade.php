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
    <body class="font-sans nb-grain bg-darkmode text-grey antialiased overflow-x-hidden min-h-screen relative z-[1]">
        <div class="min-h-screen grid lg:grid-cols-[minmax(0,1fr)_minmax(0,26rem)] xl:grid-cols-[minmax(0,1.1fr)_minmax(0,28rem)]">
            <div class="hidden lg:flex flex-col justify-between p-10 xl:p-14 bg-nb-mesh border-r border-white/5 relative overflow-hidden">
                <div class="pointer-events-none absolute inset-0 opacity-90" aria-hidden="true">
                    <div class="nb-aurora-blob absolute w-[28rem] h-[28rem] -top-24 -left-16 bg-primary/25 animate-nb-gradient"></div>
                    <div class="nb-aurora-blob absolute w-[32rem] h-[32rem] bottom-0 right-0 bg-secondary/20 animate-nb-gradient" style="animation-delay: -5s"></div>
                </div>
                <div class="relative z-10">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                        <img src="{{ asset('images/northbeam-mark.svg') }}" alt="" class="h-10 w-10" width="40" height="40">
                        <span class="font-display text-2xl font-semibold text-white tracking-tight">{{ config('app.name') }}</span>
                    </a>
                    <p class="mt-10 max-w-md text-muted text-sm leading-relaxed">
                        Infrastructure-grade bulk airtime and data. CSV in, fulfilment out — with transparent pricing across every major network.
                    </p>
                </div>
                <div class="relative z-10 grid grid-cols-2 gap-4 max-w-md">
                    <div class="rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3">
                        <p class="text-lg font-semibold text-primary font-display">CSV</p>
                        <p class="text-xs text-muted">Bulk upload</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/[0.03] px-4 py-3">
                        <p class="text-lg font-semibold text-secondary font-display">Live</p>
                        <p class="text-xs text-muted">Status URLs</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-center px-4 py-12 lg:py-10 relative">
                <div class="pointer-events-none absolute inset-0 lg:hidden bg-nb-mesh opacity-60" aria-hidden="true"></div>
                <a href="{{ url('/') }}" class="absolute top-6 right-6 z-20 text-muted hover:text-grey transition rounded-lg p-2 hover:bg-white/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" aria-label="{{ __('Back to home') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
                <div class="relative w-full max-w-md z-10">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
