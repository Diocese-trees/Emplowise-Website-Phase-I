(function () {
  'use strict';
  function initDocsHub() {
    var btns = document.querySelectorAll('[data-tldr-toggle]');
    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-tldr-toggle');
        var panel = id ? document.getElementById(id) : null;
        if (!panel) return;
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        var next = !expanded;
        btn.setAttribute('aria-expanded', next ? 'true' : 'false');
        btn.classList.toggle('is-active', next);
        panel.hidden = !next;
        btn.textContent = next ? 'Hide TL;DR' : 'Show TL;DR';
      });
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDocsHub);
  } else {
    initDocsHub();
  }
})();
