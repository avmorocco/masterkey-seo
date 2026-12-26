/* Page « Our Work / Nos réalisations » : filtres par type d'événement. Sans JavaScript, tous les projets restent visibles. */
(function () {
  'use strict';
  var root = document.querySelector('.mkow');
  if (!root) return;

  // Photos : pas d'enregistrement par clic droit ou glisser, comme sur le reste du site.
  ['contextmenu', 'dragstart'].forEach(function (type) {
    root.addEventListener(type, function (e) {
      if (e.target.closest && e.target.closest('img, .mkow-gallery a')) e.preventDefault();
    });
  });

  var work = root.querySelector('.mkow-work');
  if (!work) return;

  // Les filtres se placent juste sous l'en-tête du site, quelle que soit sa hauteur.
  var header = document.querySelector('.main-wrapper > header') || document.querySelector('header');
  var under = 0;
  function measure() {
    var before = under;
    under = header && getComputedStyle(header).position === 'sticky' ? header.offsetHeight : 0;
    root.style.setProperty('--mkow-top', under + 'px');
    // L'en-tête change de hauteur pendant le chargement (logo, polices) : la grille reste juste dessous.
    if (before && before !== under && Math.abs(work.getBoundingClientRect().top - before) < 2) jump();
  }
  measure();
  if (header && 'ResizeObserver' in window) new ResizeObserver(measure).observe(header);

  var grid = work.querySelector('.mkow-grid');
  var band = grid.querySelector('.mkow-band');
  var cards = Array.prototype.slice.call(grid.querySelectorAll('.mkow-card'));
  var buttons = Array.prototype.slice.call(work.querySelectorAll('.mkow-filters button'));
  var status = work.querySelector('[role="status"]');
  var calm = window.matchMedia('(prefers-reduced-motion: reduce)');
  var current = '';

  // Même calcul que mkow_rows() et mkow_layout() dans inc/project.php.
  function rows(ratios, aim, max) {
    var best = [0], cut = [0], out = [], i, j, sum, cost;
    for (i = 1; i <= ratios.length; i++) {
      best[i] = Infinity;
      for (j = i - 1, sum = 0; j >= 0 && i - j <= max; j--) {
        sum += ratios[j];
        cost = best[j] + (sum - aim) * (sum - aim);
        if (cost < best[i] - 1e-9) { best[i] = cost; cut[i] = j; }
      }
    }
    for (i = ratios.length; i > 0; i = cut[i]) out.unshift(i - cut[i]);
    return out;
  }
  function share(part) { return Math.floor(part * 1e5 + 1e-6) / 1e5; }
  function ratio(card) { return parseFloat(card.dataset.r); }

  function place(list, withBand) {
    var ratios = list.map(ratio), wide = rows(ratios, 2.9, 3), at = 0, stop = 0;
    wide.forEach(function (len, n) {
      var row = list.slice(at, at + len), sum = 0;
      row.forEach(function (c) { sum += ratio(c); });
      sum = Math.max(2.4, sum);
      row.forEach(function (c) { c.style.cssText = '--r:' + ratio(c) + ';--n:' + (len - 1) + ';--s:' + share(ratio(c) / sum); });
      at += len;
      if (withBand && n < 3) stop = at;
    });
    (stop ? [list.slice(0, stop), list.slice(stop)] : [list]).forEach(function (part) {
      at = 0;
      rows(part.map(ratio), 1.7, 2).forEach(function (len) {
        if (len > 1) part.slice(at, at + len).forEach(function (c) { c.style.cssText += ';--mn:1;--ms:0.5;--mr:1'; });
        at += len;
      });
    });
    if (withBand) grid.insertBefore(band, list[stop] || null);
  }

  function show(key) {
    var withBand = !!band && (!key || band.dataset.cat === key);
    var list = cards.filter(function (c) { c.hidden = !!key && c.dataset.cat !== key; return !c.hidden; });
    current = key;
    buttons.forEach(function (b) { b.setAttribute('aria-pressed', String(b.dataset.filter === key)); });
    if (band) band.hidden = !withBand;
    place(list, withBand);
    return list.length + (withBand ? 1 : 0);
  }

  // Sans défilement animé : le site l'active partout, il se ferait interrompre par l'arrivée des photos.
  function jump() { work.scrollIntoView({ behavior: 'instant' }); }

  buttons.forEach(function (b) {
    b.addEventListener('click', function () {
      var key = b.dataset.filter, count = 0;
      if (key === current) return;
      // Si la page est déjà descendue dans la grille, on revient à son début.
      function change() { count = show(key); if (work.getBoundingClientRect().top < 0) jump(); }
      if (document.startViewTransition && !calm.matches) document.startViewTransition(change).updateCallbackDone.then(say, say);
      else { change(); say(); }
      function say() { status.textContent = count === 1 ? status.dataset.one : status.dataset.many.replace('%d', count); }
      history.replaceState(history.state, '', key ? '#' + key : location.pathname + location.search);
    });
  });

  // Liens directs : /our-work/#weddings, /fr/nos-realisations/#mariages… (les deux langues sont acceptées).
  function fromHash() {
    var hash = location.hash.slice(1), found = null;
    if (hash) buttons.forEach(function (b) { if (b.dataset.filter === hash || b.dataset.also === hash) found = b.dataset.filter; });
    return found;
  }
  function open(scroll) {
    var key = fromHash();
    if (key === null) return;
    show(key);
    if (scroll) jump();
  }
  var visit = performance.getEntriesByType ? performance.getEntriesByType('navigation')[0] : null;
  open(!visit || visit.type === 'navigate');
  window.addEventListener('hashchange', function () { open(true); });
})();
