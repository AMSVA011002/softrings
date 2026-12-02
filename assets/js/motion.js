/* ==========================================================================
   Softrings Group — motion engine
   Dependency-free. Respects: dashboard settings (body[data-*]), the OS
   "reduce motion" preference, and low-end devices. Everything degrades to a
   fully readable static page when disabled.
   ========================================================================== */
(function () {
  'use strict';

  var doc = document;
  var root = doc.documentElement;
  var body = doc.body;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var cfg = {
    on: body.getAttribute('data-anim-on') !== '0',
    level: body.getAttribute('data-anim') || 'standard',
    loader: body.getAttribute('data-loader') === '1',
    cursor: body.getAttribute('data-cursor') === '1',
    scrollbar: body.getAttribute('data-scrollbar') === '1',
    stickyNav: body.getAttribute('data-sticky-nav') !== '0'
  };
  var enabled = cfg.on && !reduce && cfg.level !== 'off';
  var cinematic = enabled && cfg.level === 'cinematic';
  var subtle = enabled && cfg.level === 'subtle';

  function on(el, ev, fn, opts) { el.addEventListener(ev, fn, opts || false); }

  /* -----------------------------------------------------------------------
     1. Motion readiness — prevents "flash of visible then hide"
     -------------------------------------------------------------------- */
  if (enabled) root.classList.add('motion-ready');
  else root.setAttribute('data-no-motion', '');

  if (!enabled) {
    // Nothing else to do — strip the loader right away.
    var l = doc.getElementById('siteLoader');
    if (l) l.parentNode.removeChild(l);
  }

  /* -----------------------------------------------------------------------
     2. Loading screen
     -------------------------------------------------------------------- */
  function dismissLoader() {
    var el = doc.getElementById('siteLoader');
    if (!el || el.classList.contains('is-done')) return;
    el.classList.add('is-done');
    doc.body.classList.add('is-loaded');
    window.setTimeout(function () {
      if (el && el.parentNode) el.parentNode.removeChild(el);
    }, 800);
  }
  if (enabled && cfg.loader) {
    if (doc.readyState === 'complete') {
      window.setTimeout(dismissLoader, 420);
    } else {
      on(window, 'load', function () { window.setTimeout(dismissLoader, 380); });
      // Never trap the visitor if a slow third-party resource stalls "load".
      window.setTimeout(dismissLoader, 3800);
    }
  }

  if (!enabled || subtle) return runBasics();

  /* -----------------------------------------------------------------------
     3. Scroll progress bar + header behaviour
     -------------------------------------------------------------------- */
  var progressBar = doc.querySelector('.scroll-progress span');
  var headerBar = doc.querySelector('.header-progress');
  var header = doc.getElementById('siteHeader');
  var lastY = window.scrollY || 0;
  var ticking = false;

  function onScrollFrame() {
    var y = window.scrollY || doc.documentElement.scrollTop;
    var h = doc.documentElement.scrollHeight - window.innerHeight;
    var pct = h > 0 ? Math.min(100, (y / h) * 100) : 0;
    if (progressBar) progressBar.style.width = pct + '%';
    if (headerBar) headerBar.style.width = pct + '%';

    if (header) {
      header.classList.toggle('is-scrolled', y > 12);
      /* Never tuck the header while the mobile drawer is open */
      if (cfg.stickyNav && !doc.body.classList.contains('offcanvas-open')) {
        var goingDown = y > lastY + 4;
        var nearTop = y < 140;
        header.classList.toggle('is-tucked', goingDown && !nearTop);
      }
    }

    // Parallax media
    if (cinematic || cfg.level === 'standard') {
      var medias = doc.querySelectorAll('.parallax-media');
      for (var i = 0; i < medias.length; i++) {
        var m = medias[i];
        var rect = m.getBoundingClientRect();
        if (rect.bottom < -100 || rect.top > window.innerHeight + 100) continue;
        var speed = parseFloat(m.getAttribute('data-parallax') || '0.12');
        var offset = (rect.top + rect.height / 2 - window.innerHeight / 2) * -speed;
        m.style.setProperty('--par-y', offset.toFixed(1) + 'px');
      }
    }

    lastY = y;
    ticking = false;
  }
  function requestScroll() {
    if (!ticking) { ticking = true; window.requestAnimationFrame(onScrollFrame); }
  }
  on(window, 'scroll', requestScroll, { passive: true });
  requestScroll();

  /* -----------------------------------------------------------------------
     4. Reveal engine
     -------------------------------------------------------------------- */
  var revealEls = [].slice.call(doc.querySelectorAll('.reveal'));
  // Headline splitters are observed as well so their lines can slide in.
  [].slice.call(doc.querySelectorAll('.split-ready')).forEach(function (el) {
    if (revealEls.indexOf(el) === -1) revealEls.push(el);
  });
  // Auto-stagger: children of .stagger get incremental delays (CSS handles
  // up to 8; JS covers larger grids).
  doc.querySelectorAll('.stagger').forEach(function (group) {
    [].forEach.call(group.children, function (child, i) {
      if (!child.style.getPropertyValue('--delay')) {
        child.style.setProperty('--delay', Math.min(i * 70, 560) + 'ms');
      }
    });
  });

  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('in');
        io.unobserve(entry.target);
      });
    }, { threshold: subtle ? 0.05 : 0.12, rootMargin: '0px 0px -60px 0px' });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('in'); });
  }

  /* -----------------------------------------------------------------------
     5. Hero — per-slide entrance + scroll hint
     -------------------------------------------------------------------- */
  var hero = doc.querySelector('.hero');
  function animateSlide(slide) {
    if (!slide) return;
    slide.classList.remove('hero-slide--in');
    // Force reflow so the animation restarts on every rotation.
    void slide.offsetWidth;
    slide.classList.add('hero-slide--in');
  }
  var firstSlide = doc.querySelector('.hero .carousel-item.active .hero-slide');
  animateSlide(firstSlide);
  if (hero && window.bootstrap && window.bootstrap.Carousel) {
    var carouselEl = doc.getElementById('heroCarousel');
    if (carouselEl) {
      on(carouselEl, 'slide.bs.carousel', function (e) {
        var next = e.to !== undefined ? carouselEl.querySelectorAll('.carousel-item')[e.to] : null;
        if (next) animateSlide(next.querySelector('.hero-slide'));
      });
    }
  }

  /* -----------------------------------------------------------------------
     6. Counters — run once, driven by the reveal engine so the tween always
        completes even if the element scrolls out of view mid-animation.
     -------------------------------------------------------------------- */
  var counters = [].slice.call(doc.querySelectorAll('[data-count]'));

  function runCounter(el) {
    if (el.getAttribute('data-counted') === '1') return;
    el.setAttribute('data-counted', '1');
    var raw = el.getAttribute('data-count-raw') || el.getAttribute('data-count') || el.textContent;
    el.setAttribute('data-count-raw', raw);
    var match = raw.match(/^([^\d]*)(\d[\d,]*)(.*)$/);
    if (!match) { el.textContent = raw; return; }
    var prefix = match[1];
    var target = parseInt(match[2].replace(/,/g, ''), 10);
    var suffix = match[3];
    var pad = /^0\d/.test(match[2]) ? match[2].length : 0;
    var duration = 1500;
    var began = Date.now();
    var done = false;
    function finish() {
      if (done) return;
      done = true;
      el.textContent = raw; // settle on the exact authored value
      el.classList.add('is-counted');
    }
    function tick() {
      if (done) return;
      var p = Math.min(1, (Date.now() - began) / duration);
      var eased = 1 - Math.pow(1 - p, 3);
      var value = String(Math.round(target * eased));
      if (pad) { while (value.length < pad) value = '0' + value; }
      el.textContent = prefix + value + suffix;
      if (p < 1) {
        window.setTimeout(tick, 40);
      } else {
        finish();
      }
    }
    // setTimeout (not rAF) so the tween also completes in background tabs and
    // headless browsers where rAF is throttled.
    window.setTimeout(tick, 40);
    window.setTimeout(finish, duration + 250);
  }

  if (counters.length) {
    if (!enabled || subtle) {
      // No tween in reduced/subtle mode — the authored text stays as-is.
      counters.forEach(function (el) { el.setAttribute('data-counted', '1'); });
    } else {
      // Start the moment the stat block is revealed on screen.
      counters.forEach(function (el) {
        var host = el.closest('.stat-block') || el;
        if (host.classList.contains('in')) {
          runCounter(el);
        } else {
          var mo = new MutationObserver(function () {
            if (host.classList.contains('in')) {
              mo.disconnect();
              runCounter(el);
            }
          });
          mo.observe(host, { attributes: true, attributeFilter: ['class'] });
          // Safety net for browsers without IntersectionObserver.
          window.setTimeout(function () {
            if (el.getAttribute('data-counted') !== '1') { mo.disconnect(); runCounter(el); }
          }, 6000);
        }
      });
    }
  }

  /* -----------------------------------------------------------------------
     7. Spotlight + magnetic + tilt micro-interactions
     -------------------------------------------------------------------- */
  var fine = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (fine) {
    doc.querySelectorAll('.spotlight').forEach(function (el) {
      on(el, 'pointermove', function (e) {
        var r = el.getBoundingClientRect();
        el.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 100).toFixed(1) + '%');
        el.style.setProperty('--my', ((e.clientY - r.top) / r.height * 100).toFixed(1) + '%');
      });
    });

    doc.querySelectorAll('.magnetic').forEach(function (el) {
      on(el, 'pointermove', function (e) {
        var r = el.getBoundingClientRect();
        var x = (e.clientX - r.left - r.width / 2) * 0.16;
        var y = (e.clientY - r.top - r.height / 2) * 0.22;
        el.style.setProperty('--mag-x', x.toFixed(1) + 'px');
        el.style.setProperty('--mag-y', y.toFixed(1) + 'px');
      });
      on(el, 'pointerleave', function () {
        el.style.setProperty('--mag-x', '0px');
        el.style.setProperty('--mag-y', '0px');
      });
    });

    if (cinematic) {
      doc.querySelectorAll('.tilt').forEach(function (el) {
        on(el, 'pointermove', function (e) {
          var r = el.getBoundingClientRect();
          var rx = ((e.clientY - r.top) / r.height - 0.5) * -6;
          var ry = ((e.clientX - r.left) / r.width - 0.5) * 6;
          el.style.transform = 'perspective(900px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg)';
        });
        on(el, 'pointerleave', function () { el.style.transform = ''; });
      });
    }

    if (cfg.cursor) {
      var glow = doc.querySelector('.cursor-glow');
      if (glow) {
        var gx = 0, gy = 0, cx = 0, cy = 0, raf = null;
        on(doc, 'pointermove', function (e) {
          gx = e.clientX; gy = e.clientY;
          glow.classList.add('is-on');
          if (!raf) raf = window.requestAnimationFrame(follow);
        }, { passive: true });
        function follow() {
          cx += (gx - cx) * 0.12;
          cy += (gy - cy) * 0.12;
          glow.style.transform = 'translate(' + cx.toFixed(1) + 'px,' + cy.toFixed(1) + 'px) translate(-50%,-50%)';
          raf = (Math.abs(gx - cx) > 0.4 || Math.abs(gy - cy) > 0.4) ? window.requestAnimationFrame(follow) : null;
        }
        on(doc, 'mouseleave', function () { glow.classList.remove('is-on'); });
      }
    }
  }

  /* -----------------------------------------------------------------------
     8. Headline splitting for display headings marked .split-ready
     -------------------------------------------------------------------- */
  doc.querySelectorAll('.split-ready').forEach(function (el) {
    var lines = el.innerHTML.split(/<br\s*\/?>/i);
    el.innerHTML = lines.map(function (line, i) {
      return '<span class="split-line"><span style="--wd:' + (i * 110) + 'ms">' + line + '</span></span>';
    }).join('');
  });

  /* -----------------------------------------------------------------------
     9. Back-to-top + smooth anchors
     -------------------------------------------------------------------- */
  var toTop = doc.getElementById('backToTop');
  if (toTop) {
    on(toTop, 'click', function () { window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });
    window.addEventListener('scroll', function () {
      toTop.classList.toggle('show', (window.scrollY || 0) > 620);
    }, { passive: true });
  }

  doc.querySelectorAll('a[href^="#"]').forEach(function (a) {
    var id = a.getAttribute('href');
    if (id.length < 2) return;
    var target = doc.querySelector(id);
    if (!target) return;
    on(a, 'click', function (e) {
      e.preventDefault();
      var top = target.getBoundingClientRect().top + window.scrollY - 90;
      window.scrollTo({ top: top, behavior: reduce ? 'auto' : 'smooth' });
      if (history.replaceState) history.replaceState(null, '', id);
    });
  });

  /* -----------------------------------------------------------------------
     10. Ticker-style Kolombo clock lives in site.js — nothing to do here.
     -------------------------------------------------------------------- */
  function runBasics() {
    // Subtle / disabled mode still gets the essentials.
    var toTopBtn = doc.getElementById('backToTop');
    if (toTopBtn) {
      on(toTopBtn, 'click', function () { window.scrollTo({ top: 0, behavior: 'auto' }); });
      window.addEventListener('scroll', function () {
        toTopBtn.classList.toggle('show', (window.scrollY || 0) > 620);
      }, { passive: true });
    }
  }
})();
