@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center min-h-[44px] w-full px-3.5 py-2.5 rounded-xl text-start text-sm font-semibold text-sky-800 bg-sky-500/15 border border-sky-400/30 transition duration-150 ease-in-out'
            : 'flex items-center min-h-[44px] w-full px-3.5 py-2.5 rounded-xl text-start text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-white/60 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
