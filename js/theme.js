/* Toggle clicks, labels and persistence only. The palette itself is applied
   before first paint by the inline bootstrap in <head> (see
   App\Support\ThemeBootstrap), so nothing here can cause a light flash. */
(function () {
    'use strict';

    var KEY = 'emplowise:theme';
    var root = document.documentElement;
    var media = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

    function stored() {
        try {
            var value = window.localStorage.getItem(KEY);
            return value === 'amoled' || value === 'dark' || value === 'light' ? value : null;
        } catch (error) {
            return null;
        }
    }

    function current() {
        if (root.getAttribute('data-theme') !== 'dark') return 'light';
        return root.getAttribute('data-amoled') === '1' ? 'amoled' : 'dark';
    }

    function nextTheme(theme) {
        if (theme === 'light') return 'amoled';
        if (theme === 'amoled') return 'dark';
        return 'light';
    }

    function paintMeta(theme) {
        var meta = document.querySelector('meta[name="theme-color"]');
        if (!meta) return;
        meta.setAttribute('content', theme === 'amoled' ? '#000000' : (theme === 'dark' ? '#090E0C' : '#065F46'));
    }

    function sync(theme) {
        var isDarkOrAmoled = theme === 'dark' || theme === 'amoled';
        var target = nextTheme(theme);

        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            button.setAttribute('aria-pressed', isDarkOrAmoled ? 'true' : 'false');
            button.setAttribute('data-theme-current', theme);
            var nextLabel = button.getAttribute('data-label-' + target) || '';
            button.setAttribute('aria-label', nextLabel);
            if (nextLabel) button.setAttribute('title', nextLabel);

            var text = button.getAttribute('data-text-' + target);
            if (text) {
                var label = button.querySelector('[data-theme-text]');
                if (label) label.textContent = text;
            }
        });
    }

    var switchRaf = 0;

    function apply(theme, persist) {
        if (persist) {
            root.classList.add('is-theme-switching');
        }

        if (theme === 'amoled') {
            root.setAttribute('data-theme', 'dark');
            root.setAttribute('data-amoled', '1');
        } else if (theme === 'dark') {
            root.setAttribute('data-theme', 'dark');
            root.removeAttribute('data-amoled');
        } else {
            root.removeAttribute('data-theme');
            root.removeAttribute('data-amoled');
        }

        paintMeta(theme);
        sync(theme);

        if (persist) {
            void root.offsetWidth;
            if (switchRaf && window.cancelAnimationFrame) {
                window.cancelAnimationFrame(switchRaf);
            }
            if (window.requestAnimationFrame) {
                switchRaf = window.requestAnimationFrame(function () {
                    switchRaf = window.requestAnimationFrame(function () {
                        root.classList.remove('is-theme-switching');
                        switchRaf = 0;
                    });
                });
            } else {
                root.classList.remove('is-theme-switching');
            }

            try {
                window.localStorage.setItem(KEY, theme);
            } catch (error) {
                /* Private mode: the choice still applies for this page view. */
            }
        }
    }

    // Label the buttons and reconcile the meta tag with the bootstrap choice.
    apply(current(), false);

    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-theme-toggle]');
        if (!button) return;
        event.preventDefault();
        apply(nextTheme(current()), true);
    });

    // Follow the OS setting only while the visitor has not chosen explicitly.
    if (media) {
        var onChange = function () {
            if (!stored()) apply(media.matches ? 'dark' : 'light', false);
        };
        if (media.addEventListener) media.addEventListener('change', onChange);
        else if (media.addListener) media.addListener(onChange);
    }

    window.Emplowise = window.Emplowise || {};
    window.Emplowise.theme = {
        get: current,
        set: function (theme) { apply(theme, true); }
    };
})();
