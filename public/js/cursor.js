/**
 * Codentra — cursor.js  (Aurora redesign, R0/R1)
 *
 * Custom cursor for desktop (non-touch) pointers. Renders a small teal dot
 * that scales up to an outlined ring when hovering interactive elements.
 * Mix-blend-mode: screen so it reads as a glow on the dark palette.
 *
 * Hidden via CSS on `(hover: none)` or `(pointer: coarse)`. JS short-circuits
 * the same way for safety.
 */
(function () {
  'use strict';

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (window.matchMedia('(hover: none), (pointer: coarse)').matches) return;

  if (document.querySelector('.ar-cursor')) return; // idempotent

  var dot = document.createElement('div');
  dot.className = 'ar-cursor';
  dot.setAttribute('aria-hidden', 'true');
  document.body.appendChild(dot);

  var x = -100, y = -100;
  var tx = -100, ty = -100;
  var rafId = 0;
  var active = false;

  function loop() {
    // Lerp toward target for buttery feel
    tx += (x - tx) * 0.22;
    ty += (y - ty) * 0.22;
    dot.style.transform = 'translate3d(' + tx + 'px,' + ty + 'px,0)';
    rafId = requestAnimationFrame(loop);
  }

  document.addEventListener('pointermove', function (e) {
    x = e.clientX; y = e.clientY;
    if (!active) {
      active = true;
      dot.classList.add('is-active');
      rafId = requestAnimationFrame(loop);
    }
  }, { passive: true });

  document.addEventListener('pointerleave', function () {
    dot.classList.remove('is-active');
  });

  // Hover detection — any clickable / focusable element grows the ring.
  var hoverSelector = 'a, button, [role="button"], [data-magnetic], input, textarea, select, summary, .card';
  document.addEventListener('pointerover', function (e) {
    if (e.target.closest && e.target.closest(hoverSelector)) {
      dot.classList.add('is-hovering');
    }
  });
  document.addEventListener('pointerout', function (e) {
    if (e.target.closest && e.target.closest(hoverSelector)) {
      dot.classList.remove('is-hovering');
    }
  });

  // Hide when tab loses focus
  document.addEventListener('visibilitychange', function () {
    if (document.hidden) {
      dot.classList.remove('is-active');
      cancelAnimationFrame(rafId);
      active = false;
    }
  });
})();
