# Acceptance map: fixes 1–4

**Status:** verification run 1 (2026-11-26 ~13:45 UTC) **failed** for A1, A4 and A2: no change is visible on production. See [verification-2026-11-26.md](verification-2026-11-26.md). Run 2 (~13:46 UTC, after the owner fixed "the right install") **also failed**: no change visible. A3 is pending with the host.
**Plan:** [action-plan.md](action-plan.md) · [action-plan/action-plan.json](action-plan/action-plan.json)
**Baseline capture:** 2026-11-26 (`action-plan/inputs/audit-findings/raw/`)

| Action | Affected routes | Check | Baseline (2026-11-26) | Pass condition | Method | Result |
|---|---|---|---|---|---|---|
| A1 | `/fr/` | canonical | `https://www.masterkey.ma/` ✗ | `https://www.masterkey.ma/fr/` | recrawl + GSC URL Inspection | **FAIL** (unchanged, run 1) |
| A1 | `/` | canonical unchanged | `https://www.masterkey.ma/` | unchanged | recrawl | pass (run 1) |
| A1 | `/`, `/fr/` | hreflang pair | en→`/`, fr→`/fr/` | unchanged | recrawl | pass (run 1) |
| A4 | 21 page URLs (10 EN + `/partners/`, 10 FR) | JSON-LD `Article` present | 21/21 ✗ | 0/21 | recrawl vs `crawl.json` | **FAIL** (21/21, run 1) |
| A4 | same | WebPage + Organization present | 21/21 | 21/21 | recrawl | pass (run 1) |
| A4 | 12 post URLs | `BlogPosting` present | 12/12 | 12/12 | recrawl | pass (run 1) |
| A4 | `/`, `/av-hire/`, `/fr/location-av/` | validator errors | not run | 0 errors | Rich Results Test / Schema validator | pending |
| A2 | `/page-sitemap.xml`, `/post-sitemap.xml` | generator | AIOSEO 3.7.1 (2020) ✗ | Rank Math | recrawl | **FAIL** (byte-identical, run 1) |
| A2 | `/sitemap.xml` | content | AIOSEO 2020 index ✗ | Rank Math output or 301 → `/sitemap_index.xml` | recrawl | **FAIL** (run 1) |
| A2 | child sitemaps | indexable URLs missing | 24 of 33 ✗ (all 16 FR) | 0 (minus owner-approved noindex) | `<loc>` diff vs REST inventory | **FAIL** (still 24, run 1) |
| A2 | child sitemaps | redirecting URLs listed | 3 (`/about-us/`, `/services/`, `/dmc/`) ✗ | 0 | status check of every `<loc>` | **FAIL** (still 3, run 1) |
| A2 | GSC / Bing | submitted sitemap | unknown | `sitemap_index.xml`, status Success | GSC Sitemaps report | pending (needs access) |
| A3 | site-wide, `/robots.txt` | challenge served to verified crawlers | unknown; 2/36 of our requests + 1 robots.txt were challenged with 200 | 0 in 14 days | host log review | pending (host) |
| A3 | challenge responses | HTTP status | 200 ✗ | 429/503 | host confirmation + test | pending (host) |
| A3 | 3 URLs above | GSC live test | not run | real content renders | GSC URL Inspection | pending (needs access) |

**Ownership of results:** the auditor (this session) re-crawls A1, A2 and A4. The owner provides GSC screenshots or access. The host provides the A3 logs.
**Out of scope:** indexing, ranking and traffic outcomes. If measured later, they go to `seo-performance` as an observation, not as acceptance.
