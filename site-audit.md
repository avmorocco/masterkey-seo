# SEO audit: www.masterkey.ma

**Status:** provisional. The owner-authorized crawl is complete. Search Console, analytics, logs and GBP are still unavailable.
**Evidence captured:** 2026-11-26, about 12:18–13:10 UTC
**Crawl:** owner-authorized on 2026-11-26. 36 URLs (the 33 REST-API pages and posts, plus 3 legacy sitemap URLs). Requests were sequential with 2.5 s spacing and a UA tagged `(owner-authorized SEO audit)`. Raw HTML only, no JS rendering.
**Owner of the next decision:** site owner (Master Key Audiovisual)

## 1. Audit charter

| Item | Value |
|---|---|
| Objective | Find search-visibility risks and opportunities for Master Key's AV hire and event production offer in Marrakech, EN and FR |
| Stack | WordPress on LiteSpeed, Rank Math SEO, Polylang (EN default, FR under `/fr/`), Elementor, Autoptimize |
| Inventory | 33 published URLs (21 pages, 12 posts; 17 EN, 16 FR) from the public WP REST API. All 33 were crawled |
| Locales | en-GB, fr-FR |
| Not available | Google Search Console, Bing Webmaster Tools, analytics, server logs, Google Business Profile, CMS/admin, field Core Web Vitals |
| Exclusions | `/wp-admin/`, the REST user endpoints (not probed), media attachment pages, and any custom post types not exposed by REST |

## 2. Evidence (`raw/`, `crawl-inventory.csv`)

| File | Proves | sha256 (first 12) |
|---|---|---|
| `raw/crawl.json` + `raw/pages/*.html` | Status, metadata, headings, hreflang, schema and links for all 36 crawled URLs | 81476ee5e8de |
| `crawl-inventory.csv` | One row per URL (readable view of crawl.json) | — |
| `raw/robots.txt` | Live robots rules | ebb9d2ce42ab |
| `raw/sitemap_index.xml` | Rank Math dynamic index | a26237fef629 |
| `raw/sitemap.xml`, `raw/page-sitemap.xml`, `raw/post-sitemap.xml` | Files actually served at those paths (AIOSEO 2020) | 5f4a70981341 / 43c087c23c82 / 7f2dfe84910d |
| `raw/pages.json`, `raw/posts.json` | URL inventory + modified dates | 454305d9d776 / 76295f485158 |

## 3. Findings

Classes: **D** = confirmed defect, **O** = supported opportunity, **U** = unknown that needs evidence. Scope says how much of the 33-URL inventory each finding covers.

### Critical

**D1. The French homepage canonicalises to the English homepage.** Scope: `/fr/`
`https://www.masterkey.ma/fr/` declares `<link rel="canonical" href="https://www.masterkey.ma/">`. Its hreflang annotations point the other way: `fr` → `/fr/`, `en` → `/`. This is a contradictory signal. Search engines are likely to treat `/fr/` as a duplicate of the EN homepage and leave it out of the index. That would be the main FR entry page for queries like "location matériel audiovisuel Marrakech". All other FR pages self-canonicalise correctly.
*Likely cause:* the Rank Math canonical field on the FR "Accueil" page (ID in `raw/pages.json`) was set by hand, or copied when the page was duplicated. *Fix:* clear the custom canonical so it self-references. *Verify:* fetch `/fr/` and check that the canonical equals `/fr/`. Then check URL Inspection in Search Console.

**D2. Stale 2020 static sitemap files override Rank Math's live sitemaps.** Scope: site-wide discovery
robots.txt declares Rank Math's `sitemap_index.xml`. But the server returns static **All In One SEO Pack 3.7.1 files from 15 Dec 2020** for `/page-sitemap.xml`, `/post-sitemap.xml` and `/sitemap.xml`. They are on disk (`last-modified: 2020-12-15`, served as plain files). The submitted sitemaps list 12 URLs, and 3 of those redirect (`/about-us/`, `/services/`, `/dmc/`). **They leave out 24 of the 33 live URLs, including all 16 FR URLs.**
*Fix:* delete `sitemap.xml`, `page-sitemap.xml`, `post-sitemap.xml` and `sitemap.xsl` from the web root (back them up first). Check that the paths now return Rank Math XML, then resubmit `sitemap_index.xml` to GSC and Bing. *Rollback:* restore the files.

### High

