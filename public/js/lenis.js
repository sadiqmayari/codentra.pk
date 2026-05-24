/**
 * Codentra — lenis.js  (Aurora redesign, R0)
 *
 * Loads vendored Lenis and starts a single instance. Desktop only (gated by
 * the caller in motion.js). Skip on reduced-motion and small viewports.
 *
 * Lenis is a smooth-scroll lib that converts native scroll into lerp'd
 * transform — used by the rest of the motion layer so ScrollTrigger scrubs
 * stay smooth. ~6KB gz.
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
      // Lenis defaults handle touch correctly; we still bail on touch above.
    });
    function raf(time) {
      lenis.raf(time);
      requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    // Hook ScrollTrigger so scrubs follow the lerp'd scroll position.
    if (window.ScrollTrigger) {
      lenis.on('scroll', window.ScrollTrigger.update);
      if (window.gsap) {
        window.gsap.ticker.add(function (time) { lenis.raf(time * 1000); });
        window.gsap.ticker.lagSmoothing(0);
      }
    }

    window.__codentraLenis = lenis;
  };
  s.onerror = function () { /* non-fatal */ };
  document.head.appendChild(s);
})();
