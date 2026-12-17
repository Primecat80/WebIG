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
    <body class="min-h-screen bg-[#121312] font-sans text-neutral-100 antialiased">
        <div class="flex min-h-screen flex-col bg-[#121312]">
            <!-- Top bar -->
            <header class="border-b border-neutral-800 bg-[#1c1e1c]">
                <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                    <a href="/" class="font-bold tracking-tight text-[#76b900]">
                        {{ config('app.name', 'WebIG') }}
                    </a>

                    <div class="flex items-center gap-5 text-sm">
                        <a href="/" class="text-neutral-400 transition hover:text-[#76b900]">Inicio</a>

                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="text-neutral-400 transition hover:text-[#76b900]">Entrar</a>
                        @endif

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-neutral-400 transition hover:text-[#76b900]">Registrarse</a>
                        @endif

                        <span class="hidden items-center gap-2 rounded-full border border-neutral-800 bg-neutral-950 px-3 py-1 font-mono text-[10px] uppercase tracking-widest text-neutral-400 sm:inline-flex">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#76b900]"></span>
                            cluster ok
                        </span>
                    </div>
                </nav>
            </header>

            <div class="flex flex-1 flex-col items-center justify-center px-4 py-10">
                <div class="w-full max-w-md rounded-2xl border border-neutral-800 bg-[#1c1e1c] p-6 shadow-2xl shadow-black/50 sm:p-8">
                    {{ $slot }}
                </div>

                <x-server-footer class="mt-8 w-full max-w-md border-0 bg-transparent" />
            </div>
        </div>
    </body>
</html>