**D3. Wrong schema type on every page.** Scope: 33/33
All 21 **pages**, including Home, AV Hire, Contact and Blog, output `Article` with an author `Person` named "Master@MG". The 12 posts output `BlogPosting`, which is appropriate. Service and contact pages are not articles. *Fix:* in Rank Math → Titles & Meta → Pages, set the default schema to "None" (WebPage only). Optionally give service pages `Service` markup tied to visible content. Rich results are not guaranteed.

**D4. `/partners/` is a thin, orphaned page.** Scope: 1 URL
It has 11 words of main content, an **empty H1**, no meta description, and robots `index, nofollow`. No crawled page links to it (0 internal inlinks), and it has no hreflang. *Options (owner decision):* build it out (real partner venues, with links), set it to `noindex` while it is empty, or 301 it to `/event-agency-marrakech/`.

**D5. FR pages carry English metadata.** Scope: 5 FR URLs
- `/fr/contactez-nous/`: title "Contact Us - Master Key", English description.
- `/fr/actualites/`: English description ("With our Blog you can discover…").
- `/fr/programmes-dincitation-a-marrakech/`: English description.
- `/fr/lieu-pour-un-diner-de-gala-a-marrakech/`: English **title and description** ("Orchestrating Galas and Group Dining…").

FR searchers would see English snippets, and these duplicate the EN pages' titles and descriptions (see D7).

### Medium

**D6. Brand name repeated in every title.** Scope: 33/33
Every title ends in `… : Master Key`. Many already contain the brand, so it ends up twice, e.g. `Contact Us - Master Key : Master Key` and `… | Master Key : Master Key`. Posts get `- Master Key : Master Key`. *Fix:* change the Rank Math title templates (Pages: `%title%`; Posts: `%title% | Master Key`), then remove the brand from page titles that include it by hand. 4 titles are over about 80 characters even before the fix. The longest is 138 (FR AV-hire post).

**D7. Duplicate titles and meta descriptions.** Scope: 10 URLs
- Same title on EN+FR contact pages and on EN+FR gala-dinner posts.
- Same description on contact EN/FR, blog EN/FR actualités, incentive EN/FR, and gala EN/FR.

Fixing D5 resolves most of these.

**D8. `x-default` hreflang is missing.** Scope: 33/33
EN↔FR reciprocity is **correct on all 32 paired URLs** (no broken or one-way pairs). No page declares `x-default`. Adding it (pointing to the EN version) is the standard Polylang/Rank Math option and tells search engines which version to show users of other languages. Low effort.

**D9. Image alt text is missing.** Scope: 33/33 have at least one image without alt
- About pages EN/FR: **17 of 19** images have no alt.
- Most service pages: 4 of 6.
- Posts: 1 of 4.

This matters for accessibility, a real compliance and usability risk, and for image search. Write descriptive alt text for content images. Set decorative ones to `alt=""` on purpose.

**D10. Internal links that redirect.** Scope: 5 linking pages
- `/about-us/` (301 → `/event-agency-marrakech/`) is linked from Home, `/fr/`, `/event-services/` and one post.
- `/fr/congres/` (301 → **EN** `/congress/`) is linked from `/fr/dmc-marrakech-maroc/`. This sends FR readers to the English page. It should link to `/fr/organisation-congres/`.
- The FR language switcher/nav links to `/fr`, which 301s to `/fr/` (16 pages).

Update the links to their final URLs.

**D11. Two-hop HTTP redirect.** `http://www.` → `https://masterkey.ma/` → `https://www.`. Make it a single 301.

### Content

**O1. Thin contact pages.** EN and FR contact pages have about 76–79 words, with an H1 of just "CONTACT", duplicated. Add the address, an embedded map, opening hours, an international phone (+212…), the service area, and what happens after an enquiry. This also supports local/entity signals (see O4).

**O2. H1s that are weak or don't match the page.**
- `/event-agency-marrakech/` H1 is "About us", while its title targets "Management Event Agency Marrakech".
- The homepage H1 is "Event Agency Marrakech Morocco", while the title says "AV Hire & Event Production".
- `/av-hire/` H1 has the casing "Av Equipment Hire".

Confirm the target query for each page with GSC data before changing them.

**O3. The blog is aging and three "posts" are really service pages.** The newest posts are from Jul 2023 (EN) and Nov 2023 (FR). The incoming travel agency, incentive programs and gala dinner posts work as service landing pages, but they get only 3–4 internal inlinks each, while the service pages get 17. Consider moving them into the services hub. Take topics from `seo-research` demand data.

