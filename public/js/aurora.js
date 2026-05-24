/**
 * Codentra — aurora.js  (Aurora redesign, R0/R1)
 *
 * Canvas2D animated blobs for the hero background. Lightweight, GPU-friendly,
 * pauses offscreen + when tab hidden. Sized to fit `.ar-aurora` element.
 *
 * Drawn behind the (existing) Three.js layer — Three.js opacity-fades on top.
 * No external dependencies. ~3KB gz target.
 */
(function () {
  'use strict';

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var canvas = document.querySelector('.ar-aurora');
  if (!canvas || !canvas.getContext) return;

  var ctx = canvas.getContext('2d', { alpha: true });
  var dpr = Math.min(window.devicePixelRatio || 1, 1.5);
  var W = 0, H = 0;
  var running = true;
  var rafId = 0;

  // Three drifting blobs. Each blob has a position, velocity, radius, and color.
  var blobs = [
    { x: 0.2, y: 0.3, vx:  0.00018, vy:  0.00014, r: 0.55, hue: 'rgba(42,157,143,0.55)'  },
    { x: 0.8, y: 0.7, vx: -0.00015, vy: -0.00012, r: 0.50, hue: 'rgba(79,93,117,0.45)'   },
    { x: 0.55, y: 0.85, vx: 0.00010, vy: -0.00009, r: 0.32, hue: 'rgba(244,162,97,0.22)' },
  ];

  function resize() {
    var rect = canvas.getBoundingClientRect();
    W = rect.width  * dpr;
    H = rect.height * dpr;
    canvas.width  = W;
    canvas.height = H;
  }

  function draw() {
    if (!running) return;
    ctx.clearRect(0, 0, W, H);
    ctx.globalCompositeOperation = 'lighter';

    blobs.forEach(function (b) {
      b.x += b.vx;
      b.y += b.vy;
      if (b.x < 0.05 || b.x > 0.95) b.vx *= -1;
      if (b.y < 0.05 || b.y > 0.95) b.vy *= -1;

      var px = b.x * W;
      var py = b.y * H;
      var radius = b.r * Math.min(W, H);

      var g = ctx.createRadialGradient(px, py, 0, px, py, radius);
      g.addColorStop(0, b.hue);
      g.addColorStop(1, 'rgba(10,28,40,0)');
      ctx.fillStyle = g;
      ctx.beginPath();
      ctx.arc(px, py, radius, 0, Math.PI * 2);
      ctx.fill();
    });

    rafId = requestAnimationFrame(draw);
  }

  function start() {
    if (running && rafId) return;
    running = true;
    rafId = requestAnimationFrame(draw);
  }
  function stop() {
    running = false;
    if (rafId) cancelAnimationFrame(rafId);
    rafId = 0;
  }

  // Pause when offscreen
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) start(); else stop();
      });
    });
    io.observe(canvas);
  }
  // Pause on tab hidden
  document.addEventListener('visibilitychange', function () {
    if (document.hidden) stop(); else start();
  });

  // Resize handler (debounced)
  var resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(resize, 150);
  });

  resize();
  // Fade in once first frame is painted.
  requestAnimationFrame(function () {
    canvas.classList.add('is-ready');
    start();
  });
})();
