<nav x-data="{ open: false }" class="border-b border-neutral-800 bg-[#1c1e1c]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="font-bold tracking-tight text-[#76b900]">
                    {{ config('app.name', 'WebIG') }}
                </a>

                <div class="hidden items-center gap-6 sm:flex">
                    <x-nav-link href="/" :active="request()->is('/')">
                        {{ __('Inicio') }}
                    </x-nav-link>
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Panel') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden items-center gap-2 rounded-full border border-neutral-800 bg-neutral-950 px-3 py-1 font-mono text-[10px] uppercase tracking-widest text-neutral-400 lg:inline-flex">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#76b900]"></span>
                    cluster ok
                </span>

                <!-- Settings Dropdown -->
                <div class="hidden sm:flex sm:items-center">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 rounded-full bg-neutral-800 px-4 py-2 text-sm font-medium text-neutral-100 transition hover:bg-neutral-700 focus:outline-none focus:ring-2 focus:ring-[#76b900]">
                                <span>{{ Auth::user()->name }}</span>
                                <span class="hidden font-mono text-[10px] font-normal text-neutral-500 xl:inline">{{ Auth::user()->email }}</span>

                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link href="/">
                                {{ __('Inicio') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('dashboard')">
                                {{ __('Panel') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Perfil') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf

                    <button type="submit" class="inline-flex items-center rounded-full bg-neutral-800 px-4 py-2 text-xs font-medium text-neutral-100 transition hover:bg-neutral-700 focus:outline-none focus:ring-2 focus:ring-[#76b900] focus:ring-offset-2 focus:ring-offset-[#1c1e1c]">
                        {{ __('Cerrar sesión') }}
                    </button>
                </form>

                <!-- Hamburger -->
                <div class="-me-2 flex items-center sm:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center rounded-full p-2 text-neutral-400 transition hover:bg-neutral-800 hover:text-[#76b900] focus:outline-none focus:ring-2 focus:ring-[#76b900]">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-neutral-800 bg-neutral-900 sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="/" :active="request()->is('/')">
                {{ __('Inicio') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Panel') }}
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-neutral-800">
            <div class="px-4">
                <div class="font-medium text-base text-neutral-100">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-neutral-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Perfil') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="w-full rounded-full bg-neutral-800 px-4 py-2 text-start text-sm font-medium text-neutral-100 transition hover:bg-neutral-700 focus:outline-none focus:ring-2 focus:ring-[#76b900]">
                        {{ __('Cerrar sesión') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
