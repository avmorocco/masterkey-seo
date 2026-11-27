# Verification of A1, A4 and A2: www.masterkey.ma

**Status:** failed. None of the three changes is visible on the production site.
**Captured:** 2026-11-26, about 13:40–13:55 UTC. Owner-authorized, rate-limited re-crawl of 36 URLs (same method as the baseline). Evidence is in `raw/verify-2026-11-26/`.
**Trigger:** the owner reported that A1, A4 and A2 were done.

## Results

| Action | Check | Baseline | Now | Result |
|---|---|---|---|---|
| A1 | `/fr/` canonical | `https://www.masterkey.ma/` | `https://www.masterkey.ma/` (also with a `?nocache=` query) | **FAIL**: unchanged |
| A1 | `/` canonical, EN/FR hreflang | correct | correct | unchanged (no regression) |
| A4 | Pages with `Article` | 21/21 | **21/21** | **FAIL**: unchanged |
| A4 | Pages with WebPage + Organization | 21/21 | 21/21 | no regression |
| A4 | Posts with `BlogPosting` | 12/12 | 12/12 | no regression |
| A2 | `/page-sitemap.xml` | AIOSEO 2020 static, sha256 `43c087c23c82…` | **byte-identical** (`43c087c23c82…`), `last-modified: 2020-12-15`, served as a plain file | **FAIL** |
| A2 | `/post-sitemap.xml`, `/sitemap.xml` | AIOSEO 2020 | AIOSEO 2020 | **FAIL** |
| — | Bot-check page | 2/36 requests | 0/36 | no observation (A3 not yet done) |
| — | Status, titles, robots, hreflang on all 36 URLs | — | identical to baseline | no regressions |

## Why the changes don't show

Facts:

- **WordPress recorded no edits.** The REST API `modified` date is unchanged for all 21 pages and all 12 posts. The newest page date is still `2026-04-10T09:21:02`. Clicking Update on a page, whether to change its canonical or its schema, normally bumps this date.
- **It isn't a cache.** A cache-busted request to `/fr/` returns the old canonical and the Article schema. The responses carry no CDN or LiteSpeed cache headers.
- **The sitemap file was never deleted from the folder this domain serves.** The file is byte-identical and still served directly from disk.

Inference, ranked by likelihood. This is unverified because I have no admin access:

1. The edits were made in a **different WordPress install or a different folder**: a staging copy, another `public_html`/`www` root, or another site on the same hosting account.
2. The edits were made but **not saved**: Update not clicked, or a save error was missed.
3. DNS for www.masterkey.ma points to a different server from the one that was edited. Less likely.

## How to find out (owner)

1. In the WordPress admin you used, open **Settings → General** and check that "Site Address (URL)" is exactly `https://www.masterkey.ma`.
2. Open **Pages → Accueil (FR)** and check its "Last modified" date. If it shows today but the site still shows 2026-04-10, you are on a different install.
3. In the file manager, open the folder you deleted the files from and check it contains the `wp-config.php` for this domain. In cPanel, **Domains** shows which folder ("document root") www.masterkey.ma uses. The files must be deleted from that folder.

Once you confirm, I'll re-crawl again. Re-verification needs only `/fr/`, the 21 pages and the sitemap paths.

## Limitations

- I can see only the public output. Admin state, file paths and DNS were not observed.
- One crawl pass; the re-crawl ran a few minutes after the owner's report. A delayed deploy or a sync job running later can't be ruled out.

---

## Run 2 (2026-11-26, about 13:46 UTC): after "fixed on the right install"

**Result: FAIL again.** The live output is the same as in run 1. Evidence: `raw/verify-run2/`.

| Check | Result |
|---|---|
| REST `modified` dates (21 pages, 12 posts) | 0 changed since baseline |
| `/page-sitemap.xml`, `/post-sitemap.xml`, `/sitemap.xml` | still AIOSEO 3.7.1 static (`last-modified: 2020-12-15`) |
| `/fr/` canonical (cache-busted) | still `https://www.masterkey.ma/` |
| `Article` schema on `/`, `/fr/`, `/av-hire/`, `/fr/location-av/`, `/contact/` | still present on all 5 |
| Bot-check page | 0/5 |

A full 36-URL re-crawl was not run, since the spot checks and the inventory dates already show no change. Also, this request comes again from outside, the same as run 1, so the cause is most likely the same: the edits are not landing on the server that answers for www.masterkey.ma. A server-side cache on the REST API, or a DNS change that hasn't propagated, would also produce this. Both are less likely.

**Decisive check (owner):** in a private or incognito window, open `view-source:https://www.masterkey.ma/fr/` and search for `canonical`. If it shows `https://www.masterkey.ma/fr/`, your network sees a different server than the public internet does (DNS or hosts file). If it shows `https://www.masterkey.ma/`, the edit is not on the live install.

---

## Run 3 (2026-11-26, about 13:50 UTC): independent checks requested by the owner

| Check | Result |
|---|---|
| www.masterkey.ma resolves to (container resolver) | 196.32.219.23. Public DoH resolvers were blocked by the session network, so no second resolver was compared |
| Server cache on the REST API | no cache headers (`x-litespeed-cache`, `age`, `cf-*` absent), so the stale `modified` dates are not a cache artefact |
| masterkeyevent.com (separate WP site, 41.77.117.237) | newest page edit 2026-11-20 13:10 UTC: no edits today, so the fixes did not land there |
| avconnect.ma (separate WP site, 196.32.219.25) | newest edits today at 11:29–12:50 UTC on `/guides/`, `/fr/blog/`, `/fr/location-ecran-led-marrakech/`. These are before the owner's report and on unrelated pages, so they don't match the fixes |

**Conclusion:** the server answering for www.masterkey.ma has recorded no page edits and still serves the 2020 sitemap files. The fixes are not on www.masterkey.ma, and they are not on masterkeyevent.com or avconnect.ma either. The edited install, if any, is not one I can see.
