const STANDARD_EASING = 'cubic-bezier(0.25, 0.1, 0.25, 1)';

const prefersReducedMotion = () =>
    typeof window !== 'undefined' &&
    typeof window.matchMedia === 'function' &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function animateElement(el, keyframes, opts = {}) {
    if (!el || typeof el.animate !== 'function' || prefersReducedMotion()) {
        el.style.opacity = '1';
        el.style.transform = 'none';
        return null;
    }

    return el.animate(keyframes, {
        duration: 360,
        easing: STANDARD_EASING,
        fill: 'both',
        ...opts,
    });
}

function initMorphingNavbar() {
    const nav = document.querySelector('[data-mc-navbar]');
    const spacer = document.querySelector('[data-mc-navbar-spacer]');
    if (!nav) return;

    const updateNav = () => {
        const scrolled = window.scrollY > 56;
        if (scrolled) {
            if (spacer && !spacer.style.height) {
                spacer.style.height = `${nav.offsetHeight}px`;
            }
            nav.classList.add('mc-nav-scrolled');
        } else {
            if (spacer) {
                spacer.style.height = '0px';
            }
            nav.classList.remove('mc-nav-scrolled');
        }
    };

    let ticking = false;
    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    updateNav();
                    ticking = false;
                });
                ticking = true;
            }
        },
        { passive: true }
    );
    updateNav();
}

function initScrollParallax() {
    if (prefersReducedMotion()) return;

    const nodes = Array.from(document.querySelectorAll('[data-mc-parallax]'));
    if (!nodes.length) return;

    const updateParallax = () => {
        const vh = window.innerHeight || 900;

        nodes.forEach((el) => {
            const distance = Number(el.dataset.mcParallax || 0);
            if (!distance) return;

            const rect = el.getBoundingClientRect();
            if (rect.bottom < -120 || rect.top > vh + 120) return;

            // Progress 0 (entering bottom) -> 1 (leaving top)
            const progress = Math.min(1, Math.max(0, (vh - rect.top) / (vh + rect.height)));
            const offset = (progress - 0.35) * distance;
            el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
        });
    };

    let rafId = null;
    window.addEventListener(
        'scroll',
        () => {
            if (rafId !== null) return;
            rafId = window.requestAnimationFrame(() => {
                updateParallax();
                rafId = null;
            });
        },
        { passive: true }
    );
    updateParallax();
}

function initInViewReveals() {
    const reduced = prefersReducedMotion();
    const revealEls = document.querySelectorAll('[data-mc-reveal]');
    const staggerGroups = document.querySelectorAll('[data-mc-stagger]');

    if (reduced || !('IntersectionObserver' in window)) {
        revealEls.forEach((el) => el.classList.add('is-revealed'));
        staggerGroups.forEach((group) => {
            Array.from(group.children).forEach((child) => child.classList.add('is-revealed'));
        });
        return;
    }

    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const delay = Number(el.dataset.mcDelay || 0);
                const variant = el.dataset.mcReveal || 'slideUp';

                el.classList.add('is-revealed');
                if (variant === 'scaleIn') {
                    animateElement(
                        el,
                        [
                            { opacity: 0, transform: 'scale(0.96)' },
                            { opacity: 1, transform: 'scale(1)' },
                        ],
                        { duration: 360, delay }
                    );
                } else if (variant === 'pop') {
                    animateElement(
                        el,
                        [
                            { opacity: 0, transform: 'scale(0.9)' },
                            { opacity: 1, transform: 'scale(1)' },
                        ],
                        { duration: 420, delay }
                    );
                } else {
                    animateElement(
                        el,
                        [
                            { opacity: 0, transform: 'translateY(18px)' },
                            { opacity: 1, transform: 'translateY(0)' },
                        ],
                        { duration: 360, delay }
                    );
                }

                revealObserver.unobserve(el);
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );

    revealEls.forEach((el) => revealObserver.observe(el));

    const staggerObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const children = Array.from(entry.target.children);
                children.forEach((child, index) => {
                    child.classList.add('is-revealed');
                    animateElement(
                        child,
                        [
                            { opacity: 0, transform: 'translateY(20px) scale(0.98)' },
                            { opacity: 1, transform: 'translateY(0) scale(1)' },
                        ],
                        { duration: 340, delay: index * 75 }
                    );
                });
                staggerObserver.unobserve(entry.target);
            });
        },
        { threshold: 0.1, rootMargin: '0px 0px -20px 0px' }
    );

    staggerGroups.forEach((group) => staggerObserver.observe(group));
}

function initCountUpMetrics() {
    const counters = document.querySelectorAll('[data-mc-countup]');
    if (!counters.length || prefersReducedMotion() || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = Number(el.dataset.mcCountup || 0);
                const suffix = el.dataset.mcSuffix || '';
                const formatComma = el.dataset.mcComma === '1';
                const start = performance.now();
                const duration = 700;

                const step = (now) => {
                    const progress = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const value = Math.round(target * eased);
                    el.textContent = `${formatComma ? value.toLocaleString('en-US') : value}${suffix}`;
                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    }
                };

                window.requestAnimationFrame(step);
                observer.unobserve(el);
            });
        },
        { threshold: 0.35 }
    );

    counters.forEach((el) => observer.observe(el));
}

function initFaqMotion() {
    document.querySelectorAll('[data-mc-faq]').forEach((details) => {
        details.addEventListener('toggle', () => {
            const icon = details.querySelector('[data-mc-faq-icon]');
            const body = details.querySelector('[data-mc-faq-body]');
            if (icon) icon.textContent = details.open ? '−' : '+';
            if (details.open && body) {
                animateElement(
                    body,
                    [
                        { opacity: 0, transform: 'translateY(-6px)' },
                        { opacity: 1, transform: 'translateY(0)' },
                    ],
                    { duration: 220 }
                );
            }
        });
    });
}

export function initScrollMotion() {
    document.documentElement.classList.add('mc-motion-ready');
    initMorphingNavbar();
    initScrollParallax();
    initInViewReveals();
    initCountUpMetrics();
    initFaqMotion();
}
