/* Interactive custom retainer slider (PKR 40,000 to PKR 120,000) on /why-emplowise. */
(function () {
    'use strict';

    var slider = document.getElementById('custom-retainer-slider');
    if (!slider) return;

    var amountEl = document.getElementById('custom-price-display');
    var recruitEl = document.getElementById('custom-recruitments-display');
    var capEl = document.getElementById('custom-capacity-display');
    var ctaEl = document.getElementById('custom-audit-link');

    function formatPkr(value) {
        return 'PKR ' + Number(value).toLocaleString('en-US');
    }

    function computeScope(amount) {
        if (amount <= 45000) {
            return {
                hires: '3 recruitments included',
                capacity: 'Up to 20 employees · Base HR + hiring'
            };
        }
        if (amount <= 75000) {
            return {
                hires: '5–7 recruitments included',
                capacity: 'Up to 50 employees · Full HR + reviews'
            };
        }
        if (amount <= 100000) {
            return {
                hires: '8–10 recruitments included',
                capacity: '50–80 employees · Multi-team HR + AI ERP setup'
            };
        }
        return {
            hires: '10+ recruitments included',
            capacity: '80–100+ employees · Dedicated lead + Custom AI ERP'
        };
    }

    function update() {
        var val = parseInt(slider.value, 10) || 40000;
        var scope = computeScope(val);

        if (amountEl) amountEl.textContent = formatPkr(val);
        if (recruitEl) recruitEl.textContent = scope.hires;
        if (capEl) capEl.textContent = scope.capacity;
        if (ctaEl) {
            var baseHref = ctaEl.getAttribute('data-base-href') || '/free-hr-audit';
            ctaEl.setAttribute('href', baseHref + '?budget=' + val);
        }
    }

    slider.addEventListener('input', update);
    slider.addEventListener('change', update);
    update();
})();
