/* Softrings Group — public site interactions (vanilla JS, no dependencies). */
(function () {
  'use strict';

  /* Live Colombo clock (Asia/Colombo, UTC+05:30) */
  var clockEl = document.getElementById('live-clock');
  function tickClock() {
    if (!clockEl) return;
    try {
      var now = new Date();
      var fmt = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Colombo', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true
      });
      clockEl.textContent = 'Colombo ' + fmt.format(now) + ' SLST';
    } catch (e) { /* Intl timeZone unsupported — stay silent */ }
  }
  tickClock();
  setInterval(tickClock, 1000);

  /* Header state on scroll */
  var header = document.querySelector('.site-header');
  var backToTop = document.getElementById('backToTop');
  function onScroll() {
    var y = window.scrollY || 0;
    if (header) header.classList.toggle('is-scrolled', y > 10);
    if (backToTop) backToTop.classList.toggle('show', y > 600);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (backToTop) {
    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* Reveal-on-scroll (IntersectionObserver, with graceful fallback) */
  var revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('in'); });
  }

  /* FAQ accordions */
  document.querySelectorAll('[data-faq-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = document.getElementById(btn.getAttribute('aria-controls'));
      if (!target) return;
      var open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!open));
      if (open) {
        target.setAttribute('hidden', '');
      } else {
        target.removeAttribute('hidden');
      }
    });
  });

  /* Animated counters */
  var counters = document.querySelectorAll('[data-count]');
  function animateCount(el) {
    var target = parseFloat(el.getAttribute('data-count'));
    var suffix = el.getAttribute('data-suffix') || '';
    var duration = 1400;
    var start = null;
    function step(ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(target * eased) + suffix;
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  if ('IntersectionObserver' in window && counters.length) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          animateCount(entry.target);
          cio.unobserve(entry.target);
        }
      });
    }, { threshold: 0.4 });
    counters.forEach(function (el) { cio.observe(el); });
  } else {
    counters.forEach(animateCount);
  }

  /* mPOS earnings calculator */
  var calc = document.getElementById('mpos-calc');
  if (calc) {
    var reloads = document.getElementById('calc-reloads');
    var sims = document.getElementById('calc-sims');
    var phones = document.getElementById('calc-phones');
    function money(n) { return 'Rs. ' + Math.round(n).toLocaleString('en-US'); }
    function update() {
      var daily = parseFloat(reloads.value) || 0;
      var simCount = parseFloat(sims.value) || 0;
      var phoneCount = parseFloat(phones.value) || 0;
      var mpos = daily * 30 * 0.045;      /* 4.5% reload/bill commission */
      var simIncome = simCount * 350;     /* Rs.350 per activation */
      var deviceIncome = phoneCount * 2800; /* Rs.2,800 per unit */
      document.getElementById('out-reloads').textContent = money(daily) + ' / day';
      document.getElementById('out-sims').textContent = simCount + ' connections';
      document.getElementById('out-phones').textContent = phoneCount + ' units';
      document.getElementById('res-mpos').textContent = money(mpos);
      document.getElementById('res-sims').textContent = money(simIncome);
      document.getElementById('res-devices').textContent = money(deviceIncome);
      document.getElementById('res-total').textContent = money(mpos + simIncome + deviceIncome);
    }
    [reloads, sims, phones].forEach(function (el) {
      el.addEventListener('input', update);
    });
    update();
  }

  /* Branch map: pin click -> scroll to card + highlight */
  document.querySelectorAll('.map-pin').forEach(function (pin) {
    pin.addEventListener('click', function () {
      var id = pin.getAttribute('data-branch');
      if (!id) return;
      var card = document.getElementById('branch-' + id);
      document.querySelectorAll('.branch-card').forEach(function (c) { c.classList.remove('border-primary'); });
      if (card) {
        card.classList.add('border-primary');
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    });
  });

  /* Branch filters */
  var filterForm = document.getElementById('branch-filters');
  if (filterForm) {
    var provinceSel = document.getElementById('filter-province');
    var openOnly = document.getElementById('filter-open');
    var searchInput = document.getElementById('filter-search');
    function applyFilters() {
      var province = provinceSel ? provinceSel.value : '';
      var onlyOpen = openOnly ? openOnly.checked : false;
      var q = searchInput ? searchInput.value.trim().toLowerCase() : '';
      var visible = 0;
      document.querySelectorAll('[data-branch-card]').forEach(function (card) {
        var ok = true;
        if (province && card.getAttribute('data-province') !== province) ok = false;
        if (onlyOpen && card.getAttribute('data-open') !== '1') ok = false;
        if (q && card.getAttribute('data-search').indexOf(q) === -1) ok = false;
        card.style.display = ok ? '' : 'none';
        if (ok) visible++;
      });
      var countEl = document.getElementById('branch-count');
      if (countEl) countEl.textContent = visible + ' location' + (visible === 1 ? '' : 's');
      document.querySelectorAll('.map-pin').forEach(function (pin) {
        var card = document.getElementById('branch-' + pin.getAttribute('data-branch'));
        pin.style.display = (card && card.style.display !== 'none') ? '' : 'none';
      });
    }
    [provinceSel, openOnly, searchInput].forEach(function (el) {
      if (!el) return;
      el.addEventListener('input', applyFilters);
      el.addEventListener('change', applyFilters);
    });
  }
})();
