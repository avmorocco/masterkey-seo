# Markdown discovery coverage: www.masterkey.ma

**Status:** completed (baseline, confirmed by the full crawl of 33 URLs). Capture date: 2026-11-26.
**Scope:** 33 published canonical candidates from the WP REST API (`raw/pages.json`, `raw/posts.json`): 17 EN and 16 FR.

## Baseline

| Check | Result | Evidence |
|---|---|---|
| `/llms.txt` | **404** (HTML, no-store) | header capture, 2026-11-26 |
| `/sitemap.md` | Not present (not requested, so there is no direct proof. Nothing links to it) | — |
| `.md` equivalents for pages | **0 / 33**. No `.md` or alternate-Markdown links on any crawled page | `raw/crawl.json` |
| robots.txt navigation hint | None | `raw/robots.txt` |
| XML sitemap comments pointing to Markdown | None. The served XML sitemaps are stale (see site-audit D2) | `raw/page-sitemap.xml` |

**Coverage: 0% (0 of 33 eligible).** This is not a complete-site claim, because the inventory is REST-only (see Limitations).

## Eligibility disposition (proposed, needs owner review)

| Group | Count | Proposed disposition |
|---|---|---|
| EN service and info pages (home, AV hire, event production, DMC, wedding planner, congress, event services, about, partners, contact) | 10 | Eligible |
| EN `/blog/` archive | 1 | Eligible as a topic map, not a page mirror |
| EN posts | 6 | Eligible |
| FR pages (incl. `/fr/actualites/`) | 10 | Eligible after the FR parity review (FR content last edited Nov 2023) |
| FR posts | 6 | Eligible |
| Newsletter form, search results, `/wp-json/`, `/wp-admin/` | — | Excluded (functional or private) |

## Blocking prerequisite

Fix the sitemap first (site-audit D2). The Markdown maps should mirror the same canonical inventory that the XML sitemap declares. Today the two would disagree.

## Proposed implementation (pending owner approval)

1. Build `private/inventory.json` from the reviewed EN/FR content of the same revision. Then run `manage_markdown_site.py build` → `validate`.
2. Publish `/llms.txt` (two reader-facing sentences pointing to `/sitemap.md`), `/sitemap.md`, EN/FR topic maps, and one `.md` per eligible URL, served as `text/markdown; charset=utf-8`.
3. Add a `#` comment hint in robots.txt and a comment in the XML sitemap index. Keep the existing rules unchanged.
4. After publication, run `live` verification. Owner for upkeep: whoever edits WordPress content, since every edit needs the .md regenerated.

This is an owner-defined delivery profile. It is not a ranking factor and it does not guarantee that AI engines will retrieve or cite the content.

## Limitations

The inventory covers only the REST-exposed `page` and `post` types, and it was not crawled. Unknown URLs (CPTs, media attachments, Polylang archives) have no disposition yet, so a whole-site-complete claim is not possible.
