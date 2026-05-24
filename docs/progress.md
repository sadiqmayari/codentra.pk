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

## R0 — Foundation

Self-host vendor libs, update CSP, extend critical CSS, set up motion plumbing.

- ⬜ Self-host GSAP 3.13+ core under `public/vendor/gsap/`
- ⬜ Self-host ScrollTrigger plugin
- ⬜ Self-host Lenis (smooth scroll)
- ⬜ Add `public/css/tokens.css` — design tokens, scale, easings, motion durations
- ⬜ Extend `views/partials/critical-css.php` with new above-the-fold rules (stay ≤5KB)
- ⬜ Update `.htaccess` CSP — `script-src 'self'` (no CDN needed since self-hosted), keep `cdnjs.cloudflare.com` only where still required (Chart.js admin)
- ⬜ Create `public/js/motion.js` — module that registers all ScrollTrigger scenes, gated on `prefers-reduced-motion`
- ⬜ Create `public/js/lenis.js` — desktop-only smooth scroll bootstrap
- ⬜ Create `public/js/cursor.js` — custom cursor (desktop, non-touch only)
- ⬜ Create `public/js/aurora.js` — Canvas2D animated blob background for hero
- ⬜ Wire `motion.js` into `views/layouts/main.php` with `defer` + idle import pattern (mirror Three.js)

---

## R1 — Hero v2

New Aurora hero, text-mask reveal, magnetic CTA. Three.js coexists as ambient layer.

- ⬜ Rewrite `views/pages/home.php` hero block
- ⬜ Implement aurora canvas (lightweight Canvas2D, not Three.js)
- ⬜ Implement text-mask reveal timeline in `motion.js`
- ⬜ Implement magnetic CTA helper (desktop only)
- ⬜ Verify Three.js still defers correctly and doesn't conflict
- ⬜ Verify LCP element still renders <2s on mobile

---

## R2 — Home sections

- ⬜ Marquee — infinite client/tech-logo strip (CSS-driven, GSAP-paused offscreen)
- ⬜ Bento services grid — 4 cards with 3D tilt hover (vanilla, no library)
- ⬜ Horizontal pin-scroll process (4 steps, desktop only; stacked on mobile)
- ⬜ Tech stack grid
- ⬜ Case studies — pinned image-scrub scene (PLACEHOLDER content)
- ⬜ Testimonials — Bento layout, scroll-reveal stagger
- ⬜ FAQ — accessible accordion (details/summary base)
- ⬜ Mega-CTA section with gradient gold button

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

_(append `[shortsha] description` here per deploy)_

