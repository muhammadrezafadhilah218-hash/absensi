@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'glassy-alert-success']) }}>
        {{ $status }}
    </div>
@endif
