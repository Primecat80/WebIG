<x-guest-layout>
    <p class="mb-6 font-mono text-xs uppercase tracking-[0.2em] text-[#76b900]">auth / verify</p>

    <div class="mb-4 text-sm text-neutral-400">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 border-l-4 border-[#76b900] bg-emerald-950/40 px-3 py-2 text-sm font-medium text-[#76b900]">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="rounded-md text-sm text-neutral-400 underline-offset-4 hover:text-[#76b900] hover:underline focus:outline-none focus:ring-2 focus:ring-[#76b900] focus:ring-offset-2 focus:ring-offset-[#121312]">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
