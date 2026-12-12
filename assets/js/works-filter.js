/* "Our work" page: search and tag filter, done in the browser.
   Without JavaScript every project is simply listed. */
(function () {
  'use strict';
  var form = document.querySelector('[data-works-filter]');
  if (!form) return;
  var cards = Array.prototype.slice.call(document.querySelectorAll('[data-work]'));
  var count = document.querySelector('[data-works-count]');
  var empty = document.querySelector('[data-works-empty]');
  var q = form.elements.q;
  var tag = form.elements.tag;

  var params = new URLSearchParams(location.search);
  if (params.get('tag')) tag.value = params.get('tag');
  if (params.get('q')) q.value = params.get('q');

  function apply() {
    var words = q.value.toLowerCase().split(/\s+/).filter(Boolean);
    var t = tag.value;
    var shown = 0;
    cards.forEach(function (card) {
      var text = card.getAttribute('data-search');
      var tags = ' ' + card.getAttribute('data-tags') + ' ';
      var ok = (!t || tags.indexOf(' ' + t + ' ') !== -1) && words.every(function (w) { return text.indexOf(w) !== -1; });
      card.hidden = !ok;
      if (ok) { shown++; card.classList.add('in'); }
    });
    count.textContent = shown + (shown === 1 ? ' project' : ' projects') + (q.value.trim() ? ' matching "' + q.value.trim() + '"' : '');
    empty.hidden = shown !== 0;

    // Keep the address bar in step, so a filtered view can be shared
    var p = new URLSearchParams();
    if (t) p.set('tag', t);
    if (q.value.trim()) p.set('q', q.value.trim());
    history.replaceState(null, '', location.pathname + (p.toString() ? '?' + p : ''));
  }

  form.addEventListener('submit', function (e) { e.preventDefault(); apply(); });
  q.addEventListener('input', apply);
  tag.addEventListener('change', apply);
  form.addEventListener('reset', function () { setTimeout(apply, 0); });
  if (q.value || tag.value) apply();
})();
