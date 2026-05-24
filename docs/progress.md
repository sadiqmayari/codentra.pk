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

## R3 — Inner pages ✅

Strategy: minimum-invasive. New `public/css/aurora-pages.css` layers Aurora upgrades on top of the existing class names (`.page-hero`, `.service-block`, `.blog-card`, `.contact__grid`, `.legal`, `.error-page`, `.thanks`) so views barely change. The visible content contracts (controllers, lead form, CSRF, source field) are all untouched.

- ✅ `/services` — `.page-hero` upgraded (aurora gradients + centered ≤920px), `.service-block__col` now glass cards with backdrop blur, `.tech-chip` accent-tinted, all CTAs `data-magnetic`. Alternating-block bg via `.service-block--alt` radial.
- ✅ `/about` — `.page-hero` upgraded, `.story__mission` aurora panel, `.value-card` gets a conic-style border that lights up on hover. CTAs magnetic.
- ✅ `/blog` (index) — `.blog-grid` becomes a 1/2/3-col responsive bento. **First card spans 2x2** when there are ≥4 posts (auto-detected via `:nth-last-child(n+4)` selector). Cards use glass + lift + image-scale on hover.
- ✅ `/blog/{slug}` — `.blog-post__hero` slimmed to ≤820px column, larger title. `.prose` rebuilt: 1.75 line-height, accent border-left blockquotes, monospace inline code, dark code blocks, h2/h3 `scroll-margin-top: 100px` for fragment links. Reading-progress bar uses the site-wide `.ar-scroll-progress` (overridden to 3px tall inside blog post). CTAs magnetic.
- ✅ `/contact` — `.contact__grid` becomes 1fr/1.6fr on desktop, `.contact__aside` is **sticky** at `top: 100px`. Form inputs restyled to dark glass with teal focus ring + 3px focus halo. Submit magnetic.
- ✅ `/privacy`, `/terms` — `.legal__body` capped at 780px, h2 anchors get scroll-margin offset for the fixed header, accent border-bottom on links.
- ✅ `/404` — gradient-text "404" with periodic glitch animation (7s loop, RGB-style offset jolt at the 48–49% mark), aurora background blobs. All link-buttons magnetic.
- ✅ `/contact-thanks` — `.thanks__icon` pulses outward in two rings (concentric `box-shadow` keyframes) on a 2.4s loop. Reduced-motion gated.

All reduced-motion fallbacks: `.error-page__code` animation disabled, `.thanks__icon` pulse disabled, `.tech-chip` and `.value-card` hover transitions still resolve to static states.

No JS changes — existing motion.js scenes (`magneticCta`, `scrollProgress`) automatically pick up the new `data-magnetic` CTAs across every inner page.

---

## R5 — Hero showpiece + cards + mobile motion ✅

User feedback after R3 deploy: badge superfluous, tagline not futuristic enough, banner too simple, cards not on-brand for a tech agency, mobile felt static. This phase addresses all five.

- ✅ **Removed "Available for Q3 2026" badge** from hero.
- ✅ **Futuristic tagline:**
  - Neon teal text-shadow + drop-shadow halo on the title.
  - New per-character **scramble pass** (`heroTaglineScramble` scene): each letter cycles through random glyphs (`!<>/\\$#@%01_~^*`) for ~350 ms then locks back to the real char. Fires *once* at +2.4s (after the CSS slide-up completes) so it can't fight reveal.
  - **Terminal-style blinking cursor** at the end of the tagline (gold, 1s steps blink).
  - **Status meta line** below: `<system.online/>` in mono with a pulsing teal dot.
  - Accent dot separator (`·`) gets an idle `text-shadow` pulse after reveal completes.
- ✅ **Technical 3D-movie banner** — replaces the simple outline-stroke text strip. New partial `views/partials/hero-tech-bg.php` composes:
  - **Line/area chart** (top-left) — revenue uptrend, stroke-dash draw loop, area fades in, end-dot pulse
  - **Bar chart** (top-right) — 10 bars growing on staggered delays, mixed teal + gold
  - **Donut gauge** (bottom-left) — stroke-dashoffset fills/unfills on a 6s loop
  - **Network graph** (bottom-right) — 6 edges with travelling stroke-dash "data packets", central node breathes
  - **4 floating tech icons** (store, cart, code, gear) — gear spins, all float on 9s loops
  - **HUD corner frames** — 4 small angle brackets at viewport corners
  - All widgets have `perspective: 1200px` + `rotateX/Y` for the 3D-movie tilt
  - Radial mask centers the visual energy behind the title
  - Mobile gracefully drops donut + network + gear; keeps line + bars + 3 icons
