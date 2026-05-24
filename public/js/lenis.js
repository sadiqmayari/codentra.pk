/**
 * Codentra — lenis.js  (Aurora redesign — R3.1 fix)
 *
 * Smooth-scroll bootstrap. Desktop only (caller in motion.js short-circuits
 * mobile/touch). Skip on reduced-motion.
 *
 * IMPORTANT: Lenis must be driven by EXACTLY ONE raf source per frame. The
 * previous version double-drove it (manual raf + gsap.ticker), which caused
 * the scroll position to advance twice per frame — every ScrollTrigger
 * scrub (progress bar, parallax, pin-scroll) jittered.
 *
 * Current strategy: prefer gsap.ticker when GSAP is present (unified timing
 * with all motion scenes); fall back to manual raf only if GSAP fails to
 * load within ~3s.
 */
(function () {
  'use strict';

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (window.matchMedia('(max-width: 767.98px)').matches) return;
  if (window.__codentraLenisStarted) return;
  window.__codentraLenisStarted = true;

  var s = document.createElement('script');
  s.src = '/public/vendor/lenis/lenis.min.js';
  s.async = true;
  s.onload = function () {
    if (typeof window.Lenis !== 'function') return;
    var lenis = new window.Lenis({
      lerp: 0.1,
      smoothWheel: true,
    });
    window.__codentraLenis = lenis;

    var attached = false;
    var deadline = Date.now() + 3000;

    function attach() {
      if (attached) return;

      if (window.gsap) {
        // GSAP path: single ticker drives both. ScrollTrigger.update wired
        // off the lenis 'scroll' event so scrubs follow the lerp'd position.
        attached = true;
        window.gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
        window.gsap.ticker.lagSmoothing(0);
        if (window.ScrollTrigger) {
          lenis.on('scroll', window.ScrollTrigger.update);
          window.ScrollTrigger.refresh();
        }
        return;
      }

      if (Date.now() < deadline) {
        setTimeout(attach, 50);
        return;
      }

      // Fallback path (no GSAP after 3s): standalone raf loop. Still one
      // driver — never both.
      attached = true;
      (function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
      })(performance.now());
    }

    attach();
  };
  s.onerror = function () { /* non-fatal */ };
  document.head.appendChild(s);
})();
