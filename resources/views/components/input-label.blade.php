@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-mono text-xs font-medium uppercase tracking-wider text-neutral-400']) }}>
    {{ $value ?? $slot }}
</label>
