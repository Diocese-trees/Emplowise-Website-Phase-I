/* Emplowise Team: interactive hierarchy map -> Corporate FIFA Card focus & GPU reveal. */
(function () {
    'use strict';

    const nodes = Array.prototype.slice.call(document.querySelectorAll('[data-player-select]'));
    const panels = Array.prototype.slice.call(document.querySelectorAll('[data-fifa-panel]'));
    if (!nodes.length || !panels.length) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function selectMember(id, shouldScroll) {
        nodes.forEach(function (node) {
            const active = node.getAttribute('data-player-select') === id;
            node.classList.toggle('is-active-player', active);
            node.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        let targetPanel = null;
        panels.forEach(function (panel) {
            const active = panel.getAttribute('data-fifa-panel') === id;
            panel.classList.toggle('is-focused-panel', active);
            if (active) targetPanel = panel;
        });

        if (shouldScroll && targetPanel) {
            targetPanel.scrollIntoView({
                behavior: reducedMotion ? 'auto' : 'smooth',
                block: 'nearest',
            });
        }
    }

    nodes.forEach(function (node) {
        const id = node.getAttribute('data-player-select');
        node.addEventListener('click', function () {
            selectMember(id, true);
        });
        node.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                selectMember(id, true);
            }
        });
    });

    panels.forEach(function (panel, idx) {
        const id = panel.getAttribute('data-fifa-panel');
        panel.addEventListener('click', function () {
            selectMember(id, false);
        });

        if (!reducedMotion) {
            window.setTimeout(function () {
                panel.classList.add('is-panel-ready');
            }, 60 + idx * 75);
        } else {
            panel.classList.add('is-panel-ready');
        }
    });
})();
