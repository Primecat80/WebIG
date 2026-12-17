<x-guest-layout>
    <p class="mb-6 font-mono text-xs uppercase tracking-[0.2em] text-[#76b900]">auth / login</p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-2 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="mt-2 block w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-neutral-700 bg-neutral-950 text-[#76b900] shadow-sm focus:ring-[#76b900] focus:ring-offset-[#121312]" name="remember">
                <span class="ms-2 text-sm text-neutral-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a class="rounded-md text-sm text-[#76b900] underline-offset-4 hover:text-lime-400 hover:underline focus:outline-none focus:ring-2 focus:ring-[#76b900] focus:ring-offset-2 focus:ring-offset-[#121312]" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    @if (Route::has('register'))
        <p class="mt-6 text-center text-sm text-neutral-400">
            {{ __("Don't have an account?") }}
            <a href="{{ route('register') }}" class="font-medium text-[#76b900] underline-offset-4 hover:text-lime-400 hover:underline focus:outline-none focus:ring-2 focus:ring-[#76b900] focus:ring-offset-2 focus:ring-offset-[#1c1e1c]">
                {{ __('Regístrate') }}
            </a>
        </p>
    @endif
</x-guest-layout>
