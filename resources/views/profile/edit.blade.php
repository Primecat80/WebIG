<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center gap-3">
            <h2 class="font-semibold text-xl text-neutral-100 leading-tight">
                {{ __('Profile') }}
            </h2>
            <span class="rounded-full border border-neutral-800 bg-neutral-950 px-2.5 py-0.5 font-mono text-[10px] uppercase tracking-widest text-[#76b900]">
                /profile
            </span>
        </div>
    </x-slot>

    <div class="py-10 lg:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 rounded-2xl border border-neutral-800 bg-[#1c1e1c] shadow-xl shadow-black/30">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 rounded-2xl border border-neutral-800 bg-[#1c1e1c] shadow-xl shadow-black/30">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 rounded-2xl border border-neutral-800 bg-[#1c1e1c] shadow-xl shadow-black/30">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
