<button {{ $attributes->merge(['type' => 'submit', 'class' => 'glassy-btn-primary text-xs uppercase tracking-wider']) }}>
    {{ $slot }}
</button>
