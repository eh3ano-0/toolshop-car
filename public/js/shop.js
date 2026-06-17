/* Shop UI helpers (Bootstrap 5) */

(function () {
  // Bootstrap tooltips
  try {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (el) {
      new bootstrap.Tooltip(el);
    });
  } catch (e) {
    // ignore
  }


  // Theme (light / dark / auto)
  (function () {
    var storageKey = 'ssam-theme';

    function getPref() {
      try { return localStorage.getItem(storageKey) || 'auto'; } catch (e) { return 'auto'; }
    }

    function resolve(pref) {
      if (pref === 'light' || pref === 'dark') return pref;
      try {
        return (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
      } catch (e) {
        return 'dark';
      }
    }

    function setTheme(pref) {
      var mode = resolve(pref);
      document.documentElement.setAttribute('data-theme', mode);
      document.documentElement.setAttribute('data-bs-theme', mode);

      // Update toggle icon
      var toggle = document.getElementById('themeMenu');
      if (toggle) {
        var icon = toggle.querySelector('i');
        if (icon) {
          icon.className = 'fas ' + (mode === 'dark' ? 'fa-moon' : 'fa-sun');
          if (pref === 'auto') icon.className = 'fas fa-desktop';
        }
      }

      // Mark active item
      document.querySelectorAll('[data-theme-value]').forEach(function (btn) {
        var v = btn.getAttribute('data-theme-value');
        btn.classList.toggle('is-active', v === pref);
      });
    }

    function save(pref) {
      try { localStorage.setItem(storageKey, pref); } catch (e) {}
    }

    // init
    var pref = getPref();
    setTheme(pref);

    // click handlers
    document.querySelectorAll('[data-theme-value]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var v = btn.getAttribute('data-theme-value') || 'auto';
        save(v);
        setTheme(v);
      });
    });

    // system change
    try {
      var mq = window.matchMedia('(prefers-color-scheme: dark)');
      if (mq && mq.addEventListener) {
        mq.addEventListener('change', function () {
          if (getPref() === 'auto') setTheme('auto');
        });
      } else if (mq && mq.addListener) {
        mq.addListener(function () {
          if (getPref() === 'auto') setTheme('auto');
        });
      }
    } catch (e) {}
  })();

  // Auto dismiss alerts (session success/error)
  window.setTimeout(function () {
    document.querySelectorAll('.js-auto-dismiss').forEach(function (el) {
      el.classList.add('fade');
      window.setTimeout(function () {
        if (el && el.parentNode) el.parentNode.removeChild(el);
      }, 450);
    });
  }, 3500);

  // Smooth scroll to sections (e.g. #auth)
  document.querySelectorAll('[data-scroll-to]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var id = a.getAttribute('data-scroll-to');
      var target = document.getElementById(id);
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // Reveal animations (IntersectionObserver)
  (function () {
    var els = document.querySelectorAll('.js-reveal');
    if (!els.length) return;
    if (!('IntersectionObserver' in window)) {
      els.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }
    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 }
    );
    els.forEach(function (el) { io.observe(el); });
  })();

  // Password show/hide toggles
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var sel = btn.getAttribute('data-toggle-password');
      var input = document.querySelector(sel);
      if (!input) return;
      var isPass = input.getAttribute('type') === 'password';
      input.setAttribute('type', isPass ? 'text' : 'password');
      var icon = btn.querySelector('i');
      if (icon) {
        icon.classList.toggle('fa-eye', !isPass);
        icon.classList.toggle('fa-eye-slash', isPass);
      }
    });
  });

  // Mobile auth tabs (show only one pane)
  (function () {
    var tabs = document.querySelectorAll('[data-auth-tab]');
    var panes = document.querySelectorAll('[data-auth-pane]');
    if (!tabs.length || !panes.length) return;

    function setActive(name) {
      tabs.forEach(function (t) {
        t.classList.toggle('active', t.getAttribute('data-auth-tab') === name);
      });
      panes.forEach(function (p) {
        var isTarget = p.getAttribute('data-auth-pane') === name;
        if (window.matchMedia('(min-width: 768px)').matches) {
          // Desktop: show both
          p.style.display = '';
        } else {
          p.style.display = isTarget ? '' : 'none';
        }
      });
    }

    tabs.forEach(function (t) {
      t.addEventListener('click', function () {
        setActive(t.getAttribute('data-auth-tab'));
      });
    });

    // Initial state
    var initial = 'register';
    try {
      var ctx = new URLSearchParams(window.location.search).get('auth');
      if (ctx === 'login' || ctx === 'register') initial = ctx;
    } catch (_) {}

    // If backend validation sent auth_context (hidden input), prefer it
    var authRoot = document.getElementById('auth');
    if (authRoot) {
      var ctx2 = (authRoot.getAttribute('data-auth-context') || '').trim();
      if (ctx2 === 'login' || ctx2 === 'register') initial = ctx2;
    }

    // If we have a typical login failure flash message, switch to login
    var danger = document.querySelector('.alert.alert-danger');
    if (danger) {
      var msg = (danger.textContent || '').trim();
      if (msg.indexOf('ورودی اشتباه') !== -1) initial = 'login';
    }
    setActive(initial);

    // Keep correct state on resize
    window.addEventListener('resize', function () {
      var active = document.querySelector('[data-auth-tab].active');
      setActive(active ? active.getAttribute('data-auth-tab') : initial);
    });
  })();

  // If we have a login failure message, gently shake the login pane
  (function () {
    var danger = document.querySelector('.alert.alert-danger');
    var pane = document.querySelector('[data-auth-pane="login"]');
    if (!danger || !pane) return;
    var txt = (danger.textContent || '').trim();
    if (!txt) return;
    if (txt.indexOf('ورودی') !== -1 || txt.indexOf('ورود') !== -1) {
      window.setTimeout(function () {
        pane.classList.add('shake');
        window.setTimeout(function () {
          pane.classList.remove('shake');
        }, 450);
      }, 120);
    }
  })();

  // Header: add subtle blur/shadow after scroll
  (function () {
    var header = document.querySelector('[data-header]');
    if (!header) return;

    var ticking = false;
    function onScroll() {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(function () {
        header.classList.toggle('is-scrolled', (window.scrollY || 0) > 8);
        ticking = false;
      });
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  })();

  // Back to top button
  (function () {
    var btn = document.getElementById('toTop');
    if (!btn) return;

    function toggle() {
      var y = window.scrollY || 0;
      btn.classList.toggle('is-visible', y > 500);
    }

    window.addEventListener('scroll', toggle, { passive: true });
    toggle();

    btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  })();

  // Ripple effect for buttons
  (function () {
    var reduce = false;
    try { reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches; } catch (e) {}
    if (reduce) return;

    document.addEventListener('click', function (e) {
      var btn = e.target && e.target.closest ? e.target.closest('.btn-ripple') : null;
      if (!btn) return;

      var rect = btn.getBoundingClientRect();
      var ripple = document.createElement('span');
      ripple.className = 'ripple';

      var size = Math.max(rect.width, rect.height);
      ripple.style.width = ripple.style.height = size + 'px';
      ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
      ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';

      btn.appendChild(ripple);
      window.setTimeout(function () {
        ripple.remove();
      }, 600);
    }, { passive: true });
  })();

  // Parallax (very light) for hero media
  (function () {
    var el = document.querySelector('[data-parallax]');
    if (!el) return;

    var reduce = false;
    try { reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches; } catch (e) {}
    if (reduce) return;

    var raf = null;
    function move(px, py) {
      el.style.setProperty('--px', px + 'px');
      el.style.setProperty('--py', py + 'px');
    }

    function onMove(e) {
      if (raf) return;
      raf = window.requestAnimationFrame(function () {
        raf = null;
        var rect = el.getBoundingClientRect();
        var x = (e.clientX - rect.left) / rect.width - 0.5;
        var y = (e.clientY - rect.top) / rect.height - 0.5;
        move(x * 10, y * 10);
      });
    }

    function onLeave() { move(0, 0); }

    el.addEventListener('mousemove', onMove);
    el.addEventListener('mouseleave', onLeave);
  })();


})();
