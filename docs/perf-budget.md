# Performance Budget — Codentra Redesign

> Hard limits. If a change blows one of these, either the change reverts or the budget moves with a written justification in `progress.md`'s Decisions Log.
>
> Baseline measured against Phase 3.5 architecture (commit `9b72ce2`). Redesign **must not regress** these — preferably improves them.

---

## Core Web Vitals (Mobile, slow 4G + mid-tier device)

| Metric | Budget    | Hard fail  |
|--------|-----------|------------|
| LCP    | < 2.0s    | > 2.5s     |
| CLS    | < 0.05    | > 0.1      |
| INP    | < 200ms   | > 300ms    |
| TTFB   | < 600ms   | > 1s       |
| FCP    | < 1.5s    | > 2s       |

## Lighthouse (Mobile)

| Category       | Target |
|----------------|--------|
| Performance    | ≥ 90   |
| Accessibility  | ≥ 95   |
| Best Practices | ≥ 95   |
| SEO            | ≥ 95   |

## Lighthouse (Desktop)

All four categories ≥ 95.

---

## Asset budgets

### Critical CSS
- Inlined in `<head>` via `views/partials/critical-css.php`
- **≤ 5KB** uncompressed
- Covers above-the-fold only: tokens, reset, header, hero, primary buttons, skip-link, reveal base

### Full CSS (`public/css/style.css`)
- **≤ 90KB** uncompressed, **≤ 22KB** gzipped
- Loaded async via `<link rel="preload" as="style" onload="...">`
- Cached `immutable` for 1 year, busted via `?v=filemtime`

### JavaScript (home page total, parsed + gzipped)
| Asset                              | Budget       | Load timing                     |
|------------------------------------|--------------|---------------------------------|
| `main.js` (existing)               | ≤ 8KB gz     | `<script defer>`                |
| `motion.js` (new manager)          | ≤ 6KB gz     | dynamic import on `window.load` |
| `gsap.min.js`                      | ~24KB gz     | dynamic import on `window.load` |
| `ScrollTrigger.min.js`             | ~12KB gz     | dynamic import on `window.load` |
| `lenis.min.js`                     | ≤ 6KB gz     | dynamic import desktop only     |
| `aurora.js`                        | ≤ 3KB gz     | dynamic import idle             |
| `cursor.js`                        | ≤ 2KB gz     | dynamic import desktop only     |
| `three.js` (existing, hero)        | unchanged    | idle import after LCP           |
| **Total parsed before LCP**        | **≤ 10KB gz**| only `main.js` is in critical path |
| **Total parsed home (post-LCP)**   | **≤ 90KB gz**| sum of all above                |

### Fonts
- Self-hosted Ubuntu WOFF2 in `public/fonts/`, latin-only range
- Only `ubuntu-400.woff2` preloaded
- `font-display: swap` for 400 + 700
- `font-display: optional` for 300 + 500

### Images
- WebP only, with JPG fallback via `<picture>` where needed
- Hero LCP image (if any) preloaded and sized for the viewport
- `loading="lazy"` on everything below the fold
- All filenames lowercase (Hostinger filesystem is case-sensitive)
- No image > 200KB on a public page without a documented reason

---

## Caching contract

`.htaccess` controls (unchanged):

```apache
<FilesMatch "\.(?:css|js|woff2|webp|svg|jpg|jpeg|png|ico)$">
    Header set Cache-Control "public, max-age=31536000, immutable"
</FilesMatch>
<FilesMatch "\.(?:html|php)$">
    Header set Cache-Control "no-cache, must-revalidate"
</FilesMatch>
```

- Every `<link>` and `<script>` to a same-origin static asset must include `?v=<filemtime>`.
- HTML and PHP responses never cached at the browser level (admin sessions, CSRF).
- Cloudflare page cache may serve HTML but **must be purged** after every deploy that touches HTML, CSS, or JS.

---

## Motion-specific budgets

- **No ScrollTrigger registers during LCP window.** All `motion.js` work happens after `window.load`.
- **`requestIdleCallback` (with 1500ms timeout fallback)** wraps non-essential scene init.
- **Pin-scroll scenes desktop-only** — they trigger expensive layout work.
- **`ScrollTrigger.refresh()` called once on resize debounced 150ms**, not on every event.
- **Aurora canvas** pauses on `document.hidden` and when offscreen.

---

## Pre-merge checklist

Before each redesign-phase deploy:

1. [ ] Lighthouse mobile run — all four ≥ 90
2. [ ] Lighthouse desktop run — all four ≥ 95
3. [ ] Manual mobile check (Chrome DevTools 375px + Network throttle "Slow 4G")
4. [ ] No new render-blocking resources in the waterfall before LCP
5. [ ] Critical CSS still ≤ 5KB
6. [ ] CSP unchanged or additions justified
7. [ ] Three.js still defers correctly
8. [ ] Reduced-motion path tested (DevTools → Rendering → Emulate `prefers-reduced-motion`)
9. [ ] Cloudflare cache purged after deploy

