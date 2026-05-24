# Codentra Redesign — Progress Log

> **Append-only.** Newest entry at the bottom of each phase block. Don't rewrite history — when something changes, add a new entry. Commit refs go in square brackets like `[abc1234]`.

**Started:** 2026-05-24
**Owner:** Sadiq
**Goal:** Rebuild public-facing site with Aurora UI + Liquid Glass + Motion-Driven aesthetic, GSAP + ScrollTrigger choreography, while preserving the locked palette, perf architecture, lead pipeline, and admin surface.

---

## Status Legend
- ⬜ todo
- 🟡 in progress
- ✅ done
- ⚠️ blocked / needs decision
- 🔄 reworked (see entry below for why)

---

## R0 — Foundation ✅

Self-host vendor libs, update CSP, extend critical CSS, set up motion plumbing.

- ✅ Self-host GSAP 3.13.0 core under `public/vendor/gsap/gsap.min.js` (72KB)
- ✅ Self-host ScrollTrigger 3.13.0 plugin (44KB)
- ✅ Self-host Lenis 1.1.20 (`public/vendor/lenis/lenis.min.js`, 14KB)
- ✅ Add `public/css/tokens.css` — Aurora tokens (`--ar-*` prefix to avoid clashes with locked brand vars), motion easings, durations, glass + cursor + scroll-progress base styles, reduced-motion overrides
- ⬜ Extend `views/partials/critical-css.php` with new above-the-fold rules (stay ≤5KB) — *deferred to R2 once new hero structure lands; current critical CSS still covers the painted hero correctly*
- ✅ CSP unchanged — vendor libs self-hosted under `/public/` so existing `script-src 'self'` covers them. No `.htaccess` edit needed.
- ✅ Create `public/js/motion.js` — central scene manager. Lazy-loads GSAP + ScrollTrigger via dynamic `<script>` injection on `window.load`+`requestIdleCallback`. Registers scenes: `scrollProgress`, `magneticCta`, `heroEnhance`, `counterUp`. Gated on `prefers-reduced-motion`.
- ✅ Create `public/js/lenis.js` — desktop-only smooth scroll bootstrap, wires Lenis ↔ ScrollTrigger so scrubs follow lerped scroll.
- ✅ Create `public/js/cursor.js` — custom cursor (desktop, non-touch), lerp follow, hover-scale on interactive selectors, `mix-blend-mode: screen` for glow on dark bg.
- ✅ Create `public/js/aurora.js` — Canvas2D 3-blob renderer, pauses on offscreen/hidden, debounced resize, fades in via `.is-ready`.
- ✅ Wire into `views/layouts/main.php` — `<script defer>` for `motion.js`, parallel-loaded with existing `main.js`. `window.__assetVer` exposed for cache-busting dynamic loads. Tokens.css preloaded alongside style.css.
- ✅ Three.js deferral untouched — verified hero-canvas dynamic import still runs in idle callback.

---

## R1 — Hero v2 ✅

Aurora canvas layered into hero, magnetic CTAs, counter stats, scroll-progress bar. Subtle "settle" reveal that doesn't fight LCP.

- ✅ Add `<canvas class="ar-aurora">` to hero in `views/pages/home.php` — sits inside hero's `isolation: isolate` stacking context, composite `lighter` so it brightens over the (deferred) Three.js layer.
- ✅ Implement aurora canvas — 3 drifting radial-gradient blobs (teal/slate/gold), pauses offscreen + on `visibilitychange`, devicePixelRatio capped 1.5.
- ✅ Hero "settle" reveal via `heroEnhance` scene — badge / title / sub / CTAs / stats animate from a 10–14px lift after window.load. CSS keeps everything visible-by-default for LCP safety; GSAP just polishes.
- ✅ Magnetic CTA — pointer-driven translate on `[data-magnetic]`, elastic ease back on leave. Disabled on touch via media query inside `motion.js`.
- ✅ Counter-up — `[data-counter]` spans inside hero stats count from 0 → target on enter. `font-variant-numeric: tabular-nums` added to `.hero__stat-value` to kill CLS.
- ✅ Scroll-progress bar — fixed top-of-viewport teal→gold gradient bar driven by `scrollProgress` ScrollTrigger (scrub 0.2).
- ✅ Subtle stat parallax during hero exit — `-20px` translate scrubbed against hero's exit (desktop only).
- ✅ Verify Three.js still defers — untouched.
- ⬜ Verify LCP <2s on mobile — *post-deploy Lighthouse check pending; CSS-driven hero is unchanged so baseline LCP should hold or improve*

---

## R2 — Home sections ✅

