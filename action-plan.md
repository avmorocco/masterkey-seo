# Action plan: fixes 1–4, www.masterkey.ma

**Status:** plan validated (`PASS` from both suite validators). **Execution sign-off is still pending, one sign-off per action.**
**Approved by the owner in chat (2026-11-26):** build the plan for fixes 1–4.
**Formal artifact:** [action-plan/action-plan.json](action-plan/action-plan.json) (Action Plan 1.2.0, sha256 `c3e072ae3bd7…`). Rendered report: [action-plan/action-plan-report.md](action-plan/action-plan-report.md).
**Input:** [action-plan/inputs/audit-findings/seo-findings.json](action-plan/inputs/audit-findings/seo-findings.json) (4 findings, 13 hash-pinned evidence records).
**Acceptance checks:** [acceptance-map.md](acceptance-map.md)

Nothing has been changed on the site. No outcome (indexing, ranking, traffic) is guaranteed.

## Order and owners

| Order | Action | Who does it | Time | Risk | Depends on |
|---|---|---|---|---|---|
| 1 | [A1: self-canonical on /fr/](#a1-restore-a-self-referencing-canonical-on-fr) | WordPress editor | ~5 min | High (indexing) | — |
| 2 | [A4: remove Article schema from pages](#a4-remove-article-schema-from-the-21-pages) | WordPress editor | ~30 min (21 pages) | Low | — |
| 3 | [A2: delete stale static sitemaps](#a2-delete-the-2020-static-sitemap-files) | Developer (SFTP/cPanel) | ~15 min + GSC | High (indexing) | A1 |
| 4 | [A3: crawler exemption from the anti-bot check](#a3-exempt-verified-crawlers-from-the-anti-bot-challenge) | Hosting provider (ticket) | Ticket turnaround | High (crawler policy) | — |

A1 and A4 can be done in one session in the WordPress admin. A2 comes after A1, because Rank Math leaves URLs whose canonical points elsewhere out of the sitemap, so `/fr/` would be missing from the new sitemap until A1 is done. A3 can be ticketed right away and runs in parallel.

**Before starting:** take a full backup (files and database) and note the time. Purge the LiteSpeed Cache after each action.

---

## A1. Restore a self-referencing canonical on /fr/

*Finding:* `fr-home-canonical-to-en` (critical). `/fr/` declares `canonical = https://www.masterkey.ma/`, which contradicts its hreflang.

1. Go to Pages → **Accueil** (FR) → Rank Math panel → **Advanced** tab. Screenshot the current "Canonical URL" value.
2. **Clear the field** and click Update. Change nothing on the EN homepage or in the Polylang settings.
3. Purge the LiteSpeed Cache (and the CDN cache, if any).
4. If the field was already empty, the override comes from somewhere else (Rank Math global settings or a Polylang front-page setting). Stop and record where it comes from before changing anything.

**Check:** view the source of `/fr/` and find `<link rel="canonical" href="https://www.masterkey.ma/fr/">`. In Search Console → URL Inspection → Test live URL, confirm the user-declared canonical is `/fr/`, then click Request indexing.
**Rollback:** paste back the value from the screenshot.

## A4. Remove Article schema from the 21 pages

*Finding:* `pages-article-schema`. Every page, EN and FR, outputs `Article` with author "Master@MG". Posts are correct (`BlogPosting`).

1. Go to Rank Math → Titles & Meta → **Pages** → Schema Type → **None**. This only affects new pages.
2. Rank Math stores schema on each page, so the existing pages need fixing one by one. Open each of the 21 pages, go to Rank Math → **Schema** tab, delete the "Article" entry, and click Update.
   - EN (11): Home, AV Hire, Event production, DMC, Wedding Planner, Congress, Services, About us, Contact, Blog, Partners
   - FR (10): Accueil, Location AV, Production d'événements, DMC, Organisateur de mariage, Congrès, Services, À propos de nous, Contact, Actualités
3. Leave the posts alone, and the global Organization/WebSite settings too. Fixing the Organization name, logo and Twitter link is a separate, later task.
4. Purge the cache.

**Check:** paste `/`, `/av-hire/` and `/fr/location-av/` into the Rich Results Test or the Schema Markup Validator: there should be no Article, and WebPage/Organization should still be present. I can re-crawl all 33 URLs to confirm.
**Rollback:** restore the page from WordPress Revisions, or add the Article schema back in the Schema tab.

## A2. Delete the 2020 static sitemap files

*Finding:* `stale-static-sitemaps` (critical). `/page-sitemap.xml`, `/post-sitemap.xml` and `/sitemap.xml` serve AIOSEO files frozen on 15 Dec 2020. They list 12 URLs, omit 24 live URLs and include none of the FR pages.

1. Over SFTP or the cPanel File Manager, open the web root (the folder containing `wp-config.php`).
2. **Download copies** of `sitemap.xml`, `page-sitemap.xml`, `post-sitemap.xml` and `sitemap.xsl`, plus any other `*sitemap*.xml(.gz)` file that mentions "All In One SEO Pack".
3. **Delete** them. Do not touch `robots.txt`, `.htaccess` or `main-sitemap.xsl`.
4. Go to Rank Math → Sitemap Settings, check that Pages and Posts are enabled, click **Save Changes** (this flushes the rewrite rules), and purge the cache.
5. In Search Console and Bing Webmaster Tools, remove the old sitemap entries and submit `https://www.masterkey.ma/sitemap_index.xml`.

**Check:** `/page-sitemap.xml` should now end with the comment "XML Sitemap generated by Rank Math". The sitemaps should list all indexable URLs, including the 16 FR URLs, and none of `/about-us/`, `/services/` or `/dmc/`. If the FR pages are still missing, I'll log that as a follow-up rather than mark it done. GSC Sitemaps should show "Success".
**Rollback:** re-upload the backed-up files. **If any sitemap path returns 404 or 5xx after deletion, restore the files immediately.**

## A3. Exempt verified crawlers from the anti-bot challenge

*Finding:* `bot-challenge-http-200`. The host's "One moment, please…" page was returned **with status 200** to 2 of 36 politely spaced requests and once for robots.txt. Whether Googlebot was ever affected is unknown.

Send the hosting provider a ticket like this:

> Our site www.masterkey.ma (LiteSpeed) intermittently serves a bot-verification page ("One moment, please… Please wait while your request is being verified") with HTTP 200. On 2026-11-26 it was served for /fr/agence-receptive-a-marrakech/, /marrakech-incoming-travel-agency/ and /robots.txt. Please:
> 1. Exempt **verified** search-engine crawlers (Googlebot, Google-InspectionTool, Bingbot, Applebot), verified by reverse+forward DNS or the published IP ranges, not by user-agent alone.
> 2. Never challenge `/robots.txt` or the sitemap paths.
> 3. Return **429 or 503 with Retry-After** instead of 200 for any challenge or block.
> 4. Send us 30 days of logs showing responses and challenge events for verified Googlebot and Bingbot, as a baseline, and keep a snapshot of the current config.

**Check:** written confirmation from the host. Over the following 14 days, the logs should show 0 challenges served to verified Googlebot or Bingbot. GSC URL Inspection live tests of the 3 URLs above should show real content.
**Rollback:** the host restores the config snapshot. If spam rises, tighten the rule (still with DNS verification) rather than going back to challenging search engines.

---

## Declined

- **Turning off bot protection entirely:** a narrower crawler exemption solves the problem.
- **Allowlisting by user agent only:** user agents are easily spoofed.
- **Committing to an indexing date for the FR pages:** search engines control the timing, and there is no GSC data yet.

## Limitations

- In the JSON plan, `approval.status` stays `pending` by contract until each action's execution is signed off.
- There is no GSC, analytics or log access, so verification relies on re-crawling until access is provided.
- The A3 evidence is a transcribed crawl log; the challenge page bodies were not kept.
- A passing validator proves traceability, not search impact.

## Next step

Tell me when A1, A4 and A2 are done, and I'll re-crawl and fill in the results column of [acceptance-map.md](acceptance-map.md).
