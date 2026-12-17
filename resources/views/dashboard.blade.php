<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center gap-3">
            <h2 class="font-semibold text-xl text-neutral-100 leading-tight">
                {{ __('Panel') }}
            </h2>
            <span class="rounded-full border border-neutral-800 bg-neutral-950 px-2.5 py-0.5 font-mono text-[10px] uppercase tracking-widest text-[#76b900]">
                /panel
            </span>
        </div>
    </x-slot>

    @php
        $articles = [
            [
                'category' => 'Reseñas',
                'title' => 'Halo 2 en 2026: por qué su campaña sigue marcando el estándar',
                'excerpt' => 'Un repaso al ritmo, al diseño de encuentros y a la sensación de peso que hizo de esta secuela un referente del FPS en consola.',
                'date' => '12 dic 2026',
                'read' => '6 min',
            ],
            [
                'category' => 'Retro / Clásicos',
                'title' => 'Fable: el RPG que convirtió cada decisión en una anécdota',
                'excerpt' => 'Albion sigue siendo un ejemplo de cómo el humor y la fantasía pueden convivir con sistemas simples pero memorables.',
                'date' => '10 dic 2026',
                'read' => '5 min',
            ],
            [
                'category' => 'Modding',
                'title' => 'Mods esenciales para volver a jugar clásicos con respeto',
                'excerpt' => 'Texturas limpias, fixes de cámara y mejoras de calidad de vida que modernizan sin borrar la identidad original.',
                'date' => '08 dic 2026',
                'read' => '7 min',
            ],
            [
                'category' => 'Hardware',
                'title' => 'Conservar hardware original: guía básica para coleccionistas',
                'excerpt' => 'Almacenamiento, limpieza y fuentes de poder: pequeños hábitos que alargan la vida de consolas y mandos clásicos.',
                'date' => '05 dic 2026',
                'read' => '4 min',
            ],
            [
                'category' => 'Preservación',
                'title' => 'Emulación y preservación: jugar historia sin perder contexto',
                'excerpt' => 'Por qué documentar versiones, parches y configuraciones es tan importante como ejecutar el juego en sí.',
                'date' => '02 dic 2026',
                'read' => '8 min',
            ],
            [
                'category' => 'Retro / Clásicos',
                'title' => 'DOOM y Quake: la velocidad que definió el FPS retro',
                'excerpt' => 'Dos clásicos que siguen enseñando diseño de niveles, lectura de espacio y dominio del movimiento.',
                'date' => '29 nov 2026',
                'read' => '5 min',
            ],
        ];
    @endphp

    <div class="py-10 lg:py-12">
        <div class="mx-auto flex max-w-7xl gap-8 px-4 sm:px-6 lg:px-8">
            <!-- Sidebar -->
            <aside class="hidden w-60 shrink-0 lg:block">
                <div class="border border-neutral-800 bg-[#1c1e1c] px-5 py-6">
                    <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-500">Secciones</p>

                    <nav class="mt-4 space-y-1 text-sm">
                        <a href="{{ route('dashboard') }}" class="block rounded-lg bg-neutral-800 px-3 py-2 font-medium text-[#76b900]">Todos</a>
                        <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-neutral-400 transition hover:bg-neutral-800 hover:text-[#76b900]">Reseñas</a>
                        <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-neutral-400 transition hover:bg-neutral-800 hover:text-[#76b900]">Retro / Clásicos</a>
                        <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-neutral-400 transition hover:bg-neutral-800 hover:text-[#76b900]">Modding</a>
                        <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-neutral-400 transition hover:bg-neutral-800 hover:text-[#76b900]">Hardware</a>
                    </nav>
                </div>

                <div class="mt-6 border border-neutral-800 bg-[#1c1e1c] p-5">
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-[#76b900]"></span>
                        <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-500">Estado del nodo</p>
                    </div>
                    <p class="mt-4 font-mono text-sm font-semibold text-[#76b900]">{{ config('app.server_name') ?: gethostname() }}</p>
                    <p class="mt-1 font-mono text-[11px] text-neutral-500">SERVER_NAME / gethostname()</p>

                    <div class="mt-4 border-t border-neutral-800 pt-4 font-mono text-[11px] leading-relaxed text-neutral-400">
                        <p>Sesión: <span class="text-neutral-100">database</span></p>
                        <p class="mt-1">Caché: <span class="text-neutral-100">database</span></p>
                        <p class="mt-2 text-neutral-500">Activo en Pg1 / Pg2.</p>
                    </div>
                </div>
            </aside>

            <!-- Content -->
            <main class="min-w-0 flex-1">
                <div class="mb-5 flex flex-wrap gap-2 lg:hidden">
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-neutral-800 px-3 py-1.5 font-mono text-xs text-[#76b900]">Todos</a>
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-neutral-800 px-3 py-1.5 font-mono text-xs text-neutral-300">Reseñas</a>
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-neutral-800 px-3 py-1.5 font-mono text-xs text-neutral-300">Retro / Clásicos</a>
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-neutral-800 px-3 py-1.5 font-mono text-xs text-neutral-300">Modding</a>
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-neutral-800 px-3 py-1.5 font-mono text-xs text-neutral-300">Hardware</a>
                </div>

                <section class="overflow-hidden rounded-2xl border border-neutral-800 bg-[#1c1e1c] shadow-2xl shadow-black/40">
                    <div class="grid lg:grid-cols-[1.2fr_0.8fr]">
                        <div class="border-b border-neutral-800 bg-neutral-950/50 p-8 lg:border-b-0 lg:border-r lg:p-10">
                            <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#76b900]">Artículo destacado</p>
                            <p class="mt-5 font-mono text-xs text-[#76b900]">Preservación · Emulación</p>
                            <h1 class="mt-4 max-w-2xl text-3xl font-bold tracking-tight text-neutral-50 sm:text-4xl">
                                El valor de preservar los clásicos: jugar no debería depender de un disco perdido
                            </h1>
                            <p class="mt-5 max-w-2xl text-base leading-relaxed text-neutral-400">
                                La preservación de videojuegos no es solo nostalgia: es acceso, documentación y cultura.
                                Entre emuladores, mods responsables y comunidades técnicas, los clásicos siguen vivos
                                para nuevas generaciones.
                            </p>
                            <div class="mt-8 flex flex-wrap items-center gap-4 font-mono text-xs text-neutral-500">
                                <span>Por Redacción WebIG</span>
                                <span class="h-1 w-1 rounded-full bg-neutral-700"></span>
                                <span>16 dic 2026</span>
                                <span class="h-1 w-1 rounded-full bg-neutral-700"></span>
                                <span>8 min de lectura</span>
                            </div>
                        </div>

                        <div class="p-8 lg:p-10">
                            <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-500">En portada</p>
                            <div class="mt-5 space-y-5">
                                <div class="border-l-4 border-[#76b900] bg-neutral-950/60 p-4">
                                    <p class="font-mono text-[10px] uppercase tracking-widest text-[#76b900]">Modding</p>
                                    <p class="mt-2 text-sm font-semibold text-neutral-100">Restaurar un clásico sin cambiar su alma</p>
                                    <p class="mt-2 text-sm leading-relaxed text-neutral-400">Parches comunitarios que arreglan bugs y mejoran compatibilidad manteniendo la experiencia original.</p>
                                </div>
                                <div class="border-l-4 border-neutral-700 bg-neutral-950/40 p-4">
                                    <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-400">FPS retro</p>
                                    <p class="mt-2 text-sm font-semibold text-neutral-100">Mapas que enseñan a leer el combate</p>
                                    <p class="mt-2 text-sm leading-relaxed text-neutral-400">Del laberinto al arena: cómo el diseño clásico definió la velocidad.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mt-8">
                    <div class="flex items-end justify-between gap-4 border-b border-neutral-800 pb-4">
                        <div>
                            <p class="font-mono text-xs uppercase tracking-[0.2em] text-[#76b900]">Últimos artículos</p>
                            <h2 class="mt-2 text-xl font-semibold text-neutral-100">Videojuegos, clásicos y cultura técnica</h2>
                        </div>
                        <p class="hidden font-mono text-xs text-neutral-500 sm:block">{{ count($articles) }} artículos</p>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($articles as $article)
                            <article class="group rounded-2xl border border-neutral-800 bg-[#1c1e1c] p-5 transition hover:border-[#76b900]">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="rounded-full border border-neutral-800 bg-neutral-950 px-2.5 py-1 font-mono text-[10px] uppercase tracking-widest text-neutral-400">
                                        {{ $article['category'] }}
                                    </span>
                                    <span class="font-mono text-[10px] text-neutral-500">{{ $article['read'] }}</span>
                                </div>

                                <h3 class="mt-4 text-base font-semibold leading-snug text-neutral-100 transition group-hover:text-[#76b900]">
                                    {{ $article['title'] }}
                                </h3>
                                <p class="mt-3 text-sm leading-relaxed text-neutral-400">
                                    {{ $article['excerpt'] }}
                                </p>

                                <div class="mt-5 flex items-center justify-between border-t border-neutral-800 pt-4 font-mono text-[10px] uppercase tracking-widest text-neutral-500">
                                    <span>{{ $article['date'] }}</span>
                                    <span class="text-[#76b900]">Leer</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section class="mt-8 border border-neutral-800 bg-[#1c1e1c] p-5 lg:hidden">
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-[#76b900]"></span>
                        <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-500">Estado del nodo</p>
                    </div>
                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-500">Nodo activo</p>
                            <p class="mt-2 font-mono text-sm font-semibold text-[#76b900]">{{ config('app.server_name') ?: gethostname() }}</p>
                        </div>
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-500">Sesión</p>
                            <p class="mt-2 font-mono text-sm text-neutral-100">database</p>
                        </div>
                        <div>
                            <p class="font-mono text-[10px] uppercase tracking-widest text-neutral-500">Estado</p>
                            <p class="mt-2 font-mono text-sm text-neutral-100">activo en Pg1 / Pg2</p>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
