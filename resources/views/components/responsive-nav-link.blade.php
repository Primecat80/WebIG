@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#76b900] text-start text-base font-medium text-[#76b900] bg-neutral-950 focus:outline-none focus:text-[#76b900] focus:bg-neutral-950 focus:border-[#76b900] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-neutral-400 hover:text-[#76b900] hover:bg-neutral-950 hover:border-neutral-700 focus:outline-none focus:text-[#76b900] focus:bg-neutral-950 focus:border-neutral-700 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