- ✅ **Bento cards on-brand (tech widget feel):**
  - **Rotating conic-gradient border** on hover (uses `@property --angle` for smooth rotation; Firefox fallback included)
  - **Blueprint grid overlay** (subtle 28px tech grid)
  - **Scan-line sweep** that fires once on hover
  - **Icon ring pulse** — idle expanding ring around the icon
  - **Per-card tag** in mono ("WEB · LCP < 1s" etc.)
  - **Per-card stat number** (gradient-clipped text) + label + animated sparkline SVG
  - Mobile: stat stays inline, spark hides for breathing room
- ✅ **Mobile motion enabled** — three changes:
  - `heroStatParallax` no longer mobile-gated (subtle `-10px` translate vs `-20px` on desktop)
  - New `processVerticalReveal` scene — process steps slide in from alternating sides on mobile scroll (replaces the desktop pin-scroll)
  - New `mobileCardTap` scene — touch devices get a brief tilt + scale on touchstart/touchend, parity with desktop hover

All new animations gated by `prefers-reduced-motion`. CSS-first paint preserved (LCP-safe — tagline text in DOM from first paint, scramble happens post-reveal).

---

## R4 — Component library + hero showpiece ✅

- ✅ **Hero showpiece — letter-by-letter reveal.** Each char wrapped in `<span class="hero__char" style="--i:N">`, with stagger via CSS `animation-delay: calc(.18s + var(--i) * 55ms)`. Total reveal ~2.1s for the last letter. Pure-CSS keyframe (no JS, no FOUC) — rules live in `critical-css.php` so they apply before paint. Accessibility preserved via `.visually-hidden` sibling reading the full phrase to screen readers. The dot separators get the accent colour and a slight scale-up during the slide.
- ✅ **Hero showpiece — drifting banner backdrop.** Outline-stroke (`-webkit-text-stroke`) "Code · Automate · Scale ·" repeated 4× scrolling horizontally on a 70s linear loop. Alternating accent + gold strokes break monotony. Mask-image edge fade, reduced-motion gated.
- ✅ Per-letter hover (desktop, fine pointer): gold glow + 6px lift via pure-CSS `:hover` on `.hero__char`. The dots scale up + glow on hover too.
- ✅ Button variants audited — `.btn--cta` (gold gradient, primary), `.btn--primary` (solid teal), `.btn--ghost` (transparent + border). All instances site-wide carry `data-magnetic` where they make sense.
- ✅ Card variants documented — `.glass` (legacy), `.ar-bento__item` (with `data-tilt`), `.ar-case`, `.ar-testimonial`. Each with markup recipes in `docs/components.md`.
- ✅ `.ar-section` wrapper documented as the canonical section primitive.
- ✅ Animated counter (`[data-counter]`) — already shipped R1, documented as reusable.
- ✅ Accordion (`<details class="ar-faq-item">`) — already shipped R2, documented as reusable. Pure CSS chevron, no JS needed.
- ✅ Marquee (`.ar-marquee` + `[data-ar-marquee]`) — already shipped R2, documented as reusable.
- ✅ `docs/components.md` created — full catalogue with markup recipes, when to use, and the "adding a new component" decision tree.
- ⬜ Page transitions — **decision: not implementing.** Hijacked nav almost always degrades UX (back-button, focus, screen readers). If genuinely needed later, View Transitions API > a barba.js-style intercept. Logged in `docs/components.md`. (fade + slide, links intercepted)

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
- `[ffa2063]` R3 — Aurora inner pages: page-hero upgrade, services/about polish, blog bento grid, blog single long-read, contact sticky aside + form polish, animated 404, thanks pulse, legal layout
- `[bf25470]` Fix — three flicker/jitter causes: Lenis double-drive, hero reveal fight, per-event tween churn
- `[bf163a0]` R5 — hero showpiece (remove badge, tagline scramble + neon glow + cursor, technical 3D-movie SVG banner with charts/network/icons), bento card engineering-widget upgrade (rotating conic border, blueprint grid, scan-line, stat + sparkline), mobile motion (stat parallax, process vertical reveal, card tap)
- `[bf25470]` R3.1 fix — flicker triage: Lenis single-driver, removed heroEnhance, quickTo+rAF on magnetic/tilt
- `[96cb524]` R4 — hero showpiece (per-letter slide-up reveal + outline-stroke drifting banner backdrop, per-letter hover glow) + components.md library catalog

