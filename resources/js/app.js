import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Easing function for crisp Glassy v24 numeric count-ups.
 */
function easeOutExpo(t) {
    return t === 1 ? 1 : 1 - Math.pow(2, -10 * t);
}

/**
 * Animate a single element from 0 (or start) to its data-target value.
 */
function animateCountUp(el) {
    const rawTarget = el.dataset.target;
    if (rawTarget === undefined || rawTarget === null || rawTarget === '') {
        return;
    }

    const target = Number(rawTarget);
    if (Number.isNaN(target)) {
        return;
    }

    const prefix = el.dataset.prefix || '';
    const suffix = el.dataset.suffix || '';
    const decimals = Number(el.dataset.decimals || 0);
    const duration = Number(el.dataset.duration || 1150);

    if (el._countupRaf) {
        cancelAnimationFrame(el._countupRaf);
    }

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || duration <= 0) {
        el.textContent = `${prefix}${target.toLocaleString('id-ID', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        })}${suffix}`;
        return;
    }

    const startTime = performance.now();

    function frame(now) {
        const elapsed = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const eased = easeOutExpo(progress);
        const current = target * eased;

        const formatted = decimals > 0
            ? current.toLocaleString('id-ID', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals,
            })
            : Math.round(current).toLocaleString('id-ID');

        el.textContent = `${prefix}${formatted}${suffix}`;

        if (progress < 1) {
            el._countupRaf = requestAnimationFrame(frame);
        } else {
            const finalVal = decimals > 0
                ? target.toLocaleString('id-ID', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals,
                })
                : Math.round(target).toLocaleString('id-ID');
            el.textContent = `${prefix}${finalVal}${suffix}`;
            el._countupRaf = null;
        }
    }

    el._countupRaf = requestAnimationFrame(frame);
}

/**
 * Animate liquid bars (data-liquid-width="72%") and SVG rings (data-ring-offset).
 */
function animateLiquidVisuals(scope = document) {
    scope.querySelectorAll('[data-liquid-width]').forEach((bar) => {
        const targetWidth = bar.dataset.liquidWidth || '0%';
        bar.style.width = '0%';
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                bar.style.width = targetWidth;
            });
        });
    });

    scope.querySelectorAll('[data-ring-offset]').forEach((circle) => {
        const circumference = circle.dataset.ringCircumference || '282.74';
        const targetOffset = circle.dataset.ringOffset || circumference;
        circle.style.strokeDashoffset = circumference;
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                circle.style.strokeDashoffset = targetOffset;
            });
        });
    });
}

/**
 * Replay all count-ups and liquid bars within a container (or full page).
 */
window.replayGlassyStats = function replayGlassyStats(scope = document) {
    scope.querySelectorAll('[data-countup]').forEach((el) => animateCountUp(el));
    animateLiquidVisuals(scope);
};

/**
 * Alpine component helper for interactive Glassy v24 statistics widgets
 * (supports switching All-Time vs Today or replaying summation animation).
 */
window.liquidStatsWidget = function liquidStatsWidget(config) {
    return {
        mode: config.initialMode || 'all',
        all: config.all,
        today: config.today || null,
        displayOnTime: 0,
        displayLate: 0,
        displayTotal: 0,
        displayScore: 0,
        onTimePct: 0,
        latePct: 0,
        _raf: null,

        init() {
            this.animateToCurrentMode();
        },

        switchMode(nextMode) {
            if (this.mode === nextMode) {
                this.animateToCurrentMode();
                return;
            }
            this.mode = nextMode;
            this.animateToCurrentMode();
        },

        replay() {
            this.animateToCurrentMode();
        },

        get activeData() {
            return this.mode === 'today' && this.today ? this.today : this.all;
        },

        animateToCurrentMode() {
            const data = this.activeData;
            const targetOnTime = Number(data.onTime || 0);
            const targetLate = Number(data.late || 0);
            const targetTotal = Number(data.total || (targetOnTime + targetLate));
            const targetScore = Number(data.score || 0);

            const targetOnTimePct = targetTotal > 0 ? Math.round((targetOnTime / targetTotal) * 1000) / 10 : 0;
            const targetLatePct = targetTotal > 0 ? Math.round((targetLate / targetTotal) * 1000) / 10 : 0;

            if (this._raf) {
                cancelAnimationFrame(this._raf);
            }

            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (prefersReduced) {
                this.displayOnTime = targetOnTime;
                this.displayLate = targetLate;
                this.displayTotal = targetTotal;
                this.displayScore = targetScore;
                this.onTimePct = targetOnTimePct;
                this.latePct = targetLatePct;
                return;
            }

            this.onTimePct = 0;
            this.latePct = 0;
            requestAnimationFrame(() => {
                this.onTimePct = targetOnTimePct;
                this.latePct = targetLatePct;
            });

            const duration = 1150;
            const start = performance.now();

            const step = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = easeOutExpo(progress);

                this.displayOnTime = Math.round(targetOnTime * eased);
                this.displayLate = Math.round(targetLate * eased);
                this.displayTotal = Math.round(targetTotal * eased);
                this.displayScore = Math.round(targetScore * eased);

                if (progress < 1) {
                    this._raf = requestAnimationFrame(step);
                } else {
                    this.displayOnTime = targetOnTime;
                    this.displayLate = targetLate;
                    this.displayTotal = targetTotal;
                    this.displayScore = targetScore;
                    this._raf = null;
                }
            };

            this._raf = requestAnimationFrame(step);
        },

        ringOffset(circumference = 282.74) {
            return circumference - (circumference * (this.onTimePct / 100));
        },
    };
};

document.addEventListener('DOMContentLoaded', () => {
    // Liquid Glass specular pointer glow tracking
    document.querySelectorAll('.glassy-card').forEach((card) => {
        card.addEventListener('pointermove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            card.style.setProperty('--mouse-x', `${x}%`);
            card.style.setProperty('--mouse-y', `${y}%`);
        });
    });

    // Observe count-up elements so they animate smoothly on entry
    const countElements = document.querySelectorAll('[data-countup]');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCountUp(entry.target);
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.15 }
        );
        countElements.forEach((el) => observer.observe(el));
    } else {
        countElements.forEach((el) => animateCountUp(el));
    }

    animateLiquidVisuals(document);
});

Alpine.start();
