/* Emplowise Custom Software 3-Image Slideshow cycling smoothly across all 5 Brand Kit renders. */
(function () {
    'use strict';

    const stage = document.getElementById('sw-trio-stage');
    if (!stage) return;

    const slides = Array.prototype.slice.call(stage.querySelectorAll('[data-sw-slide]'));
    const tabs = Array.prototype.slice.call(document.querySelectorAll('[data-sw-tab]'));
    const prevBtn = document.getElementById('sw-prev');
    const nextBtn = document.getElementById('sw-next');
    const counterEl = document.getElementById('sw-counter');
    const total = slides.length;
    if (!total) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let active = 0;
    let autoTimer = 0;

    function pad(n) {
        return n < 10 ? '0' + n : String(n);
    }

    function goTo(index) {
        active = ((index % total) + total) % total;
        const leftIdx = (active - 1 + total) % total;
        const rightIdx = (active + 1) % total;

        slides.forEach(function (slide, idx) {
            slide.classList.remove('is-center', 'is-left', 'is-right', 'is-hidden');
            if (idx === active) {
                slide.classList.add('is-center');
            } else if (idx === leftIdx) {
                slide.classList.add('is-left');
            } else if (idx === rightIdx) {
                slide.classList.add('is-right');
            } else {
                slide.classList.add('is-hidden');
            }
        });

        tabs.forEach(function (tab, idx) {
            const isCurrent = idx === active;
            tab.classList.toggle('is-active', isCurrent);
            tab.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');
        });

        if (counterEl) {
            counterEl.textContent = pad(active + 1) + ' / ' + pad(total);
        }
    }

    function stopAuto() {
        if (autoTimer) {
            window.clearInterval(autoTimer);
            autoTimer = 0;
        }
    }

    function startAuto() {
        if (reducedMotion) return;
        stopAuto();
        autoTimer = window.setInterval(function () {
            if (!document.hidden) goTo(active + 1);
        }, 4800);
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            stopAuto();
            goTo(parseInt(tab.getAttribute('data-sw-tab') || '0', 10));
        });
    });

    slides.forEach(function (slide) {
        slide.addEventListener('click', function () {
            const idx = parseInt(slide.getAttribute('data-sw-slide') || '0', 10);
            if (idx !== active) {
                stopAuto();
                goTo(idx);
            }
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            stopAuto();
            goTo(active - 1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            stopAuto();
            goTo(active + 1);
        });
    }

    stage.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            stopAuto();
            goTo(active - 1);
        } else if (event.key === 'ArrowRight') {
            event.preventDefault();
            stopAuto();
            goTo(active + 1);
        }
    });

    stage.addEventListener('pointerenter', stopAuto);
    stage.addEventListener('pointerleave', startAuto);

    goTo(0);
    startAuto();
})();