- ✅ Marquee — infinite logo strip (2 rows, opposite directions, CSS keyframes, mask-image edge fade). `marqueePauseOffscreen` GSAP scene toggles `.is-paused` via IntersectionObserver.
- ✅ Bento services grid — asymmetric 1.4fr/1fr/1fr layout on desktop (first card spans 2 rows, last card spans 2 cols), 2-col on tablet, stacked on mobile. Each card has glass treatment + radial-gradient cursor-follow glow via `--mx/--my` CSS vars. `bentoTilt` scene adds 3D rotateX/rotateY follow (desktop, max ±8°).
- ✅ Horizontal pin-scroll process — `processHorizontal` scene pins the section on ≥1024px and scrubs the inner flex track across the viewport. Stacks vertically below that breakpoint. `invalidateOnRefresh: true` so it recomputes on resize.
- ✅ Tech stack — 12-cell responsive grid (2/3/6 columns), 11 self-drawn SVG icons (no emoji, per UX guidelines).
- ✅ Case studies — 3-card placeholder section with gradient mock panels (label "PLACEHOLDER" inset so future-me sees the swap-needed). Metric rows with Lighthouse/conv/time KPIs.
- ✅ Testimonials — bento layout (1.3fr/1fr/1fr, first card spans 2 rows + larger quote font). Hardcoded for now; future migration → DB.
- ✅ FAQ — native `<details>/<summary>` with custom chevron via border-rotate trick. First item open by default. 6 questions covering timeline, pricing, location, ownership, post-launch, takeovers.
- ✅ Mega-CTA band — gradient panel with conic-style accent border (mask trick), two CTAs, both magnetic.
- ✅ Mini lead form contract preserved — endpoint `/contact`, hidden `source=home-mini-form`, CSRF, magnetic submit. **Untouched.**

New JS scenes registered in `motion.js`: `bentoTilt`, `marqueePauseOffscreen`, `processHorizontal`. `data-ar-reveal` handled by `main.js` IntersectionObserver (GSAP-independent fallback so the page is never blank if motion.js fails to load).

---

## R3 — Inner pages

- ⬜ `/services` — full service breakdown with sticky side nav
- ⬜ `/about` — story, mission, values, team placeholder
- ⬜ `/blog` (index) — bento card layout
- ⬜ `/blog/{slug}` — long-read layout, reading progress bar, scroll-mapped TOC
- ⬜ `/contact` — split layout, animated form labels, success-state choreography
- ⬜ `/privacy`, `/terms` — typography-first layouts
- ⬜ `/404` — animated error scene

---

## R4 — Component library

- ⬜ Button variants: `.btn--primary` (teal), `.btn--cta` (gold), `.btn--ghost`
- ⬜ Card variants: `.card--glass`, `.card--bento`, `.card--case`
- ⬜ Section wrapper utility with reveal-on-enter
- ⬜ Animated counter component (count-up on enter)
- ⬜ Accordion component
- ⬜ Marquee component
- ⬜ Page transition shell (fade + slide, links intercepted)

---

## R5 — Motion polish

- ⬜ Page transitions wired across all internal links
- ⬜ Custom cursor desktop-only, hidden on touch
- ⬜ Reduced-motion audit — every animation has a fallback
- ⬜ Mobile motion budget — heavy scenes disabled <768px

---

## R6 — Perf + a11y pass

- ⬜ Lighthouse mobile ≥90 across all public pages
- ⬜ axe-core clean on home, services, contact
- ⬜ Contrast spot-check (WCAG AA, 4.5:1)
- ⬜ Keyboard nav verified on every interactive surface
- ⬜ Mobile audit (375px, 768px)
- ⬜ Cloudflare purge after each deploy

---

## Decisions Log

| Date       | Decision                                              | Why |
|------------|-------------------------------------------------------|-----|
| 2026-05-24 | Self-host GSAP + ScrollTrigger + Lenis                | CSP simplicity, no CDN single-point-of-failure |
| 2026-05-24 | Keep Three.js as ambient layer, don't rip out         | Already deferred, well-tuned in Phase 3.5 |
| 2026-05-24 | Admin pages untouched                                 | Phases 6–10 stable; risk > reward |
| 2026-05-24 | Phase-by-phase deploys to `main` (no preview subdomain) | Hostinger Git auto-deploys; iterate live |
| 2026-05-24 | Case studies scaffolded with placeholders             | No real case-study content yet |

---

## Commit Log

- `[0a5f731]` docs: scaffold Aurora redesign documentation set
- `[d2005ce]` R0 + R1 — vendor self-host, motion.js + aurora + cursor + lenis, hero magnetic CTAs + counter stats + scroll-progress bar
- `[aa1cbaa]` R2 — Aurora home sections: marquee, bento services, pin-scroll process, tech grid, case studies (placeholder), testimonials bento, FAQ, mega-CTA

