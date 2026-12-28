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
        btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        panel.hidden = expanded;
        btn.textContent = expanded ? 'Show TL;DR' : 'Hide TL;DR';
      });
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDocsHub);
  } else {
    initDocsHub();
  }
})();
