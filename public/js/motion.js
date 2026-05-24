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
          var bounds;
          var onEnter = function () { bounds = el.getBoundingClientRect(); };
          var onMove = function (e) {
            if (!bounds) bounds = el.getBoundingClientRect();
            var cx = bounds.left + bounds.width / 2;
            var cy = bounds.top + bounds.height / 2;
            var dx = (e.clientX - cx) * strength;
            var dy = (e.clientY - cy) * strength;
            gsap.to(el, { x: dx, y: dy, duration: 0.4, ease: 'power3.out' });
          };
          var onLeave = function () {
            gsap.to(el, { x: 0, y: 0, duration: 0.55, ease: 'elastic.out(1, 0.4)' });
            bounds = null;
          };
          el.addEventListener('pointerenter', onEnter);
          el.addEventListener('pointermove', onMove);
          el.addEventListener('pointerleave', onLeave);
        });
      },

      // R1 — hero ────────────────────────────────────────────────────────
      heroEnhance: function () {
        var hero = document.querySelector('.hero');
        if (!hero) return;

        // Already-visible elements: enhance with a subtle "settle" lift.
        // Hero text is painted by CSS for LCP-safety; we add a refinement
        // pass that the user perceives as polish, not a flash.
        var badge = hero.querySelector('.hero__badge');
        var title = hero.querySelector('.hero__title');
        var sub   = hero.querySelector('.hero__sub');
        var cta   = hero.querySelector('.hero__cta');
        var stats = hero.querySelectorAll('.hero__stat');

        var tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
        if (badge) tl.fromTo(badge, { y: 12, opacity: 0.85 }, { y: 0, opacity: 1, duration: 0.5 }, 0);
        if (title) tl.fromTo(title, { y: 14, opacity: 0.92 }, { y: 0, opacity: 1, duration: 0.7 }, 0.05);
        if (sub)   tl.fromTo(sub,   { y: 10, opacity: 0.9 },  { y: 0, opacity: 1, duration: 0.55 }, 0.15);
        if (cta)   tl.fromTo(cta,   { y: 10, opacity: 0.9 },  { y: 0, opacity: 1, duration: 0.5 }, 0.25);
        if (stats.length) tl.fromTo(stats, { y: 14, opacity: 0.85 }, { y: 0, opacity: 1, duration: 0.55, stagger: 0.08 }, 0.30);

        // Subtle parallax on stats while scrolling out of hero.
        if (stats.length && !mobile) {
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
        }
      },

      // (data-ar-reveal handled by main.js IO — GSAP-independent fallback.)

      // R2 — services bento 3D tilt ─────────────────────────────────────
      bentoTilt: function () {
        if (touch || mobile) return;
        var cards = document.querySelectorAll('[data-tilt]');
        if (!cards.length) return;
        var max = 8; // max tilt degrees
        cards.forEach(function (card) {
          var rect;
          var enter = function () { rect = card.getBoundingClientRect(); };
          var move = function (e) {
            if (!rect) rect = card.getBoundingClientRect();
            var px = (e.clientX - rect.left) / rect.width;
            var py = (e.clientY - rect.top)  / rect.height;
            var rx = (py - 0.5) * -2 * max;
            var ry = (px - 0.5) *  2 * max;
            card.style.setProperty('--mx', (px * 100) + '%');
            card.style.setProperty('--my', (py * 100) + '%');
            gsap.to(card, { rotateX: rx, rotateY: ry, transformPerspective: 800, duration: 0.4, ease: 'power3.out' });
          };
          var leave = function () {
            gsap.to(card, { rotateX: 0, rotateY: 0, duration: 0.6, ease: 'power3.out' });
            rect = null;
          };
          card.addEventListener('pointerenter', enter);
          card.addEventListener('pointermove',  move);
          card.addEventListener('pointerleave', leave);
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
