# Codentra Redesign — Frozen Spec

> The "what we're building" doc. Sections here are **frozen** once the phase that touches them lands — if something changes after that, update *and* note the change in `progress.md`'s Decisions Log.

---

## 1. Design System Card

```
PATTERN:    Aurora-Hero → Bento-Services → Pin-Scroll Process
            → Case Studies → Trust → Mega-CTA
STYLE:      Aurora UI + Liquid Glass + Motion-Driven
PALETTE:    Midnight Navy / Tech Teal / Digital Gold (LOCKED)
TYPOGRAPHY: Ubuntu 700 display / Ubuntu 400 body (self-hosted)
MOTION:     GSAP 3.13+ core + ScrollTrigger + Lenis smooth-scroll
```

### Color tokens (locked, do not edit)
```css
--clr-bg:        #0A1C28;
--clr-bg-2:      #0F2533;
--clr-accent:    #2A9D8F;
--clr-cta:       #F4A261;
--clr-text:      #FFFFFF;
--clr-secondary: #4F5D75;
```

### New tokens introduced by redesign
```css
--clr-aurora-1:  #2A9D8F;          /* teal blob */
--clr-aurora-2:  #4F5D75;          /* slate blob */
--clr-aurora-3:  #F4A261;          /* gold blob, used sparingly */
--ease-out-quint: cubic-bezier(0.22, 1, 0.36, 1);
--ease-in-out-cubic: cubic-bezier(0.65, 0, 0.35, 1);
--dur-fast:    180ms;
--dur-base:    320ms;
--dur-slow:    640ms;
--dur-reveal:  900ms;
--radius-sm:   0.5rem;
--radius-md:   0.75rem;
--radius-lg:   1.25rem;
--radius-xl:   2rem;
--shadow-glow: 0 0 40px rgba(42,157,143,0.25);
--blur-glass:  blur(14px) saturate(160%);
```

---

## 2. Information Architecture

### Public routes (unchanged)
| Route             | Page                        | Phase |
|-------------------|-----------------------------|-------|
| `/`               | Home                        | R1+R2 |
| `/services`       | Services breakdown          | R3    |
| `/about`          | About / mission             | R3    |
| `/blog`           | Blog index                  | R3    |
| `/blog/{slug}`    | Blog post                   | R3    |
| `/contact`        | Contact + lead form         | R3    |
| `/privacy`        | Privacy policy              | R3    |
| `/terms`          | Terms of service            | R3    |
| `/404`            | 404 page                    | R3    |

### Admin routes (UNTOUCHED)
All `/admin/*` routes keep their Phase 6–10 UI. Out of scope.

---

## 3. Home page — Section-by-section choreography

### 3.1 Hero
- **Layout:** Full-viewport. Headline + subhead + 2 CTAs (primary teal, secondary ghost). Right side reserved for ambient visual.
- **Background layers (back→front):**
  1. Solid `--clr-bg`
  2. Aurora canvas (`aurora.js`) — 3 soft blobs drifting via `requestAnimationFrame`
  3. Three.js ambient (existing, kept) — but disabled if `prefers-reduced-motion` or mobile
  4. Hairline grid overlay (CSS, very subtle)
- **Headline motion:** Words split into spans, masked behind their container, GSAP from `y: 100%, opacity: 0` to `y: 0, opacity: 1` with 0.08s stagger.
- **Subhead + CTAs:** Fade up after headline lands (0.4s delay).
- **CTAs:** Magnetic effect on desktop. On hover, slight scale + glow shadow.
- **Scroll cue:** Small chevron at bottom, idle bobbing, fades out as user scrolls past 80vh.

### 3.2 Marquee (logos / tech stack)
- Two parallel rows scrolling opposite directions, infinite loop via CSS keyframes (GSAP not needed).
- Pauses when offscreen via `IntersectionObserver`.

### 3.3 Services Bento
- 4 cards in a 2×2 grid (desktop), stacked on mobile.
- Cards = Web Dev / Shopify / E-commerce Mgmt / Automation.
- **Glass treatment:** `background: rgba(255,255,255,0.04)`, `backdrop-filter: var(--blur-glass)`, hairline border, soft inner glow on hover.
- **Hover:** 3D tilt (max ±8deg), accent border-glow, icon pulse. Vanilla JS, no library.
- **Scroll-in:** Stagger 0.1s from `y: 40, opacity: 0`.

