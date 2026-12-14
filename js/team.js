/* Emplowise Team: top squad slider + spacious rotating FIFA portrait/jersey card + bottom detail space. */
(function () {
    'use strict';

    const cards = Array.prototype.slice.call(document.querySelectorAll('[data-fifa-flip]'));
    const selectors = Array.prototype.slice.call(document.querySelectorAll('[data-player-select]'));
    const panels = Array.prototype.slice.call(document.querySelectorAll('[data-fifa-panel]'));
    const prevBtn = document.querySelector('[data-team-prev]');
    const nextBtn = document.querySelector('[data-team-next]');
    if (!cards.length || !panels.length) return;

    const order = panels.map(function (panel) {
        return panel.getAttribute('data-fifa-panel');
    });
    let currentIndex = 0;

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

    function showMember(id, scrollIntoStage) {
        const idx = order.indexOf(id);
        if (idx === -1) return;
        currentIndex = idx;

        selectors.forEach(function (node) {
            const active = node.getAttribute('data-player-select') === id;
            node.classList.toggle('is-active-player', active);
            node.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        let targetPanel = null;
        panels.forEach(function (panel) {
            const active = panel.getAttribute('data-fifa-panel') === id;
            panel.hidden = !active;
            panel.classList.toggle('is-active-slide', active);
            panel.classList.toggle('is-focused-panel', active);
            if (active) {
                targetPanel = panel;
                const innerCard = panel.querySelector('[data-fifa-flip]');
                if (innerCard) toggleCard(innerCard, false);
            }
        });

        if (scrollIntoStage && targetPanel) {
            const shell = document.getElementById('team-slider-shell');
            if (shell) {
                const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                shell.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });
            }
        }
    }

    selectors.forEach(function (node) {
        const id = node.getAttribute('data-player-select');
        const isHierarchyNode = Boolean(node.closest('#team-live-stage'));
        node.addEventListener('click', function () {
            showMember(id, isHierarchyNode);
        });
        node.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                showMember(id, isHierarchyNode);
            }
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            const nextIndex = (currentIndex - 1 + order.length) % order.length;
            showMember(order[nextIndex], false);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            const nextIndex = (currentIndex + 1) % order.length;
            showMember(order[nextIndex], false);
        });
    }
})();
