(() => {
    const root = document.querySelector('[data-service-tabs]');
    if (!root) {
        return;
    }

    const tabs = Array.from(root.querySelectorAll('[role="tab"]'));
    const panels = Array.from(root.querySelectorAll('[role="tabpanel"]'));
    if (!tabs.length || !panels.length) {
        return;
    }

    const activate = (targetId, updateHash) => {
        tabs.forEach((tab) => {
            const active = tab.getAttribute('data-tab-target') === targetId;
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.classList.toggle('is-active', active);
            tab.tabIndex = active ? 0 : -1;
        });

        panels.forEach((panel) => {
            const active = panel.id === targetId;
            panel.hidden = !active;
            panel.classList.toggle('is-active', active);
        });

        if (updateHash && window.history && window.history.replaceState) {
            window.history.replaceState(null, '', '#' + targetId);
        }
    };

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => {
            const id = tab.getAttribute('data-tab-target');
            if (id) {
                activate(id, true);
            }
        });

        tab.addEventListener('keydown', (event) => {
            let next = index;
            if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
                next = (index + 1) % tabs.length;
            } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
                next = (index - 1 + tabs.length) % tabs.length;
            } else {
                return;
            }
            event.preventDefault();
            tabs[next].focus();
            const id = tabs[next].getAttribute('data-tab-target');
            if (id) {
                activate(id, true);
            }
        });
    });

    const initialHash = window.location.hash ? window.location.hash.slice(1) : '';
    const matchingTab = tabs.find((t) => t.getAttribute('data-tab-target') === initialHash);
    if (matchingTab && initialHash) {
        activate(initialHash, false);
    }
})();