### 3.4 Process — Horizontal Pin-Scroll
- Desktop only (≥1024px). Mobile gets vertical stacked.
- 4 steps: Discover → Design → Build → Scale.
- ScrollTrigger pins the section, translates inner track horizontally as user scrolls.
- Each step has a number, headline, body copy, and a small visual.

### 3.5 Tech Stack
- 12-cell grid of tech logos (Shopify, Laravel, React, Vue, WordPress, Stripe, etc.).
- Subtle reveal on scroll, no per-cell interaction beyond hover lift.

### 3.6 Case Studies (PLACEHOLDER)
- Pinned section, each case study scrubs an image / mockup as you scroll.
- 3 cards scaffolded with Lorem ipsum + placeholder gradient panels.
- TODO marker in HTML comment so future-you knows where to swap real content.

### 3.7 Testimonials
- Bento of 5 cards in an asymmetric grid.
- Each card: quote, name, role, company logo.
- Hardcoded for now; future migration moves to DB.

### 3.8 FAQ
- Native `<details>` / `<summary>` for accessibility, styled.
- 6 questions. Smooth height animation via JS (or CSS `:has()` if browser support OK).

### 3.9 Mega-CTA
- Full-width band with gradient gold background.
- One CTA, big, magnetic.

### 3.10 Footer
- 4-column on desktop: brand + tagline, services links, company links, contact + social.
- Glass-card style separator, fine print row at bottom.

---

## 4. Component Contracts

### `.btn`
| Variant      | Purpose         | Bg                    | Hover                    |
|--------------|-----------------|-----------------------|--------------------------|
| `.btn--primary` | Default action  | solid teal            | darker teal + glow       |
| `.btn--cta`     | High-intent     | gold gradient         | brighter gradient + lift |
| `.btn--ghost`   | Secondary       | transparent + border  | accent bg fade-in        |

All buttons: `cursor: pointer`, 150–250ms ease-out transitions, focus ring `outline: 2px solid var(--clr-accent); outline-offset: 3px`.

### `.card--glass`
- `background: rgba(255,255,255,0.04)`
- `border: 1px solid var(--clr-border)`
- `backdrop-filter: var(--blur-glass)`
- `border-radius: var(--radius-lg)`
- Hover: `transform: translateY(-4px)`, accent glow shadow.

### `.card--bento`
- Extends `.card--glass`
- Supports `data-tilt` attr for the 3D tilt handler

### `.card--case`
- Larger, image-first, used in case-study scrubbing scenes

### `.section` wrapper
- `padding-block: clamp(4rem, 8vw, 8rem)`
- Optional `data-reveal` attribute triggers scroll-in stagger of direct children

### `.counter`
- `data-counter="1234"` → count-up on first intersection

### `.accordion-item`
- Wraps `<details><summary>`
- Animated open/close

---

## 5. Motion Rules

1. **Every animation gated by `prefers-reduced-motion`**. If user prefers reduced motion: instant state transitions, no scroll-linked motion, no Lenis, no custom cursor.
2. **No animation blocks LCP**. Hero text uses CSS, not GSAP, for its first paint; GSAP only enhances after first contentful paint.
3. **All ScrollTrigger scenes refresh on resize** — registered via the `motion.js` central manager so we never get orphaned triggers.
4. **Mobile motion budget:** below 768px, disable pin-scroll, disable custom cursor, disable Lenis. Keep simple reveal-in only.
5. **No animation longer than 900ms** (except aurora drift which is ambient).

---

## 6. Performance Contract

| Metric                  | Budget         |
|-------------------------|----------------|
| LCP (mobile)            | < 2.0s         |
| CLS                     | < 0.05         |
| INP                     | < 200ms        |
| Lighthouse mobile       | ≥ 90 all four  |
| Critical CSS size       | ≤ 5KB          |
| Home JS (gz, parsed)    | ≤ 80KB         |
| GSAP + ScrollTrigger gz | ~35KB combined |
| Lenis gz                | ~6KB           |
| Total hero render path  | unchanged from Phase 3.5 architecture |

GSAP loads `defer` + behind the same idle-import pattern as Three.js. Lenis loads desktop-only after `window.load`.

See `docs/perf-budget.md` for full rules.

---

## 7. Out-of-scope (do not touch)

- Admin views, controllers, models (Phases 6–10 stable)
- DB schema (no migrations needed)
- Lead-capture endpoint and contract
- `Core\Router`, `Core\Controller`, `Core\Model`, `Core\Request` infrastructure
- Auth + middleware
- The `?v=filemtime` cache-busting strategy
- `.htaccess` rewrite + headers structure (only CSP additions allowed)

