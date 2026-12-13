/* Lightweight GPU-only motion & speculative navigation (zero GSAP bloat). */
(function () {
    'use strict';

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // -----------------------------------------------------------------
    // 1. Snappy Non-Blocking Splash Screen (< 0.42s total on Home)
    // -----------------------------------------------------------------
    const splash = document.getElementById('app-splash');
    const SPLASH_KEY = 'emplowise:splashed';
    const isHomePage = document.body.classList.contains('page-home');

    if (splash) {
        let alreadySeen = false;
        try {
            alreadySeen = !isHomePage && window.sessionStorage.getItem(SPLASH_KEY) === '1';
        } catch (e) { /* ignore */ }

        if ((reducedMotion && !isHomePage) || alreadySeen) {
            splash.remove();
        } else {
            try {
                window.sessionStorage.setItem(SPLASH_KEY, '1');
            } catch (e) { /* ignore */ }

            let closed = false;
            const finishSplash = () => {
                if (closed || !splash.isConnected) return;
                closed = true;

                if (typeof splash.animate === 'function') {
                    const anim = splash.animate(
                        [
                            { opacity: 1, transform: 'translate3d(0, 0, 0)' },
                            { opacity: 0, transform: reducedMotion ? 'translate3d(0, 0, 0)' : 'translate3d(0, -10px, 0)' },
                        ],
                        {
                            duration: reducedMotion ? 130 : 180,
                            easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                            fill: 'forwards',
                        }
                    );
                    anim.onfinish = () => splash.remove();
                } else {
                    splash.remove();
                }
            };

            const holdMs = isHomePage ? 220 : 110;
            if (document.readyState !== 'loading') {
                window.setTimeout(finishSplash, holdMs);
            } else {
                document.addEventListener('DOMContentLoaded', () => window.setTimeout(finishSplash, holdMs), { once: true });
                window.setTimeout(finishSplash, 550);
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
    // 3. Speculative Route Prefetching (Hover / Focus + Idle Sidebar Pre-Warm)
    // -----------------------------------------------------------------
    const prefetched = new Set();
    const conn = navigator.connection;
    const canPrefetch = !conn || (!conn.saveData && conn.effectiveType !== '2g' && conn.effectiveType !== 'slow-2g');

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

        const warmPrimaryNav = () => {
            const navLinks = document.querySelectorAll('.nav-list a[href]');
            navLinks.forEach((a, idx) => {
                if (idx < 7 && !a.hasAttribute('download')) prefetchUrl(a.href);
            });
        };

        if ('requestIdleCallback' in window) {
            window.requestIdleCallback(warmPrimaryNav, { timeout: 1800 });
        } else {
            window.setTimeout(warmPrimaryNav, 900);
        }
    }

    // -----------------------------------------------------------------
    // 4. GPU Entrance Motion (opacity + transform only, <= 320ms)
    // -----------------------------------------------------------------
    if (reducedMotion || typeof Element.prototype.animate !== 'function') return;

    const heroCopy = document.querySelector('.hero-copy');
    const heroPanel = document.querySelector('.hero-panel, #hero-panel');

    if (heroCopy) {
        Array.from(heroCopy.children).forEach((child, idx) => {
            child.animate(
                [
                    { opacity: 0, transform: 'translate3d(0, 12px, 0)' },
                    { opacity: 1, transform: 'translate3d(0, 0, 0)' },
                ],
                {
                    duration: 280,
                    delay: idx * 35,
                    easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                    fill: 'backwards',
                }
            );
        });
    }

    if (heroPanel) {
        heroPanel.animate(
            [
                { opacity: 0, transform: 'translate3d(0, 14px, 0)' },
                { opacity: 1, transform: 'translate3d(0, 0, 0)' },
            ],
            {
                duration: 310,
                delay: 70,
                easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                fill: 'backwards',
            }
        );
    }
})();
