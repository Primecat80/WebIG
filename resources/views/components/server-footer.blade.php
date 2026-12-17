@php
    $serverName = config('app.server_name') ?: gethostname();
@endphp

<footer {{ $attributes->merge(['class' => 'border-t border-neutral-800 bg-[#121312] py-4 text-center font-mono text-xs text-neutral-400']) }}>
    <span class="inline-flex items-center gap-2">
        <span class="h-1.5 w-1.5 rounded-full bg-[#76b900]"></span>
        Respondido por
        <span class="font-semibold text-neutral-100">{{ $serverName ?: 'servidor-desconocido' }}</span>
    </span>
</footer>
