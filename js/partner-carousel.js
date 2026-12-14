/* Corporate Horizontal Partner Scroll Track (Crest, 4 Pillars, Links & Website + Navigation Buttons). */
(function () {
    'use strict';

    const roots = Array.prototype.slice.call(document.querySelectorAll('[data-partner-carousel]'));
    if (!roots.length) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    roots.forEach(function (root) {
        const track = root.querySelector('[data-partner-track]');
        const cards = Array.prototype.slice.call(root.querySelectorAll('[data-partner-card]'));
        const tabs = Array.prototype.slice.call(root.querySelectorAll('[data-partner-tab]'));
        const prevBtn = root.querySelector('[data-partner-prev]');
        const nextBtn = root.querySelector('[data-partner-next]');
        const countEl = root.querySelector('[data-partner-count]');
        const total = cards.length;
        if (!track || !total) return;

        let active = 0;
        let scrollTimer = null;

        function pad(n) {
            return n < 10 ? '0' + n : String(n);
        }

        function setUI(index) {
            active = ((index % total) + total) % total;

            cards.forEach(function (card, idx) {
                card.classList.toggle('is-active', idx === active);
            });

            tabs.forEach(function (tab, idx) {
                const current = idx === active;
                tab.classList.toggle('is-active', current);
                tab.setAttribute('aria-pressed', current ? 'true' : 'false');
            });

            if (countEl) {
                countEl.textContent = pad(active + 1) + ' / ' + pad(total);
            }
        }

        function goTo(index) {
            const targetIdx = ((index % total) + total) % total;
            setUI(targetIdx);
            const targetCard = cards[targetIdx];
            if (targetCard) {
                track.scrollTo({
                    left: targetCard.offsetLeft - track.offsetLeft,
                    behavior: reducedMotion ? 'auto' : 'smooth'
                });
            }
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                goTo(parseInt(tab.getAttribute('data-partner-tab') || '0', 10));
            });
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goTo(active - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goTo(active + 1);
            });
        }

        track.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                goTo(active - 1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                goTo(active + 1);
            }
        });

        track.addEventListener('scroll', function () {
            if (scrollTimer) window.clearTimeout(scrollTimer);
            scrollTimer = window.setTimeout(function () {
                const trackLeft = track.scrollLeft;
                let closestIdx = 0;
                let closestDist = Infinity;
                cards.forEach(function (card, idx) {
                    const dist = Math.abs((card.offsetLeft - track.offsetLeft) - trackLeft);
                    if (dist < closestDist) {
                        closestDist = dist;
                        closestIdx = idx;
                    }
                });
                setUI(closestIdx);
            }, 60);
        }, { passive: true });

        setUI(0);
    });
})();
