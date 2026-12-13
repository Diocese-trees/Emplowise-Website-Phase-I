/* Emplowise & EmploStart: dynamic pain-point typer + GPU highlight sweep + continuous cycling. */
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
        const barEl = host.querySelector('[data-typed-bar]');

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

        if (reducedMotion) {
            textEl.textContent = questions[index];
            if (barEl) barEl.classList.add('is-highlighted');
            return;
        }

        let timer = 0;

        function playQuestion(qIndex) {
            const targetText = questions[qIndex];
            if (barEl) barEl.classList.remove('is-highlighted');
            textEl.textContent = '';
            let pos = 0;

            function tick() {
                pos += 1;
                textEl.textContent = targetText.slice(0, pos);
                if (pos < targetText.length) {
                    const ch = targetText.charAt(pos - 1);
                    const delay = ch === ',' || ch === ':' ? 65 : 20;
                    timer = window.setTimeout(tick, delay);
                } else {
                    if (barEl) barEl.classList.add('is-highlighted');
                    // Cycle smoothly to the next pain point after 4.4s so the stage stays alive.
                    timer = window.setTimeout(function () {
                        index = (qIndex + 1) % questions.length;
                        try {
                            window.localStorage.setItem(key, String(index));
                        } catch (e) { /* ignore */ }
                        playQuestion(index);
                    }, 4400);
                }
            }

            tick();
        }

        const startDelay = document.body.classList.contains('page-home') ? 260 : 90;
        timer = window.setTimeout(function () {
            playQuestion(index);
        }, startDelay);

        document.addEventListener('visibilitychange', function () {
            if (document.hidden && timer) {
                window.clearTimeout(timer);
            }
        });
    });
})();
