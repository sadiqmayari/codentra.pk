# Motion Inventory — GSAP Scenes Catalogue

> Every GSAP timeline or ScrollTrigger scene we add is logged here. Prevents motion sprawl, makes the reduced-motion audit trivial, and gives a debug map when something feels broken.
>
> **All scenes are registered through `public/js/motion.js`.** Don't create ad-hoc `gsap.to()` calls in page-level scripts — wire them into the manager so we have one place to disable everything for reduced-motion.

---

## Rules (read before adding scenes)

1. **One raf driver for Lenis.** Lenis must be advanced by exactly one source per frame — `gsap.ticker` when GSAP is loaded, manual `requestAnimationFrame` only as a fallback. Calling `lenis.raf()` from both produces double-advance and jitters every scroll-linked scene.
2. **Don't fight `data-reveal`.** Elements that are revealed by main.js's IntersectionObserver (`[data-reveal]`, `[data-ar-reveal]`) already animate to their final state. Adding a GSAP `fromTo` on the same node later causes a visible drop-and-rebound. Use GSAP only for *additional* effects (parallax, scrub, pin) that don't touch the initial reveal.
3. **Pointermove → `quickTo` + rAF batch.** Never create a fresh `gsap.to()` per `pointermove`/`mousemove` event. Use `gsap.quickTo` cached setters and flush at most once per `requestAnimationFrame`.

---

## Registration pattern (reference)

```js
// public/js/motion.js (sketch)
import { gsap }          from '/public/vendor/gsap/gsap.min.js';
import { ScrollTrigger } from '/public/vendor/gsap/ScrollTrigger.min.js';

gsap.registerPlugin(ScrollTrigger);

const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
const mobile = matchMedia('(max-width: 767px)').matches;

const scenes = {
  heroReveal:        () => { /* ... */ },
  servicesStagger:   () => { /* ... */ },
  processHorizontal: () => { /* ... */ },
  // ...
};

if (!reduce) {
  Object.entries(scenes).forEach(([name, init]) => {
    if (scene.mobileSkip && mobile) return;
    init();
  });
}
```

---

## Scene Catalogue

### Home page

| ID | Trigger | Pin | Scrub | Mobile | Reduced-motion fallback |
|----|---------|-----|-------|--------|-------------------------|
| `heroReveal`         | `window.load`            | no  | no  | yes  | text already visible via CSS |
| `heroAuroraDrift`    | `requestAnimationFrame` (not ScrollTrigger) | no | no | no (paused) | canvas hidden, gradient bg only |
| `marqueePauseOffscreen` | `IntersectionObserver` | no  | no  | yes  | static (no scroll) |
| `servicesStagger`    | `.bento-services` 80% in | no  | no  | yes  | cards visible by default |
| `bentoTilt`          | `mousemove` on `.card--bento` | no | no | no (touch) | disabled |
| `processHorizontal`  | `.process-pin` top top → bottom bottom | yes | yes (1) | no | scenes laid out vertically |
| `techStackReveal`    | `.tech-stack` 75% in     | no  | no  | yes  | visible by default |
| `caseStudyScrub`     | `.case-pin` top top → bottom bottom | yes | yes | no | stacked, no scrub |
| `testimonialsStagger`| `.testimonials` 75% in   | no  | no  | yes  | visible by default |
| `faqAccordion`       | `<details>` toggle event | no  | no  | yes  | instant snap open |
| `megaCtaParallax`    | `.cta-band` 100% in → -100% out | no | yes (0.6) | yes | static |
| `counterUp`          | `.counter` 80% in (once) | no  | no  | yes  | final number rendered |

### Site-wide

| ID | Trigger | Pin | Scrub | Mobile | Reduced-motion fallback |
|----|---------|-----|-------|--------|-------------------------|
| `pageTransitionOut` | link `click` (internal) | no | no | yes | instant nav |
| `pageTransitionIn`  | `DOMContentLoaded`      | no | no | yes | instant nav |
| `magneticCta`       | `mousemove` on `.btn--cta`, `.btn--primary[data-magnetic]` | no | no | no (touch) | none needed |
| `customCursor`      | `mousemove` document     | no | no | no (touch) | native cursor |
| `scrollProgress`    | document scroll          | no | yes | yes | static bar |

### Blog single (`/blog/{slug}`)

| ID | Trigger | Pin | Scrub | Mobile | Reduced-motion fallback |
|----|---------|-----|-------|--------|-------------------------|
| `readingProgress`   | document scroll          | no  | yes | yes | static |
| `tocHighlight`      | each `h2/h3` enter view  | no  | no  | yes | first item highlighted |

### Contact page

| ID | Trigger | Pin | Scrub | Mobile | Reduced-motion fallback |
|----|---------|-----|-------|--------|-------------------------|
| `formLabelsFloat`   | `focus`/`input` on fields | no | no | yes | labels above always |
| `submitSuccess`     | POST success             | no | no | yes | text-only confirmation |

---

## When you add a scene

1. Append a row to the relevant table above.
2. Register it inside `public/js/motion.js`'s scene object.
3. If it's mobile-skip, gate it. If it's reduce-skip, the manager handles that.
4. Bump the row in `progress.md` under the relevant R-phase.

