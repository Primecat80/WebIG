@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-lg border border-neutral-800 bg-neutral-950 text-sm text-neutral-100 placeholder-neutral-500 shadow-sm transition focus:border-[#76b900] focus:ring-2 focus:ring-[#76b900] focus:ring-offset-[#121312]']) }}>
