(function () {
  'use strict';
  function initCarousel() {
    var track = document.getElementById('looks-track');
    var prev = document.getElementById('looks-prev');
    var next = document.getElementById('looks-next');
    if (!track || !prev || !next) return;
    function step() {
      var card = track.querySelector('.look-card');
      return card ? Math.round(card.getBoundingClientRect().width + 20) : 480;
    }
    prev.addEventListener('click', function () {
      track.scrollBy({ left: -step(), behavior: 'smooth' });
    });
    next.addEventListener('click', function () {
      track.scrollBy({ left: step(), behavior: 'smooth' });
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCarousel);
  } else {
    initCarousel();
  }
})();
