<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-lg bg-[#68a600] px-4 py-2.5 text-sm font-semibold text-neutral-950 transition hover:bg-[#76b900] focus:outline-none focus:ring-2 focus:ring-[#76b900] focus:ring-offset-2 focus:ring-offset-[#121312]']) }}>
    {{ $slot }}
</button>
