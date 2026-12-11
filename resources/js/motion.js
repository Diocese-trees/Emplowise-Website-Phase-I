import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

(function () {
    'use strict';

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // -----------------------------------------------------------------
    // 1. Session-gated Splash Screen
    // -----------------------------------------------------------------
    const splash = document.getElementById('app-splash');
    const SPLASH_KEY = 'emplowise:splashed';

    if (splash) {
        let alreadySeen = false;
        try {
            alreadySeen = window.sessionStorage.getItem(SPLASH_KEY) === '1';
        } catch (e) { /* ignore */ }

        if (reducedMotion || alreadySeen) {
            splash.remove();
        } else {
            try {
                window.sessionStorage.setItem(SPLASH_KEY, '1');
            } catch (e) { /* ignore */ }

            const finishSplash = () => {
                gsap.to(splash, {
                    opacity: 0,
                    y: -12,
                    duration: 0.36,
                    ease: 'power2.out',
                    onComplete: () => splash.remove(),
                });
            };

            if (document.readyState === 'complete') {
                window.setTimeout(finishSplash, 320);
            } else {
                window.addEventListener('load', () => window.setTimeout(finishSplash, 260), { once: true });
                window.setTimeout(finishSplash, 1400);
            }
        }
    }

    // -----------------------------------------------------------------
    // 2. Top Page Loader Bar on Internal Navigation
    // -----------------------------------------------------------------
    const loader = document.getElementById('page-loader');
    if (loader) {
        document.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) return;
            const link = event.target.closest('a[href]');
            if (!link) return;
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            if (link.target && link.target !== '_self') return;
            if (link.hasAttribute('download')) return;

            const href = link.getAttribute('href') || '';
            if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;

            try {
                const url = new URL(link.href, window.location.origin);
                if (url.origin !== window.location.origin) return;
                if (url.pathname === window.location.pathname && url.hash) return;
            } catch (e) {
                return;
            }

            loader.classList.add('is-active');
        });

        window.addEventListener('pageshow', () => {
            loader.classList.remove('is-active');
        });
    }

    // -----------------------------------------------------------------
    // 3. Speculative Route Prefetching (Hover / Focus)
    // -----------------------------------------------------------------
    const prefetched = new Set();
    const canPrefetch = !navigator.connection || (!navigator.connection.saveData && navigator.connection.effectiveType !== '2g');

    function prefetchUrl(href) {
        if (!canPrefetch || !href) return;
        try {
            const url = new URL(href, window.location.origin);
            if (url.origin !== window.location.origin) return;
            if (url.pathname === window.location.pathname) return;
            const key = url.pathname + url.search;
            if (prefetched.has(key)) return;
            prefetched.add(key);

            const link = document.createElement('link');
            link.rel = 'prefetch';
            link.href = url.href;
            link.as = 'document';
            document.head.appendChild(link);
        } catch (e) { /* ignore */ }
    }

    if (canPrefetch) {
        const onPointerIntent = (event) => {
            if (!(event.target instanceof Element)) return;
            const a = event.target.closest('a[href]');
            if (a && !a.hasAttribute('download')) prefetchUrl(a.href);
        };
        document.addEventListener('pointerenter', onPointerIntent, { capture: true, passive: true });
        document.addEventListener('focusin', onPointerIntent, { passive: true });
    }

    // -----------------------------------------------------------------
    // 4. GSAP Motion (opacity + transform only, <= 450ms, reduced-motion safe)
    // -----------------------------------------------------------------
    if (reducedMotion) return;

    const heroCopy = document.querySelector('.hero-copy');
    const heroPanel = document.querySelector('.hero-panel');

    if (heroCopy) {
        gsap.from(heroCopy.children, {
            opacity: 0,
            y: 16,
            duration: 0.42,
            stagger: 0.06,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    }

    if (heroPanel) {
        gsap.from(heroPanel, {
            opacity: 0,
            y: 18,
            duration: 0.45,
            delay: 0.12,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
        });
    }

    const revealTargets = gsap.utils.toArray('.pillar, .method-step, .pricing-card, .doc-card');
    if (revealTargets.length) {
        ScrollTrigger.batch(revealTargets, {
            start: 'top 88%',
            once: true,
            onEnter: (batch) => {
                gsap.fromTo(
                    batch,
                    { opacity: 0, y: 16 },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.38,
                        stagger: 0.06,
                        ease: 'power2.out',
                        clearProps: 'transform,opacity',
                    }
                );
            },
        });
    }
})();
