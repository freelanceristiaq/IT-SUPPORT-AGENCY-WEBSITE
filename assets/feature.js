/* Expertise toggle and review slider. Delegated, so it keeps working in Elementor. */
(function () {
  function toggle(row) {
    var open = !row.classList.contains('on');
    [].forEach.call(row.parentNode.children, function (r) { r.classList.remove('on'); r.setAttribute('aria-expanded', 'false'); });
    if (open) { row.classList.add('on'); row.setAttribute('aria-expanded', 'true'); }
    if (window.ScrollTrigger) setTimeout(function () { window.ScrollTrigger.refresh(); }, 550);
  }
  document.addEventListener('click', function (e) {
    var row = e.target.closest && e.target.closest('.ie-row');
    if (row && !e.target.closest('.ie-view, .ie-go')) toggle(row);
  });
  document.addEventListener('keydown', function (e) {
    if ((e.key === 'Enter' || e.key === ' ') && e.target.classList && e.target.classList.contains('ie-row')) { e.preventDefault(); toggle(e.target); }
  });

  function slider(box) {
    var cards = [].filter.call(box.children, function (c) { return c.classList.contains('quote'); });
    if (box.qs || cards.length < 2) return;
    box.qs = true; box.classList.add('qs');
    var n = cards.length, k = 0, hold = false, x0 = null;
    var nav = document.createElement('div'); nav.className = 'qs-nav';
    nav.innerHTML = '<button type="button" aria-label="Previous review">←</button><span></span><button type="button" aria-label="Next review">→</button>';
    box.parentNode.insertBefore(nav, box.nextSibling);
    var count = nav.querySelector('span');
    function fit() { var h = 0; cards.forEach(function (c) { h = Math.max(h, c.offsetHeight); }); box.style.height = (h + 30) + 'px'; }
    function show(i) {
      k = (i + n) % n;
      cards.forEach(function (c, j) {
        var d = (j - k + n) % n; if (d > n / 2) d -= n;
        c.dataset.pos = d === 0 ? '0' : d === 1 ? 'next' : d === -1 ? 'prev' : 'far';
        c.setAttribute('aria-hidden', d !== 0);
        c.inert = d !== 0 && Math.abs(d) > 1;
      });
      count.innerHTML = '<b>' + (k + 1) + '</b> / ' + n;
    }
    nav.firstChild.onclick = function () { show(k - 1); };
    nav.lastChild.onclick = function () { show(k + 1); };
    cards.forEach(function (c, j) { c.addEventListener('click', function () { if (c.dataset.pos !== '0') show(j); }); });
    box.addEventListener('pointerdown', function (e) { x0 = e.clientX; });
    box.addEventListener('pointerup', function (e) { if (x0 !== null && Math.abs(e.clientX - x0) > 50) show(k + (e.clientX < x0 ? 1 : -1)); x0 = null; });
    [box, nav].forEach(function (el) {
      el.addEventListener('pointerenter', function () { hold = true; });
      el.addEventListener('pointerleave', function () { hold = false; });
      el.addEventListener('focusin', function () { hold = true; });
      el.addEventListener('focusout', function () { hold = false; });
    });
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(function () { if (!hold && !document.hidden) show(k + 1); }, 6000);
    addEventListener('resize', fit);
    show(0); fit(); setTimeout(fit, 600);
  }
  function scan() { document.querySelectorAll('.hg').forEach(function (b) { if (b.querySelector(':scope > .quote')) slider(b); }); }
  var wait;
  new MutationObserver(function () { clearTimeout(wait); wait = setTimeout(scan, 200); }).observe(document.body, { childList: true, subtree: true });
  scan();
})();
