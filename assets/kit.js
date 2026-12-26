(function () {
  // Delegated events keep working when the Elementor preview re-renders a widget.
  document.addEventListener('click', function (e) {
    var b = e.target.closest('.ik-toggle');
    if (!b) return;
    var nav = b.parentNode.querySelector('.ik-nav');
    if (nav) b.setAttribute('aria-expanded', nav.classList.toggle('open'));
  });
  var bar = document.querySelector('.i360-sticky-wrap');
  if (bar) addEventListener('scroll', function () {
    var h = bar.querySelector('.ik-head'); if (h) h.classList.toggle('is-stuck', scrollY > 10);
  }, { passive: true });
})();
