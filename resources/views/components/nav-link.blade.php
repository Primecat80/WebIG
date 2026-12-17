@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#76b900] text-sm font-medium leading-5 text-[#76b900] focus:outline-none focus:border-[#76b900] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-neutral-400 hover:text-[#76b900] hover:border-neutral-700 focus:outline-none focus:text-[#76b900] focus:border-neutral-700 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
