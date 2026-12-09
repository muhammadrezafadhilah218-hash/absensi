@props(['active'])

@php
$classes = ($active ?? false)
            ? 'glassy-nav-pill glassy-nav-pill-active'
            : 'glassy-nav-pill glassy-nav-pill-idle';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
