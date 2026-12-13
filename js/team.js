/* Emplowise Team: interactive live football player card reveal & squad switcher. */
(function () {
    'use strict';

    const stage = document.getElementById('team-live-stage');
    const triggers = Array.prototype.slice.call(document.querySelectorAll('[data-player-select]'));
    if (!stage || !triggers.length) return;

    const numEl = document.getElementById('live-card-num');
    const roleEl = document.getElementById('live-card-role');
    const nameEl = document.getElementById('live-card-name');
    const focusEl = document.getElementById('live-card-focus');
    const bioEl = document.getElementById('live-card-bio');
    const jerseyHost = document.getElementById('live-card-jersey');
    const statusEl = document.getElementById('live-card-status');
    const prevBtn = document.getElementById('live-card-prev');
    const nextBtn = document.getElementById('live-card-next');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let activeIndex = 0;

    function getMemberPayload(el) {
        const jerseySvg = el.querySelector('.jersey-svg');
        return {
            id: el.getAttribute('data-player-select') || '',
            num: el.getAttribute('data-player-num') || '10',
            role: el.getAttribute('data-player-role') || '',
            name: el.getAttribute('data-player-name') || '',
            focus: el.getAttribute('data-player-focus') || '',
            bio: el.getAttribute('data-player-bio') || '',
            isLead: el.getAttribute('data-player-lead') === '1',
            jerseyNode: jerseySvg ? jerseySvg.cloneNode(true) : null,
        };
    }

    function activateMember(index, shouldFocusStage) {
        const nextIndex = (index + triggers.length) % triggers.length;
        activeIndex = nextIndex;

        const target = triggers[nextIndex];
        const data = getMemberPayload(target);

        triggers.forEach(function (card, idx) {
            const active = idx === nextIndex;
            card.classList.toggle('is-active-player', active);
            card.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        if (!reducedMotion) {
            stage.classList.remove('is-flipping');
            // Force reflow so switching players always replays the entrance reveal.
            void stage.offsetWidth;
            stage.classList.add('is-flipping');
        }

        stage.classList.toggle('team-player-stage--captain', data.isLead);
        if (numEl) numEl.textContent = '#' + data.num;
        if (roleEl) roleEl.textContent = data.role;
        if (nameEl) nameEl.textContent = data.name;
        if (focusEl) focusEl.textContent = data.focus;
        if (bioEl) bioEl.textContent = data.bio;
        if (statusEl) {
            statusEl.textContent = 'PLAYER ' + (nextIndex + 1) + ' OF ' + triggers.length;
        }
        if (jerseyHost && data.jerseyNode) {
            data.jerseyHostMounted = true;
            jerseyHost.replaceChildren(data.jerseyNode);
        }

        if (shouldFocusStage) {
            stage.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'nearest' });
        }
    }

    triggers.forEach(function (card, idx) {
        card.addEventListener('click', function () {
            activateMember(idx, true);
        });
        card.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                activateMember(idx, true);
            }
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            activateMember(activeIndex - 1, false);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            activateMember(activeIndex + 1, false);
        });
    }

    // Staggered pitch-reveal entrance per member card on initial open.
    if (!reducedMotion) {
        triggers.forEach(function (card, idx) {
            window.setTimeout(function () {
                card.classList.add('is-card-entered');
            }, 90 + idx * 110);
        });
    } else {
        triggers.forEach(function (card) {
            card.classList.add('is-card-entered');
        });
    }

    activateMember(0, false);
})();
