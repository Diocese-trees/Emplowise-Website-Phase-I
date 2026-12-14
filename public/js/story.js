/* Our Story Leadership Video Switcher (Founder -> Co-Founders -> Advisor). */
(function () {
    'use strict';

    const root = document.querySelector('[data-story-videos]');
    if (!root) return;

    const slides = Array.prototype.slice.call(root.querySelectorAll('[data-video-slide]'));
    const pills = Array.prototype.slice.call(root.querySelectorAll('[data-video-select]'));
    const nextButtons = Array.prototype.slice.call(root.querySelectorAll('[data-video-next]'));
    if (!slides.length) return;

    let current = 0;

    function show(index) {
        current = ((index % slides.length) + slides.length) % slides.length;
        slides.forEach(function (slide, idx) {
            const active = idx === current;
            slide.hidden = !active;
            slide.classList.toggle('is-active', active);
        });
        pills.forEach(function (pill, idx) {
            const active = idx === current;
            pill.classList.toggle('is-active-player', active);
            pill.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    }

    pills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            show(parseInt(pill.getAttribute('data-video-select') || '0', 10));
        });
    });

    nextButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            show(current + 1);
        });
    });
})();
