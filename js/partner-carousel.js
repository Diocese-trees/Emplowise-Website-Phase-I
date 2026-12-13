/* Widescreen Console-Style Partner Card Carousel (GPU transform + opacity). */
(function () {
    'use strict';

    const roots = Array.prototype.slice.call(document.querySelectorAll('[data-partner-carousel]'));
    if (!roots.length) return;

    roots.forEach(function (root) {
        const cards = Array.prototype.slice.call(root.querySelectorAll('[data-partner-card]'));
        const tabs = Array.prototype.slice.call(root.querySelectorAll('[data-partner-tab]'));
        const prevBtn = root.querySelector('[data-partner-prev]');
        const nextBtn = root.querySelector('[data-partner-next]');
        const countEl = root.querySelector('[data-partner-count]');
        const stage = root.querySelector('.partner-widescreen-stage');
        const total = cards.length;
        if (!total) return;

        let active = 0;

        function pad(n) {
            return n < 10 ? '0' + n : String(n);
        }

        function activate(index) {
            active = ((index % total) + total) % total;
            const prevIdx = (active - 1 + total) % total;
            const nextIdx = (active + 1) % total;

            cards.forEach(function (card, idx) {
                card.classList.remove('is-active', 'is-prev', 'is-next', 'is-queued');
                if (idx === active) {
                    card.classList.add('is-active');
                } else if (idx === nextIdx) {
                    card.classList.add('is-next');
                } else if (idx === prevIdx && total > 2) {
                    card.classList.add('is-prev');
                } else {
                    card.classList.add('is-queued');
                }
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

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                activate(parseInt(tab.getAttribute('data-partner-tab') || '0', 10));
            });
        });

        cards.forEach(function (card) {
            card.addEventListener('click', function (event) {
                if (event.target.closest('a, button')) return;
                const idx = parseInt(card.getAttribute('data-partner-card') || '0', 10);
                if (idx !== active) activate(idx);
            });
        });

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                activate(active - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                activate(active + 1);
            });
        }

        if (stage) {
            stage.addEventListener('keydown', function (event) {
                if (event.key === 'ArrowLeft') {
                    event.preventDefault();
                    activate(active - 1);
                } else if (event.key === 'ArrowRight') {
                    event.preventDefault();
                    activate(active + 1);
                }
            });
        }

        activate(0);
    });
})();
