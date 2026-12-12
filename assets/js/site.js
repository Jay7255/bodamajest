/* BODAMAJEST - site behaviour. Everything here is an enhancement:
   all forms and links also work with JavaScript turned off. */
(function () {
  'use strict';
  var d = document;
  var root = d.documentElement;

  function $all(sel, ctx) { return Array.prototype.slice.call((ctx || d).querySelectorAll(sel)); }
  function store(key, value) {
    try {
      if (value === undefined) return localStorage.getItem(key);
      localStorage.setItem(key, value);
    } catch (e) { return null; }
    return value;
  }

  /* ---------- Theme toggle ---------- */
  var themeBtn = d.querySelector('.theme-toggle');
  var mq = window.matchMedia ? matchMedia('(prefers-color-scheme: dark)') : null;
  function theme() { return root.getAttribute('data-theme') || (mq && mq.matches ? 'dark' : 'light'); }
  function syncTheme() {
    if (!themeBtn) return;
    var dark = theme() === 'dark';
    themeBtn.setAttribute('aria-pressed', String(dark));
    themeBtn.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
  }
  if (themeBtn) {
    syncTheme();
    themeBtn.addEventListener('click', function () {
      var next = theme() === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      store('bm-theme', next);
      syncTheme();
    });
    if (mq && mq.addEventListener) mq.addEventListener('change', syncTheme);
  }

  /* ---------- Mobile navigation ---------- */
  var navBtn = d.querySelector('.nav-toggle');
  var nav = d.getElementById('site-nav');
  if (navBtn && nav) {
    navBtn.addEventListener('click', function () {
      var open = navBtn.getAttribute('aria-expanded') !== 'true';
      navBtn.setAttribute('aria-expanded', String(open));
      nav.classList.toggle('is-open', open);
    });
    d.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        navBtn.click();
        navBtn.focus();
      }
    });
  }

  /* ---------- Fade-in on scroll ---------- */
  var reveal = $all('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -6% 0px' });
    reveal.forEach(function (el) { io.observe(el); });
  } else {
    reveal.forEach(function (el) { el.classList.add('in'); });
  }

  /* ---------- Photo slideshows ---------- */
  var reduceMotion = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  $all('[data-carousel]').forEach(function (c) {
    var track = c.querySelector('.carousel-track');
    var slides = $all('.carousel-slide', c);
    var goBtns = $all('[data-carousel-go]', c);
    var pauseBtn = c.querySelector('[data-carousel-pause]');
    var delay = Number(c.getAttribute('data-autoplay')) || 0;
    var index = 0, timer = null, userPaused = false, hovering = false;
    if (slides.length < 2) return;

    function setCurrent(i) {
      index = i;
      goBtns.forEach(function (b, n) {
        if (n === i) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current');
      });
      var thumb = goBtns[i] && goBtns[i].closest('.carousel-thumbs');
      if (thumb) {
        var li = goBtns[i].parentNode;
        thumb.scrollTo({ left: li.offsetLeft - thumb.clientWidth / 2 + li.clientWidth / 2, behavior: reduceMotion ? 'auto' : 'smooth' });
      }
    }
    function goTo(i) {
      i = (i + slides.length) % slides.length;
      track.scrollTo({ left: slides[i].offsetLeft, behavior: reduceMotion ? 'auto' : 'smooth' });
      setCurrent(i);
    }

    // Keep dots in sync when people swipe
    var ticking = false;
    track.addEventListener('scroll', function () {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () {
        ticking = false;
        var i = Math.round(track.scrollLeft / track.clientWidth);
        if (i !== index && slides[i]) setCurrent(i);
      });
    }, { passive: true });

    c.querySelector('[data-carousel-prev]').addEventListener('click', function () { goTo(index - 1); restart(); });
    c.querySelector('[data-carousel-next]').addEventListener('click', function () { goTo(index + 1); restart(); });
    goBtns.forEach(function (b) {
      b.addEventListener('click', function () { goTo(Number(b.getAttribute('data-carousel-go'))); restart(); });
    });
    track.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { e.preventDefault(); goTo(index + 1); restart(); }
      if (e.key === 'ArrowLeft') { e.preventDefault(); goTo(index - 1); restart(); }
    });

    // Auto-play: never for reduced motion; pauses on hover, touch and keyboard focus
    function running() { return delay && !reduceMotion && !userPaused && !hovering && !document.hidden; }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    function restart() { stop(); if (running()) timer = setInterval(function () { goTo(index + 1); }, delay); }
    if (delay && !reduceMotion) {
      c.addEventListener('mouseenter', function () { hovering = true; stop(); });
      c.addEventListener('mouseleave', function () { hovering = false; restart(); });
      c.addEventListener('focusin', function () { hovering = true; stop(); });
      c.addEventListener('focusout', function (e) { if (!c.contains(e.relatedTarget)) { hovering = false; restart(); } });
      track.addEventListener('pointerdown', function () { userPaused = true; syncPause(); stop(); }, { passive: true });
      document.addEventListener('visibilitychange', restart);
      restart();
    } else if (pauseBtn) {
      pauseBtn.hidden = true;
    }
    function syncPause() {
      if (!pauseBtn) return;
      pauseBtn.setAttribute('aria-pressed', String(userPaused));
      pauseBtn.setAttribute('aria-label', userPaused ? 'Play slideshow' : 'Pause slideshow');
    }
    if (pauseBtn) {
      pauseBtn.addEventListener('click', function () { userPaused = !userPaused; syncPause(); restart(); });
    }
  });

  /* ---------- Click-to-load map ---------- */
  $all('[data-map-load]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var box = btn.closest('[data-map]');
      var iframe = d.createElement('iframe');
      iframe.src = box.getAttribute('data-map');
      iframe.title = 'Map showing our location';
      iframe.loading = 'lazy';
      iframe.referrerPolicy = 'no-referrer-when-downgrade';
      box.innerHTML = '';
      box.appendChild(iframe);
    });
  });

  /* ---------- Share: copy link + native share sheet ---------- */
  $all('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var text = btn.getAttribute('data-copy');
      var label = btn.querySelector('span');
      var done = function () {
        var old = label.textContent;
        label.textContent = 'Link copied!';
        setTimeout(function () { label.textContent = old; }, 2000);
      };
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(done, function () { window.prompt('Copy this link:', text); });
      } else {
        window.prompt('Copy this link:', text);
      }
    });
  });
  if (navigator.share) {
    $all('[data-native-share-wrap]').forEach(function (li) { li.hidden = false; });
    $all('[data-native-share]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        navigator.share({ title: btn.getAttribute('data-title'), url: btn.getAttribute('data-url') }).catch(function () {});
      });
    });
  }

})();
