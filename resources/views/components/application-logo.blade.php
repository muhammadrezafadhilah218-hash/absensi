<style>
    @keyframes logo-float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-3px); }
    }
    @keyframes clock-spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    @keyframes dot-pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.35); opacity: 0.65; }
    }

    .logo-float {
        animation: logo-float 3.2s ease-in-out infinite;
    }
    .clock-hand-minute {
        transform-origin: 24px 24px;
        animation: clock-spin 8s linear infinite;
    }
    .dot-pulse {
        transform-origin: 35px 13px;
        animation: dot-pulse 1.8s ease-in-out infinite;
    }
</style>

<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => 'logo-float']) }}>
    <defs>
        <linearGradient id="glassyLogoGrad" x1="6" y1="4" x2="42" y2="44" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#0EA5E9"/>
            <stop offset="55%" stop-color="#6366F1"/>
            <stop offset="100%" stop-color="#10B981"/>
        </linearGradient>
    </defs>
    <rect x="4" y="4" width="40" height="40" rx="12" fill="url(#glassyLogoGrad)" fill-opacity="0.16" stroke="url(#glassyLogoGrad)" stroke-width="2.5"/>
    <circle cx="24" cy="24" r="11" stroke="url(#glassyLogoGrad)" stroke-width="2.5"/>
    <!-- Jarum jam bergerak -->
    <path class="clock-hand-minute" d="M24 17V24L28.5 26.5" stroke="url(#glassyLogoGrad)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
    <!-- Titik hijau berdenyut -->
    <circle class="dot-pulse" cx="35" cy="13" r="3" fill="#10B981"/>
</svg>