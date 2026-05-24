# Codentra Aurora — Component Library

> Catalog of every reusable UI building block in the redesigned site. Use this when adding new pages: copy the markup, lean on the existing CSS, don't reinvent. If you find yourself wanting a 5th button variant or a new card type, ask whether the design system actually needs it — the goal is restraint.

Last refreshed: R4 (commit follows). All components live under `public/css/style.css` (locked legacy), `public/css/tokens.css` (Aurora tokens), `public/css/aurora-sections.css` (home), or `public/css/aurora-pages.css` (inner pages). Motion behaviour wired via `public/js/motion.js` scenes.

---

## Buttons

```html
<a class="btn btn--cta" href="..." data-magnetic>Primary action</a>
<a class="btn btn--primary" href="..." data-magnetic>Secondary action</a>
<a class="btn btn--ghost" href="..." data-magnetic>Tertiary action</a>

<!-- With trailing icon -->
<a class="btn btn--cta btn--icon" href="..." data-magnetic>
  Start a project
  <svg viewBox="0 0 24 24" ...><path d="M5 12h14M13 5l7 7-7 7"/></svg>
</a>
```

| Variant         | Use                  | Bg                            | Hover                     |
|-----------------|----------------------|-------------------------------|---------------------------|
| `.btn--cta`     | Primary action (one per section, max) | gold gradient                 | brighter gradient + lift  |
| `.btn--primary` | Default action       | solid teal                    | darker teal + glow        |
| `.btn--ghost`   | Tertiary / cancel    | transparent + 1px border      | accent bg fade-in         |

**Add `data-magnetic`** on any CTA that benefits from the cursor-follow effect. Hooked by motion.js's `magneticCta` scene (desktop only, gracefully degrades on touch). Per-button cost is essentially zero — the scene uses `gsap.quickTo` cached setters with rAF batching.

**Focus state:** all buttons get `outline: 2px solid var(--clr-accent); outline-offset: 3px` via the global `:focus-visible` rule.

---

## Cards

### Glass card (legacy, still used)
```html
<div class="glass">…</div>
```
Inherits the locked `--clr-surface` / `--clr-border` / blur. Best for sidebar panels and asides where bento isn't needed.

### Bento card (new, R2)
```html
<a class="ar-bento__item" href="..." data-tilt data-ar-reveal>
  <span class="ar-bento__icon">…icon svg…</span>
  <h3 class="ar-bento__title">Title</h3>
  <p class="ar-bento__desc">Description.</p>
  <span class="ar-bento__link">Learn more →</span>
</a>
```
- Wrap in `.ar-bento` grid container — auto-handles 1/2/3-col responsive + asymmetric span on desktop.
- `data-tilt` triggers the `bentoTilt` scene (3D rotateX/Y follow on desktop).
- `data-ar-reveal` triggers the scroll-in (handled by main.js IO).

### Case card (R2, placeholder)
```html
<article class="ar-case" data-ar-reveal>
  <div class="ar-case__media" aria-hidden="true"></div>
  <div class="ar-case__body">
    <span class="ar-case__tag">Tag</span>
    <h3 class="ar-case__title">Title</h3>
    <p class="ar-case__desc">Description.</p>
    <div class="ar-case__metrics">
      <div class="ar-case__metric"><span class="ar-case__metric-val">+131%</span><span class="ar-case__metric-lbl">Conversion</span></div>
      …
    </div>
  </div>
</article>
```
Until real case studies exist, `.ar-case__media` shows a gradient panel with the literal text "PLACEHOLDER" inset (CSS `::after`).

### Testimonial card (R2)
```html
<div class="ar-testimonial" data-ar-reveal>
  <div class="ar-testimonial__stars">★★★★★</div>
  <p class="ar-testimonial__quote">"…"</p>
  <footer class="ar-testimonial__by">
    <span class="ar-testimonial__avatar">A</span>
    <span class="ar-testimonial__attribution">
      <strong>Name</strong><span>Role</span>
    </span>
  </footer>
</div>
```
Wrap in `.ar-testimonials` for the bento layout (first card spans 2 rows on desktop with a larger quote font).

---

## Animated Counter

```html
<span data-counter="50" data-counter-suffix="+">50+</span>
```
- Fallback text content shows the final value if JS is off.
- `counterUp` scene animates from 0 → target on first IntersectionObserver enter.
- Wrap in an element with `font-variant-numeric: tabular-nums` (e.g. `.hero__stat-value`) to kill CLS during the count.

---

## Accordion (FAQ)

```html
<details class="ar-faq-item" data-ar-reveal open>
  <summary>Question?</summary>
  <div class="ar-faq-item__body">Answer.</div>
</details>
```
- Pure-CSS chevron via border-rotate trick — no JS needed for open/close.
- First item should use `open` attribute (better UX than fully-collapsed FAQ).
- Wrap multiple in `.ar-faq` container for spacing + max-width.

---

## Marquee

