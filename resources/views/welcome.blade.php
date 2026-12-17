<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'WebIG') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#121312] font-sans text-neutral-100 antialiased">
        <!-- Top bar -->
        <header class="border-b border-neutral-800 bg-[#1c1e1c]">
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                <a href="/" class="font-bold tracking-tight text-[#76b900]">
                    {{ config('app.name', 'WebIG') }}
                </a>

                <div class="flex items-center gap-5 text-sm">
                    <a href="/" class="text-neutral-400 transition hover:text-[#76b900]">Inicio</a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="text-neutral-400 transition hover:text-[#76b900]">Panel</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-full bg-neutral-800 px-4 py-2 text-xs font-medium text-neutral-100 transition hover:bg-neutral-700">
                                Cerrar sesión
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-neutral-400 transition hover:text-[#76b900]">Entrar</a>
                        <a href="{{ route('register') }}" class="text-neutral-400 transition hover:text-[#76b900]">Registrarse</a>
                    @endauth

                    <span class="hidden items-center gap-2 rounded-full border border-neutral-800 bg-neutral-950 px-3 py-1 font-mono text-[10px] uppercase tracking-widest text-neutral-400 lg:inline-flex">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#76b900]"></span>
                        cluster ok
                    </span>
                </div>
            </nav>
        </header>

        <div class="mx-auto flex w-full max-w-7xl flex-1">
            <!-- Sidebar -->
            <aside class="hidden w-56 shrink-0 border-r border-neutral-800 bg-[#1c1e1c] px-5 py-8 lg:block">
                <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-500">Docs / WebIG</p>

                <nav class="mt-5 space-y-1 text-sm">
                    <a href="/" class="block rounded-lg bg-neutral-800 px-3 py-2 font-medium text-[#76b900]">Inicio</a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-neutral-400 transition hover:bg-neutral-800 hover:text-[#76b900]">Panel</a>
                        <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-neutral-400 transition hover:bg-neutral-800 hover:text-[#76b900]">Perfil</a>
                    @else
                        <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 text-neutral-400 transition hover:bg-neutral-800 hover:text-[#76b900]">Entrar</a>
                        <a href="{{ route('register') }}" class="block rounded-lg px-3 py-2 text-neutral-400 transition hover:bg-neutral-800 hover:text-[#76b900]">Registrarse</a>
                    @endauth

                    <a href="/health" class="block rounded-lg px-3 py-2 text-neutral-400 transition hover:bg-neutral-800 hover:text-[#76b900]">/health</a>
                </nav>

                <div class="mt-8 rounded-lg border border-neutral-800 bg-neutral-950 p-3 font-mono text-[10px] leading-relaxed text-neutral-400">
                    <div class="text-[#76b900]">● CLUSTER / HEALTHY</div>
                    <div class="mt-1 text-neutral-500">region: local</div>
                </div>
            </aside>

            <!-- Content -->
            <main class="min-w-0 flex-1 px-6 py-10 lg:px-12 lg:py-14">
                <div class="mb-6 flex flex-wrap items-center gap-2 lg:hidden">
                    <a href="/" class="rounded-full bg-neutral-800 px-3 py-1.5 font-mono text-xs text-[#76b900]">Inicio</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full bg-neutral-800 px-3 py-1.5 font-mono text-xs text-neutral-300">Panel</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full bg-neutral-800 px-3 py-1.5 font-mono text-xs text-neutral-300">Entrar</a>
                    @endauth
                </div>

                <div class="max-w-3xl">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#76b900]">Visión general</p>

                    <h1 class="mt-4 text-3xl font-bold tracking-tight text-neutral-50 sm:text-4xl">
                        Una sola aplicación,<br>
                        <span class="text-[#76b900]">dos nodos, una misma sesión.</span>
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-neutral-400">
                        Regístrate o entra con tu usuario y abre el panel. El pie indica qué servidor respondió;
                        al recargar detrás del balanceador la sesión se mantiene sin importar el nodo.
                    </p>

                    <div class="mt-8 grid gap-3 sm:grid-cols-3">
                        <div class="border-l-4 border-[#76b900] bg-emerald-950/40 p-4">
                            <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-400">Nodo activo</p>
                            <p class="mt-2 font-mono text-sm font-semibold text-[#76b900]">
                                {{ config('app.server_name') ?: gethostname() }}
                            </p>
                        </div>

                        <div class="border-l-4 border-neutral-700 bg-neutral-900 p-4">
                            <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-400">Sesión</p>
                            <p class="mt-2 font-mono text-sm font-semibold text-neutral-100">database</p>
                        </div>

                        <div class="border-l-4 border-neutral-700 bg-neutral-900 p-4">
                            <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-400">/health</p>
                            <p class="mt-2 font-mono text-sm font-semibold text-[#76b900]">200 · text/plain</p>
                        </div>
                    </div>

                    <div class="mt-9 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-lg bg-[#68a600] px-5 py-2.5 text-sm font-semibold text-neutral-950 transition hover:bg-[#76b900]">
                                Ir al panel
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg bg-[#68a600] px-5 py-2.5 text-sm font-semibold text-neutral-950 transition hover:bg-[#76b900]">
                                Crear cuenta
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded-full bg-neutral-800 px-5 py-2.5 text-sm font-medium text-neutral-100 transition hover:bg-neutral-700">
                                Iniciar sesión
                            </a>
                        @endauth
                    </div>
                </div>
            </main>
        </div>

        <x-server-footer />
    </body>
</html>