**O4. LocalBusiness / NAP.** The Organization schema has only a name, a logo and an invalid `sameAs` (`twitter.com/Master@MG`). There is no address, geo or telephone. The site shows a national-format phone and both a Gmail and a domain email. Align them with GBP (`seo-local`).

**O5. FR content may have fallen behind EN.** All FR content was last edited in Nov 2023. Key EN pages were rewritten in Apr 2026, with new venue names (Fairmont, Oberoi, Palais Namaskar…) and new positioning. The FR pages still use 2023 copy. An editorial parity review is recommended.

### Technical / performance

**O6. Heavy HTML.** Every page is **352–371 KB** of HTML, mostly inlined CSS from Autoptimize. No images use `loading="lazy"` or WebP (homepage sample). Get field data before prioritising (PageSpeed Insights / GSC CWV).

**U1. Bot challenge returned with HTTP 200 — confirmed intermittent.** During the crawl, **2 of 36 requests** got the host's "One moment, please… request is being verified" JS page with **status 200**, even at 2.5 s spacing (`/fr/agence-receptive-a-marrakech/`, `/marrakech-incoming-travel-agency/`). Retrying after 15 s returned the real pages. A robots.txt request earlier in the day also got this page. If verified Googlebot/Bingbot ever get it, they would index a "One moment, please" page under a 200. **Action:** ask the host to allowlist verified search engine crawlers (reverse-DNS verified) from this anti-bot layer. Then check GSC crawl stats and URL Inspection for this content.

### Security / privacy (not ranking claims)

**S1.** The WP username-style author `Master@MG` is published in the schema of every page. Set a separate public display name and limit user enumeration.

### What passed

- All 33 inventory URLs return 200 with no redirects.
- 32/33 pages are `index, follow` with a self-referencing canonical. The exceptions are `/fr/` (D1) and `/partners/` (D4).
- Each page has exactly one H1.
- EN/FR hreflang pairs are fully reciprocal.
- `html lang` matches the locale on every page.
- Service pages get strong internal links (16–21 inlinks each, from the nav).
- robots.txt is minimal and correct.

## 4. Prioritised ownership map

| # | Item | Class | Scope | Effort | Owner |
|---|---|---|---|---|---|
| 1 | D1: fix the `/fr/` canonical | Defect | FR home | 5 min | Site editor |
| 2 | D2: delete the stale static sitemaps, then resubmit | Defect | 24 missing URLs | 15 min | Host/dev |
| 3 | U1: allowlist verified crawlers from the anti-bot challenge | Risk | Site-wide | Low | Host |
| 4 | D3: page schema to WebPage/none | Defect | 21 pages | 10 min | Site editor |
| 5 | D5 + D7: FR metadata in French, unique titles/descriptions | Defect | 10 URLs | 1 h | Editor (FR) |
| 6 | D6: title templates | Defect | 33 URLs | 30 min | Site editor |
| 7 | D4: decide on `/partners/` | Defect | 1 URL | Low | Owner |
| 8 | D10, D11, D8: links, redirect hop, x-default | Defect | Various | Low | Dev/editor |
| 9 | D9: alt text | Defect | 33 URLs | 2–3 h | Editor |
| 10 | O1, O4: contact page + LocalBusiness/NAP | Opportunity | Local | Medium | Owner + `seo-local` |
| 11 | O5, O2, O3: FR parity, H1s, content plan | Opportunity | Content | High | Marketing |
| 12 | O6: performance | Opportunity | Site-wide | Medium | Dev, after CWV data |

All fixes are **pending approval**. Nothing has been changed on the site.

## 5. Limitations

- Raw HTML only. Content injected by JavaScript was not seen.
- The inventory is limited to REST-exposed pages and posts. Media attachment pages, category/tag/author archives and CPTs were not enumerated, so they may exist and be indexable.
- Without GSC, analytics or logs, nothing here proves indexation, rankings, traffic or conversion effects. D1's effect on indexing is an expected outcome, not an observed one.
- Image checks (lazy/WebP) are from a homepage sample. Alt-text counts cover all pages.

## 6. Next steps

1. Approve the fixes for items 1–4 (about 30 minutes in total). I can then build the formal action plan with verification and rollback steps (`seo-action-plan`).
2. Grant read access to Search Console, or share an export. This confirms the indexing state of `/fr/` and the FR pages, and shows whether bots received challenge pages.
3. Optional: `seo-local` (GBP/NAP), and `seo-research` for EN/FR demand.