```html
<section class="ar-marquee" data-ar-marquee>
  <div class="ar-marquee__row">
    <span class="ar-marquee__item">…</span>
    …repeat 2× so the loop seam stays offscreen…
  </div>
  <div class="ar-marquee__row">…second row, animation-direction reversed…</div>
</section>
```
- CSS keyframe animation; GSAP not involved.
- `marqueePauseOffscreen` IO scene toggles `.is-paused` so the animation stops when the strip isn't visible (saves CPU).
- Edge fade via `mask-image` linear-gradient.

---

## Section wrapper

```html
<section class="ar-section" aria-labelledby="...-title">
  <div class="container">
    <header class="ar-section__header" data-ar-reveal>
      <span class="ar-section__eyebrow">Eyebrow</span>
      <h2 id="...-title" class="ar-section__title">Section title</h2>
      <p class="ar-section__lead">Subtitle text.</p>
    </header>

    <!-- content -->
  </div>
</section>
```
Use this for every new home / inner-page section. Spacing (`padding-block`) and header alignment come for free.

---

## Reveal-on-scroll

Two parallel systems, both handled by main.js IntersectionObserver (GSAP-independent fallback). Pick one per element — never both.

- **`data-reveal`** (legacy) — fade up from `translateY(24px) / opacity:0`. Optional `data-reveal-delay="<ms>"`.
- **`data-ar-reveal`** (R2 onwards) — fade up from `translateY(28px)`. Use inline `style="transition-delay: <ms>"` for stagger.

Hero title (`.hero__title--letters`) opts OUT of both systems — it uses a pure-CSS per-letter animation with no JS dependency. See "Hero showpiece" below.

---

## Hero showpiece (R4 update)

```html
<h1 class="hero__title hero__title--letters">
  <span class="visually-hidden">Code · Automate · Scale</span>
  <span class="hero__word" aria-hidden="true">
    <span class="hero__char" style="--i:1">C</span>
    <span class="hero__char" style="--i:2">o</span>
    …
  </span>
  <span class="hero__dot" style="--i:5" aria-hidden="true">·</span>
  …
</h1>
```
- Each char gets `--i` (1-based global index). CSS animation-delay = `.18s + var(--i) * 55ms`.
- Accessible label preserved via `.visually-hidden` sibling so screen readers read the whole tagline as one phrase.
- Animation is pure CSS keyframe + transform/opacity — no JS, no FOUC concern (rules live in `critical-css.php` so they apply before paint).
- Per-letter hover (desktop only) gives a gold glow + 6px lift. Pure CSS, no JS.
- `prefers-reduced-motion` skips the reveal entirely.

### Drifting banner backdrop
```html
<div class="hero__banner" aria-hidden="true">
  <div class="hero__banner-strip">
    <span>Code</span><span class="accent">·</span><span>Automate</span><span class="accent">·</span><span>Scale</span><span class="gold">·</span>
    …repeat 4× for a seamless loop…
  </div>
</div>
```
- Outline-stroke text (no fill) keeps it whispery vs. the title in front.
- 70s linear loop, `transform: translateX(-25%)` per cycle — the 4 repeats hide the seam.
- Mask-image edge fade.
- Paused via the same offscreen IO if/when needed.
- Reduced-motion: animation off.

---

## Custom cursor (desktop, R0)

Auto-injected by `cursor.js`. No markup needed. Hides on `(hover: none) / (pointer: coarse)`. Grows to an outlined ring when hovering anything in this selector list (extend in `cursor.js` if you add new interactive primitives):

```
a, button, [role="button"], [data-magnetic], input, textarea, select, summary, .card
```

---

## Scroll progress bar (site-wide, R0)

Auto-rendered in `views/layouts/main.php` as `<div class="ar-scroll-progress">`. `scrollProgress` scene tweens its `width` against page scroll (scrub 0.2). On blog post pages it gets boosted to 3px tall with stronger glow (override in `aurora-pages.css`).

---

## Forms

The contact form (`views/pages/contact.php`) is the canonical example. Field structure:

```html
<label class="form-field">
  <span class="form-field__label">Label <abbr title="required">*</abbr></span>
  <input type="..." name="..." required …>
  <span class="form-field__error">Error message</span>   <!-- only if errors -->
</label>
```
- Dark glass styling via `aurora-pages.css` — 1px border, teal focus ring + 3px outer halo.
- Always include CSRF: `<?= \Core\Csrf::field() ?>`
- Always include `<input type="hidden" name="source" value="<page-id>">` so leads can be sorted by entry point.
- Honeypot field (`name="website"`) hidden via `.hp-field` — must remain empty; submissions with content silently succeed.

---

## Page transitions

**Not implemented (R4 decision).** Hijacked navigation almost always degrades UX (broken back button, focus loss, screen reader confusion). The site uses native browser nav. If a later phase genuinely needs them, the View Transitions API is the modern approach — not a barba.js-style intercept.

---

## Adding a new component

1. Does an existing variant work? Use it. Don't add a class for a one-off tweak.
2. If you need new tokens, add `--ar-*` to `tokens.css` (not `style.css` — those are locked).
3. If you need new motion, register it as a scene in `motion.js` and add a row to `docs/motion-inventory.md`.
4. If it's used on more than one page, add a section here.
