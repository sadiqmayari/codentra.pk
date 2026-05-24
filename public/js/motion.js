/**
 * Codentra — motion.js  (Aurora redesign, R0/R1)
 *
 * Central GSAP + ScrollTrigger scene manager. Loads vendor libs lazily after
 * window.load, then registers all motion scenes. Gated by prefers-reduced-motion.
 *
 * Architecture (mirrors the Three.js deferral pattern in layouts/main.php):
 *   1. Plain <script defer> entry — runs after HTML parsed
 *   2. Listens for window.load
 *   3. requestIdleCallback (with 1500ms timeout fallback) → boot()
 *   4. boot() injects gsap.min.js + ScrollTrigger.min.js (parallel)
 *   5. Once both load, registerScenes() runs
 *
 * Every scene is named in the `scenes` object so we have one place to grep
 * when something feels broken or needs disabling. See docs/motion-inventory.md.
 */
(function () {
  'use strict';

  if (window.__codentraMotionBooted) return;
  window.__codentraMotionBooted = true;

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var mobile = window.matchMedia('(max-width: 767.98px)').matches;
  var touch  = window.matchMedia('(hover: none), (pointer: coarse)').matches;

  if (reduce) {
    // Still wire the scroll-progress bar as a static element (display:none via CSS),
    // and do nothing else. CSS-driven reveals in style.css still play instantly.
    return;
  }

  // ── Vendor loader ──────────────────────────────────────────────────────
  function loadScript(src) {
    return new Promise(function (resolve, reject) {
      var s = document.createElement('script');
      s.src = src;
      s.async = true;
      s.onload = function () { resolve(); };
      s.onerror = function () { reject(new Error('Failed to load ' + src)); };
      document.head.appendChild(s);
    });
  }

  function boot() {
    Promise.all([
      loadScript('/public/vendor/gsap/gsap.min.js'),
      loadScript('/public/vendor/gsap/ScrollTrigger.min.js'),
    ])
      .then(registerScenes)
      .catch(function (err) {
        // Graceful failure — CSS fallbacks already showed everything.
        if (window.console) console.warn('[motion] vendor load failed:', err);
      });

    // Lenis + cursor are independent of GSAP and gated by environment.
    if (!mobile && !touch) {
      loadScript('/public/js/lenis.js?v=' + (window.__assetVer || ''))
        .catch(function () {/* non-fatal */});
      loadScript('/public/js/cursor.js?v=' + (window.__assetVer || ''))
        .catch(function () {/* non-fatal */});
    }

    // Aurora canvas — desktop + mobile, but skipped if reduced-motion (already exited)
    loadScript('/public/js/aurora.js?v=' + (window.__assetVer || ''))
      .catch(function () {/* non-fatal */});
  }

  // ── Scene catalogue ────────────────────────────────────────────────────
  function registerScenes() {
    var gsap = window.gsap;
    var ScrollTrigger = window.ScrollTrigger;
    if (!gsap || !ScrollTrigger) return;
    gsap.registerPlugin(ScrollTrigger);

    var scenes = {
      // R1 — site-wide ───────────────────────────────────────────────────
      scrollProgress: function () {
        var bar = document.querySelector('.ar-scroll-progress');
        if (!bar) return;
        gsap.to(bar, {
          width: '100%',
          ease: 'none',
          scrollTrigger: {
            trigger: document.documentElement,
            start: 'top top',
            end: 'bottom bottom',
            scrub: 0.2,
          },
        });
      },

      magneticCta: function () {
        if (touch) return;
        var els = document.querySelectorAll('[data-magnetic]');
        if (!els.length) return;
        var strength = 0.35;

        els.forEach(function (el) {
          // Cached setters — one tween per axis, no per-event tween churn.
          var setX = gsap.quickTo(el, 'x', { duration: 0.4, ease: 'power3.out' });
          var setY = gsap.quickTo(el, 'y', { duration: 0.4, ease: 'power3.out' });
          var bounds = null;
          var queued = false;
          var lastX = 0, lastY = 0;

          var flush = function () {
            queued = false;
            if (!bounds) return;
            var cx = bounds.left + bounds.width / 2;
            var cy = bounds.top + bounds.height / 2;
            setX((lastX - cx) * strength);
            setY((lastY - cy) * strength);
          };

          el.addEventListener('pointerenter', function () {
            bounds = el.getBoundingClientRect();
          });
          el.addEventListener('pointermove', function (e) {
            lastX = e.clientX; lastY = e.clientY;
            if (!queued) {
              queued = true;
              requestAnimationFrame(flush);
            }
          });
          el.addEventListener('pointerleave', function () {
            // Elastic snap-back via a one-shot gsap.to (allowed — fires once on leave).
            gsap.to(el, { x: 0, y: 0, duration: 0.55, ease: 'elastic.out(1, 0.4)', overwrite: 'auto' });
            bounds = null;
          });
        });
      },

      // R1/R3.1 — hero stat parallax ONLY ──────────────────────────────
      // (Previous heroEnhance fromTo timeline was removed: main.js IO
      //  already animates [data-reveal] elements via CSS transition. The
      //  GSAP layer was running ~1.5s later and forcibly re-animating the
      //  already-settled hero, causing visible drop-and-rebound flicker.)
      heroStatParallax: function () {
        if (mobile) return;
        var hero  = document.querySelector('.hero');
        if (!hero) return;
        var stats = hero.querySelectorAll('.hero__stat');
        if (!stats.length) return;

        gsap.to(stats, {
          y: -20,
          ease: 'none',
          scrollTrigger: {
            trigger: hero,
            start: 'top top',
            end: 'bottom top',
            scrub: 0.4,
          },
        });
      },

      // (data-ar-reveal handled by main.js IO — GSAP-independent fallback.)

      // R2 — services bento 3D tilt (rAF-throttled, R3.1 fix) ──────────
      // Previous version spawned a fresh gsap.to() on every pointermove
      // (~100Hz). Now we batch updates per animation frame and use
      // gsap.quickTo for fast cached setters — no per-event tween creation.
      bentoTilt: function () {
        if (touch || mobile) return;
        var cards = document.querySelectorAll('[data-tilt]');
        if (!cards.length) return;
        var max = 8; // max tilt degrees

        cards.forEach(function (card) {
          // Cached setters: faster than gsap.to(...) per event.
          var setRX = gsap.quickTo(card, 'rotateX', { duration: 0.4, ease: 'power3.out' });
          var setRY = gsap.quickTo(card, 'rotateY', { duration: 0.4, ease: 'power3.out' });
          // Perspective only needs to be set once.
          gsap.set(card, { transformPerspective: 800, transformStyle: 'preserve-3d' });

          var rect = null;
          var queued = false;
          var lastX = 0, lastY = 0;

          var flush = function () {
            queued = false;
            if (!rect) return;
            var px = (lastX - rect.left) / rect.width;
            var py = (lastY - rect.top)  / rect.height;
            var rx = (py - 0.5) * -2 * max;
            var ry = (px - 0.5) *  2 * max;
            card.style.setProperty('--mx', (px * 100) + '%');
            card.style.setProperty('--my', (py * 100) + '%');
            setRX(rx);
            setRY(ry);
          };

          card.addEventListener('pointerenter', function () {
            rect = card.getBoundingClientRect();
          });
          card.addEventListener('pointermove', function (e) {
            lastX = e.clientX; lastY = e.clientY;
            if (!queued) {
              queued = true;
              requestAnimationFrame(flush);
            }
          });
          card.addEventListener('pointerleave', function () {
            setRX(0); setRY(0);
            rect = null;
          });
        });
      },

      // R2 — marquee pause when offscreen ───────────────────────────────
      marqueePauseOffscreen: function () {
        var strips = document.querySelectorAll('[data-ar-marquee]');
        if (!strips.length || !('IntersectionObserver' in window)) return;
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            e.target.classList.toggle('is-paused', !e.isIntersecting);
          });
        }, { threshold: 0 });
        strips.forEach(function (s) { io.observe(s); });
      },

      // R2 — horizontal pin-scroll process (desktop ≥1024 only) ─────────
      processHorizontal: function () {
        if (mobile) return;
        if (!window.matchMedia('(min-width: 1024px)').matches) return;

        var pin   = document.querySelector('[data-ar-process]');
        if (!pin) return;
        var track = pin.querySelector('.ar-process__track');
        if (!track) return;

        var getDistance = function () {
          return Math.max(0, track.scrollWidth - window.innerWidth + 64);
        };

        gsap.to(track, {
          x: function () { return -getDistance(); },
          ease: 'none',
          scrollTrigger: {
            trigger: pin,
            start: 'top top',
            end: function () { return '+=' + getDistance(); },
            pin: true,
            scrub: 0.6,
            anticipatePin: 1,
            invalidateOnRefresh: true,
          },
        });
      },

      // R1 — counters ────────────────────────────────────────────────────
      counterUp: function () {
        var nodes = document.querySelectorAll('[data-counter]');
        if (!nodes.length) return;
        nodes.forEach(function (el) {
          var target = parseFloat(el.dataset.counter);
          if (isNaN(target)) return;
          var suffix = el.dataset.counterSuffix || '';
          var obj = { val: 0 };
          ScrollTrigger.create({
            trigger: el,
            start: 'top 85%',
            once: true,
            onEnter: function () {
              gsap.to(obj, {
                val: target,
                duration: 1.4,
                ease: 'power2.out',
                onUpdate: function () {
                  el.textContent = Math.round(obj.val) + suffix;
                },
              });
            },
          });
        });
      },
    };

    // Run them all.
    Object.keys(scenes).forEach(function (k) {
      try { scenes[k](); } catch (e) {
        if (window.console) console.warn('[motion] scene ' + k + ' failed:', e);
      }
    });

    // Refresh once after all assets settle.
    window.addEventListener('load', function () { ScrollTrigger.refresh(); }, { once: true });
  }

  // ── Schedule boot ──────────────────────────────────────────────────────
  function schedule() {
    if ('requestIdleCallback' in window) {
      window.requestIdleCallback(boot, { timeout: 1500 });
    } else {
      setTimeout(boot, 100);
    }
  }

  if (document.readyState === 'complete') {
    schedule();
  } else {
    window.addEventListener('load', schedule, { once: true });
  }
})();
