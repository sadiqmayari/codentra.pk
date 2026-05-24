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

_(append new entries here)_

