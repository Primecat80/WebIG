@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'border-l-4 border-[#76b900] bg-emerald-950/40 px-3 py-2 text-sm font-medium text-[#76b900]']) }}>
        {{ $status }}
    </div>
@endif
