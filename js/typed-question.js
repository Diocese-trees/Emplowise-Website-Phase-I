/* Emplowise & EmploStart: centered typed curiosity question that advances on every refresh. */
(function () {
    'use strict';

    const nodes = Array.prototype.slice.call(document.querySelectorAll('[data-typed-questions]'));
    if (!nodes.length) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    nodes.forEach(function (host) {
        let questions = [];
        try {
            const parsed = JSON.parse(host.getAttribute('data-typed-questions') || '[]');
            if (Array.isArray(parsed)) {
                questions = parsed.filter(function (q) { return typeof q === 'string' && q.trim() !== ''; });
            }
        } catch (e) {
            return;
        }
        if (!questions.length) return;

        const textEl = host.querySelector('[data-typed-text]');
        if (!textEl) return;

        const key = host.getAttribute('data-typed-key') || 'emplowise:typed:q';
        let index = 0;
        try {
            const stored = window.localStorage.getItem(key);
            if (stored !== null && /^\d+$/.test(stored)) {
                index = (parseInt(stored, 10) + 1) % questions.length;
            }
            window.localStorage.setItem(key, String(index));
        } catch (e) {
            index = Math.floor(Math.random() * questions.length);
        }

        const targetText = questions[index];
        if (reducedMotion) {
            textEl.textContent = targetText;
            return;
        }

        textEl.textContent = '';
        let pos = 0;

        function tick() {
            pos += 1;
            textEl.textContent = targetText.slice(0, pos);
            if (pos < targetText.length) {
                const ch = targetText.charAt(pos - 1);
                const delay = ch === ',' || ch === ':' ? 95 : 28;
                window.setTimeout(tick, delay);
            }
        }

        // Wait briefly if the home splash is still revealing so the typing animation is visible.
        const startDelay = document.body.classList.contains('page-home') ? 760 : 120;
        window.setTimeout(tick, startDelay);
    });
})();
