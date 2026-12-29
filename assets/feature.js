/* Delegated events: keeps working when Elementor re-renders a widget. */
(function () {
  function pick(row) {
    var list = row && row.parentNode;
    if (!list) return;
    [].forEach.call(list.children, function (r) { r.classList.toggle('on', r === row); });
  }
  ['pointerover', 'focusin', 'click'].forEach(function (type) {
    document.addEventListener(type, function (e) {
      if (e.target.closest) pick(e.target.closest('.ie-row'));
    });
  });
  addEventListener('scroll', function () {
    if (innerWidth < 901) return;
    document.querySelectorAll('.ie-list').forEach(function (list) {
      var b = list.getBoundingClientRect(), rows = list.children;
      if (b.bottom < 0 || b.top > innerHeight || !rows.length) return;
      var n = Math.max(0, Math.min(rows.length - 1, Math.floor((innerHeight * 0.65 - b.top) / b.height * rows.length)));
      if (list.dataset.n !== String(n)) { list.dataset.n = n; pick(rows[n]); }
    });
  }, { passive: true });
})();
