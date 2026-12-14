/* Emplowise Docs Hub: in-browser executive summary viewer + TL;DR toggle. */
(function () {
    'use strict';

    document.querySelectorAll('[data-doc-tldr]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const card = btn.closest('.docs-card');
            if (!card) return;
            const box = card.querySelector('.docs-tldr-box');
            if (!box) return;
            const nextOpen = box.hidden;
            box.hidden = !nextOpen;
            btn.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
            btn.classList.toggle('is-active', nextOpen);
        });
    });

    const modal = document.getElementById('doc-reader-modal');
    if (!modal) return;

    const titleEl = document.getElementById('doc-reader-title');
    const descEl = document.getElementById('doc-reader-desc');
    const tldrEl = document.getElementById('doc-reader-tldr');
    const downloadEl = document.getElementById('doc-reader-download');
    const closeBtn = document.getElementById('doc-reader-close');
    const doneBtn = document.getElementById('doc-reader-done');
    let lastTrigger = null;

    function closeReader() {
        modal.hidden = true;
        if (window.Emplowise && window.Emplowise.unlockScroll) {
            window.Emplowise.unlockScroll('doc-reader');
        }
        if (lastTrigger) lastTrigger.focus();
    }

    document.querySelectorAll('[data-doc-view]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            lastTrigger = btn;
            if (titleEl) titleEl.textContent = btn.getAttribute('data-doc-title') || 'Document';
            if (descEl) descEl.textContent = btn.getAttribute('data-doc-desc') || '';
            if (tldrEl) tldrEl.textContent = btn.getAttribute('data-doc-tldr') || '';
            if (downloadEl) downloadEl.setAttribute('href', btn.getAttribute('data-doc-download') || '#');
            modal.hidden = false;
            if (window.Emplowise && window.Emplowise.lockScroll) {
                window.Emplowise.lockScroll('doc-reader');
            }
            if (closeBtn) closeBtn.focus();
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeReader);
    if (doneBtn) doneBtn.addEventListener('click', closeReader);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeReader();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) closeReader();
    });
})();
