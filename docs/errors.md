# Codentra Redesign — Error Log

> **Append-only.** Every production issue, perf regression, or "the deploy broke X" goes here with root cause + fix. Same spirit as `bugs_fixed.md` in the user's memory, but scoped to the redesign work.
>
> **Format:** newest at top. One block per incident.

---

## Template (copy when adding)

```
### YYYY-MM-DD — Short title
**Symptom:** What the user / Lighthouse / browser saw
**Where:** File path or URL
**Root cause:** The actual bug
**Fix:** Commit ref + 1-line of what changed
**Prevention:** What pattern / lint / doc note keeps this from recurring
```

---

## Known Gotchas Inherited from CLAUDE.md

These already bit on the pre-redesign site and will bite again if forgotten:

1. **`.htaccess` rewrite order** — the "serve real file as-is" condition must be its own block immediately before the route-to-PHP rule. See CLAUDE.md "Production-Specific Gotchas" §1.
2. **`php -S` ignores `.htaccess`** — local dev cannot catch Apache routing / CSP / cache-header bugs. Push to Hostinger and verify in production before marking any R-phase done.
3. **CSP `connect-src` / `script-src`** — anything we load from a CDN must be allow-listed. Self-hosting GSAP avoids this for motion, but if Chart.js or any other CDN script lands on a public page, update CSP.
4. **Hostinger filesystem is case-sensitive** — `image.PNG` ≠ `image.png`. Lowercase all new asset filenames.
5. **Cloudflare edge cache** — purge after deploys that touch HTML, CSS, or JS that's not fingerprinted with `?v=`. Especially after CSP changes — stale CSP from CF will block fresh assets.
6. **`PageCache::flush()` + PHP 8** — `glob()` returns `false` on filesystem error; guard with `?: []`. Already fixed in [e173b94].
7. **Settings save silent failure** — if `[SETTING] save-failed` appears with no DB error, check the PageCache::flush path.

---

## Incidents

### 2026-05-24 — Scroll-linked motion jitters; hero "flickers" on load
**Symptom:** During scroll, the progress bar / parallax / pin-scroll-process all appeared to jitter. Separately, the hero (badge / title / sub / CTAs / stats) visibly settled, then ~1.5 s later dropped slightly and re-animated — a clear "double reveal."
**Where:** `public/js/lenis.js`, `public/js/motion.js` (`heroEnhance`, `bentoTilt`, `magneticCta`)
**Root causes (three, compounding):**
1. **Lenis driven by two raf sources.** `lenis.js` ran both a manual `requestAnimationFrame(raf)` loop AND `gsap.ticker.add(time => lenis.raf(time*1000))`. Lenis advanced twice per frame, so its reported scroll position updated erratically. Every `ScrollTrigger` scrub that fed off it (`scrollProgress`, `heroStatParallax`, `processHorizontal`, mega-CTA parallax) inherited the jitter.
2. **`heroEnhance` fought `data-reveal`.** main.js's IntersectionObserver was already animating `[data-reveal]` hero children from `opacity:0 / y:24px` → settled via CSS transition. ~1.5 s later (after `window.load → requestIdleCallback`), `motion.js` would run `gsap.fromTo(hero element, { y:12, opacity:0.85 }, { y:0, opacity:1 })` on the same nodes — forcibly putting them back to a partial-hidden state and re-animating. User-visible drop-and-rebound flicker.
3. **`bentoTilt` + `magneticCta` spawned a fresh `gsap.to()` on every `pointermove`** (~100 Hz). Wasteful and stutter-prone on lower-end CPUs.

**Fix (`[next-sha]`):**
- `lenis.js` rewritten — single raf driver. Prefers `gsap.ticker` (unified timing with motion scenes); falls back to manual raf only if GSAP fails to load within 3 s. Calls `ScrollTrigger.refresh()` once after attaching.
- `motion.js`: removed `heroEnhance` timeline entirely (CSS data-reveal is sufficient). Kept the stat parallax as a new lightweight `heroStatParallax` scene — scroll-only, doesn't touch initial reveal.
- `motion.js`: `bentoTilt` + `magneticCta` now use `gsap.quickTo` cached setters + rAF-batched flush — at most one update per frame regardless of input rate.

**Prevention:** Document the single-raf-driver rule in `docs/motion-inventory.md`. Any future Lenis tweak must NOT add a second driver. For pointermove-driven motion, use `quickTo` + rAF batching as the standard pattern.


