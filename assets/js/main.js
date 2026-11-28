/* PrimeFix Electrical: small, dependency-free scripts.
   Everything works without JavaScript; these only make it nicer.
   Sections: menu, breaker panel, photo viewer, ZIP check, estimator, contact form, year. */
(function () {
  'use strict';

  var $ = function (sel, root) { return (root || document).querySelector(sel); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* --- Mobile menu -------------------------------------------------------- */
  var menuBtn = $('.menu-btn');
  var mobileNav = $('#mobile-nav');
  if (menuBtn && mobileNav) {
    var setMenu = function (open) {
      menuBtn.setAttribute('aria-expanded', String(open));
      mobileNav.classList.toggle('is-open', open);
    };
    menuBtn.addEventListener('click', function () { setMenu(menuBtn.getAttribute('aria-expanded') !== 'true'); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && menuBtn.getAttribute('aria-expanded') === 'true') { setMenu(false); menuBtn.focus(); }
    });
    $$('a', mobileNav).forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
  }

  /* --- Breaker panel (home page) ------------------------------------------
     Each breaker is a button. Flipping one shows its circuit on the directory
     card. Arrow keys move between breakers like a real panel: up/down within a
     column, left/right across. */
  var breakers = $$('.breaker[data-circuit]');
  if (breakers.length) {
    var select = function (btn) {
      breakers.forEach(function (b) { b.setAttribute('aria-pressed', String(b === btn)); });
      $$('.circuit').forEach(function (c) { c.classList.toggle('is-active', c.id === 'circuit-' + btn.getAttribute('data-circuit')); });
    };
    breakers.forEach(function (btn, i) {
      btn.addEventListener('click', function () { select(btn); });
      btn.addEventListener('keydown', function (e) {
        var step = { ArrowDown: 2, ArrowUp: -2, ArrowRight: 1, ArrowLeft: -1 }[e.key];
        if (!step) return;
        if (window.matchMedia('(max-width: 519px)').matches) step = step > 0 ? 1 : -1; // one column on phones
        var next = breakers[i + step];
        if (next) { e.preventDefault(); next.focus(); select(next); }
      });
    });
  }

  /* --- Photo viewer (native <dialog>) ------------------------------------ */
  var dialog = $('.lightbox');
  if (dialog && typeof dialog.showModal === 'function') {
    var big = $('img', dialog);
    var caption = $('p', dialog);
    var opener = null;
    $$('.gallery button[data-full]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var img = $('img', btn);
        big.src = btn.getAttribute('data-full');
        big.alt = img ? img.alt : '';
        caption.textContent = ($('figcaption', btn) || {}).textContent || '';
        opener = btn;
        dialog.showModal();
      });
    });
    dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.close(); });
    dialog.addEventListener('close', function () { if (opener) opener.focus(); });
  }
  if (dialog && typeof dialog.showModal !== 'function') {
    // Older browsers without <dialog>: open the photo itself.
    $$('.gallery button[data-full]').forEach(function (btn) {
      btn.addEventListener('click', function () { window.location.href = btn.getAttribute('data-full'); });
    });
  }

  /* --- Do we cover your ZIP? ---------------------------------------------- */
  var zipForm = $('#zipCheck');
  if (zipForm) {
    var COVERED = [
      '78701', '78702', '78703', '78704', '78705', '78721', '78722', '78723',
      '78724', '78725', '78731', '78735', '78741', '78742', '78744', '78745',
      '78746', '78747', '78748', '78749', '78751', '78752', '78753', '78754',
      '78756', '78757', '78758', '78759', '78660', '78664', '78613', '78734',
      '78738', '78610', '78640'
    ];
    var zipInput = $('#zip', zipForm);
    var zipResult = $('#zipResult');
    zipForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var value = zipInput.value.replace(/\D/g, '').slice(0, 5);
      zipInput.value = value;
      zipResult.classList.remove('is-yes', 'is-no');
      if (value.length !== 5) {
        zipResult.textContent = 'Enter a five-digit ZIP code.';
        zipResult.classList.add('is-no');
        zipInput.focus();
      } else if (COVERED.indexOf(value) !== -1) {
        zipResult.textContent = 'Yes, ' + value + ' is on our regular routes. Visits come in two-hour windows, and emergencies aim for 60 minutes.';
        zipResult.classList.add('is-yes');
      } else {
        zipResult.textContent = value + ' isn’t on a regular route, but we can often still come. Call (512) 555-0184 and we’ll tell you straight.';
        zipResult.classList.add('is-no');
      }
    });
  }

  /* --- Cost estimator (services page) ------------------------------------ */
  var estimator = $('#estimator');
  if (estimator) {
    var JOBS = {
      fault:      { min: 189,  max: 420,   label: 'Fault finding',           note: 'Dead circuits, tripping breakers and faults that come and go. Includes a full circuit trace and the cause in writing.' },
      panel:      { min: 1750, max: 4200,  label: 'Panel or service upgrade', note: '200A service change with permit, inspection and utility coordination. Meter base and grounding included.' },
      ev:         { min: 850,  max: 2100,  label: 'EV charger install',       note: 'Level 2 charger on a dedicated 240V circuit with up to 40 ft of cable. The charger itself is extra.' },
      lighting:   { min: 320,  max: 1600,  label: 'Lighting project',         note: 'Recessed lights, pendants or outdoor lighting, with drywall patching and dimmer included.' },
      rewire:     { min: 6500, max: 16000, label: 'Whole-home rewire',        note: 'Full rewire of a house with permit, inspection and removal of the old wiring.' },
      smart:      { min: 450,  max: 2400,  label: 'Smart home',               note: 'Switches, sensors, thermostats and control wiring, with setup and app pairing.' },
      commercial: { min: 240,  max: 1800,  label: 'Commercial service call',  note: 'Tenant improvements, three-phase circuits, emergency lighting and maintenance visits.' },
      unsure:     { min: 129,  max: 480,   label: 'Diagnostic visit',         note: 'We find it before we price it. The $129 diagnostic is credited when you approve the repair.' }
    };
    var PROPERTY = { home: { f: 1, label: 'Single-family home' }, townhome: { f: 0.94, label: 'Townhome or condo' }, commercial: { f: 1.3, label: 'Commercial space' } };
    var URGENCY = { standard: { f: 1, label: 'Next available' }, thisweek: { f: 1.08, label: 'This week' }, emergency: { f: 1.4, label: 'Emergency, right now' } };
    var dollars = function (n) { return '$' + Math.round(n).toLocaleString('en-US'); };
    var round5 = function (n) { return Math.round(n / 5) * 5; };
    var job = $('#estJob'), prop = $('#estProperty'), urg = $('#estUrgency');
    var out = { range: $('#estRange'), job: $('#estJobOut'), prop: $('#estPropOut'), urg: $('#estUrgOut'), note: $('#estNote'), send: $('#estSend') };
    var update = function () {
      var j = JOBS[job.value] || JOBS.unsure, p = PROPERTY[prop.value] || PROPERTY.home, u = URGENCY[urg.value] || URGENCY.standard;
      var m = p.f * u.f;
      out.range.textContent = dollars(round5(j.min * m)) + ' to ' + dollars(round5(j.max * m));
      out.job.textContent = j.label; out.prop.textContent = p.label; out.urg.textContent = u.label; out.note.textContent = j.note;
      out.send.href = 'contact.html?job=' + encodeURIComponent(job.value) + '&property=' + encodeURIComponent(prop.value) + '&urgency=' + encodeURIComponent(urg.value);
    };
    [job, prop, urg].forEach(function (el) { el.addEventListener('change', update); });
    estimator.addEventListener('submit', function (e) { e.preventDefault(); update(); });
    update();
  }

  /* --- Contact page: today's hours, prefill, validation ------------------ */
  var today = String(new Date().getDay());
  $$('.hours [data-day]').forEach(function (row) { if (row.getAttribute('data-day') === today) row.classList.add('is-today'); });

  var params = new URLSearchParams(window.location.search);
  var service = $('#service');
  if (service) {
    var JOB_TO_SERVICE = { fault: 'emergency', panel: 'panel', ev: 'ev', lighting: 'lighting', rewire: 'panel', smart: 'smart', commercial: 'commercial', unsure: 'other' };
    var has = function (v) { return $$('option', service).some(function (o) { return o.value === v; }); };
    var want = params.get('service') || JOB_TO_SERVICE[params.get('job')];
    if (want && has(want)) service.value = want;
    var timing = $('#timing');
    if (timing && params.get('urgency') === 'emergency') timing.value = 'today';
    var message = $('#message');
    if (message && !message.value) {
      var lines = [];
      if (params.get('plan')) lines.push('I’m interested in the ' + params.get('plan').replace(/[^a-z-]/gi, '') + ' Power Care plan.');
      if (params.get('job')) lines.push('From the website estimator: ' + [params.get('job'), params.get('property'), params.get('urgency')].join(', ').replace(/[^a-z, -]/gi, '') + '.');
      if (lines.length) message.value = lines.join('\n');
    }
  }

  var form = $('#contactForm');
  if (form) {
    var fields = $$('input[required], select[required], textarea[required], input[type="tel"]', form);
    var clear = function (f) {
      f.removeAttribute('aria-invalid');
      var err = document.getElementById(f.id + '-error');
      if (err) err.remove();
    };
    var show = function (f, msg) {
      f.setAttribute('aria-invalid', 'true');
      var err = document.createElement('p');
      err.className = 'field__error'; err.id = f.id + '-error'; err.textContent = msg;
      (f.closest('.field') || f.closest('.consent') || f.parentNode).appendChild(err);
      f.setAttribute('aria-describedby', err.id);
    };
    var check = function (f) {
      if (f.validity.valueMissing) return f.type === 'checkbox' ? 'Tick this box so we can contact you about the request.' : 'Fill in this field.';
      if (f.validity.typeMismatch && f.type === 'email') return 'Enter an email address like name@example.com.';
      if (f.id === 'zip' && !/^\d{5}$/.test(f.value)) return 'Enter a five-digit ZIP code.';
      if (f.type === 'tel' && f.value.replace(/\D/g, '').length < 10) return 'Enter a phone number with area code, so we can call you back.';
      return '';
    };
    fields.forEach(function (f) { f.addEventListener('input', function () { clear(f); }); f.addEventListener('change', function () { clear(f); }); });
    form.addEventListener('submit', function (e) {
      var first = null;
      fields.forEach(function (f) { clear(f); var msg = check(f); if (msg) { show(f, msg); first = first || f; } });
      if (first) {
        e.preventDefault();
        first.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
        first.focus({ preventScroll: true });
      }
    });
  }

  /* --- Footer year -------------------------------------------------------- */
  $$('[data-year]').forEach(function (el) { el.textContent = String(new Date().getFullYear()); });
})();
