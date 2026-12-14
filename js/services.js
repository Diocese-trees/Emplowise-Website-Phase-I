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

    document.querySelectorAll('[data-stack-jump]').forEach((card) => {
        card.addEventListener('click', () => {
            const target = card.getAttribute('data-stack-jump');
            if (target) {
                activate(target, false);
            }
        });
    });

    const detailTriggers = Array.from(document.querySelectorAll('[data-service-detail]'));
    if (detailTriggers.length) {
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        detailTriggers.forEach((btn) => {
            btn.addEventListener('click', () => {
                const detailId = btn.getAttribute('data-service-detail');
                if (!detailId) return;
                const detailEl = document.getElementById(detailId);
                if (!detailEl) return;
                document.querySelectorAll('.service-detail-item.is-highlighted').forEach((el) => {
                    el.classList.remove('is-highlighted');
                });
                detailEl.open = true;
                detailEl.classList.add('is-highlighted');
                detailEl.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'center' });
                const summary = detailEl.querySelector('summary');
                if (summary) summary.focus({ preventScroll: true });
            });
        });
    }
})();

(() => {
    const headcountEl = document.getElementById('calc-headcount');
    const hiresEl = document.getElementById('calc-hires');
    const setupEl = document.getElementById('calc-setup');
    const calcForm = document.getElementById('calc-inputs-form');
    if (calcForm) {
        calcForm.addEventListener('submit', (event) => event.preventDefault());
    }
    if (!headcountEl || !hiresEl || !setupEl) {
        return;
    }

    const headcountVal = document.getElementById('calc-headcount-val');
    const hiresVal = document.getElementById('calc-hires-val');
    const currentCostEl = document.getElementById('calc-current-cost');
    const planLabelEl = document.getElementById('calc-plan-label');
    const emplowiseCostEl = document.getElementById('calc-emplowise-cost');
    const savingsEl = document.getElementById('calc-savings-note');

    const fmt = (n) => 'PKR ' + Math.round(n).toLocaleString('en-US');

    const updateCalc = () => {
        const staff = parseInt(headcountEl.value, 10) || 20;
        const hires = parseInt(hiresEl.value, 10) || 3;
        const setup = setupEl.value || 'inhouse';

        if (headcountVal) headcountVal.textContent = staff + ' staff';
        if (hiresVal) hiresVal.textContent = hires + (hires === 1 ? ' hire / mo' : ' hires / mo');

        let currentCost = 0;
        if (setup === 'inhouse') {
            currentCost = 90000 + staff * 900 + hires * 15000;
        } else if (setup === 'founder') {
            currentCost = 22000 + staff * 1200 + hires * 25000;
        } else {
            currentCost = 25000 + staff * 1100 + hires * 35000;
        }

        let planName = 'Starter (3 hires incl.)';
        let retainer = 40000;
        if (staff <= 20 && hires <= 3) {
            planName = 'Starter (3 hires incl.)';
            retainer = 40000;
        } else if (staff <= 50 && hires <= 7) {
            planName = 'Business (5–7 hires incl.)';
            retainer = 75000;
        } else {
            const raw = 40000 + Math.max(0, staff - 20) * 600 + Math.max(0, hires - 3) * 7500;
            retainer = Math.min(120000, Math.max(40000, Math.round(raw / 5000) * 5000));
            planName = 'Custom Retainer (' + hires + ' hires scoped)';
        }

        const diff = currentCost - retainer;

        if (currentCostEl) currentCostEl.textContent = fmt(currentCost);
        if (planLabelEl) planLabelEl.textContent = 'Recommended: ' + planName;
        if (emplowiseCostEl) emplowiseCostEl.textContent = fmt(retainer) + ' / mo';
        if (savingsEl) {
            const strong = document.createElement('strong');
            if (diff > 0) {
                strong.textContent = fmt(diff) + ' / mo';
                savingsEl.replaceChildren(
                    document.createTextNode('Estimated monthly saving: '),
                    strong,
                    document.createTextNode(' while moving hiring, payroll, and policies under one accountable team.')
                );
            } else {
                strong.textContent = hires + ' monthly hires';
                savingsEl.replaceChildren(
                    document.createTextNode('Predictable fixed scope covering '),
                    strong,
                    document.createTextNode(', payroll cycles, and policy governance with no hidden fees.')
                );
            }
        }
    };

    headcountEl.addEventListener('input', updateCalc);
    hiresEl.addEventListener('input', updateCalc);
    setupEl.addEventListener('change', updateCalc);
    updateCalc();
})();
