/* Emplowise Team: 3D rotating FIFA cards (Photo Front <-> Jersey Back) + hierarchy focus below. */
(function () {
    'use strict';

    const cards = Array.prototype.slice.call(document.querySelectorAll('[data-fifa-flip]'));
    const nodes = Array.prototype.slice.call(document.querySelectorAll('[data-player-select]'));
    const panels = Array.prototype.slice.call(document.querySelectorAll('[data-fifa-panel]'));
    if (!cards.length) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function toggleCard(card, forceState) {
        const next = typeof forceState === 'boolean' ? forceState : !card.classList.contains('is-flipped');
        card.classList.toggle('is-flipped', next);
        card.setAttribute('aria-pressed', next ? 'true' : 'false');
    }

    cards.forEach(function (card) {
        card.addEventListener('click', function () {
            toggleCard(card);
        });
        card.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                toggleCard(card);
            }
        });
    });

    function focusPanel(id) {
        nodes.forEach(function (node) {
            const active = node.getAttribute('data-player-select') === id;
            node.classList.toggle('is-active-player', active);
            node.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        let target = null;
        panels.forEach(function (panel) {
            const active = panel.getAttribute('data-fifa-panel') === id;
            panel.classList.toggle('is-focused-panel', active);
            if (active) target = panel;
        });

        if (target) {
            target.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'center' });
        }
    }

    nodes.forEach(function (node) {
        const id = node.getAttribute('data-player-select');
        node.addEventListener('click', function () {
            focusPanel(id);
        });
        node.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                focusPanel(id);
            }
        });
    });
})();
