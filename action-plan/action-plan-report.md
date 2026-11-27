# Action Plan: masterkey-fixes-1-4

> Status: **Validated** - the owning suite validator passed before this report was rendered.

## Artifact metadata

| Field | Value |
| --- | --- |
| Artifact type | `action-plan` |
| Artifact ID | `masterkey-fixes-1-4` |
| Schema version | `1.2.0` |
| Created at | 2026-11-26T13:45:00Z |
| Producer | seo-action-plan |
| Mode | Not supplied |
| SHA-256 | `c3e072ae3bd7169c02acf27e82cfea0494fd3f2941042e8d455a96da91b99c0a` |
| Validation as-of | 2026-11-26 |

Validator result: `PASS: seo-action-plan artifact integrity and evidence traceability`

## Scope

Implement the four owner-selected fixes (1-4) from the 2026-11-26 www.masterkey.ma audit.

- **Target Ids:** fr-homepage, sitemap-index, site
- **Locales:** fr-FR, not_applicable

## Collection summary

| Collection | Count |
| --- | ---: |
| Actions | 4 |
| Declined Actions | 3 |

## Actions (4)

### Restore a self-referencing canonical on /fr/

- **Action Id:** a1-fr-home-canonical
- **Title:** Restore a self-referencing canonical on /fr/
- **Priority:** now
- **Risk:** high
- **Risk Flags:** indexing
- **Confidence:** high

### Remove the 2020 AIOSEO static sitemap files so Rank Math's live sitemaps are served

- **Action Id:** a2-remove-static-sitemaps
- **Title:** Remove the 2020 AIOSEO static sitemap files so Rank Math's live sitemaps are served
- **Priority:** now
- **Risk:** high
- **Risk Flags:** indexing
- **Confidence:** high

### Exempt verified search-engine crawlers from the anti-bot challenge and stop serving challenges with HTTP 200

- **Action Id:** a3-bot-challenge-policy
- **Title:** Exempt verified search-engine crawlers from the anti-bot challenge and stop serving challenges with HTTP 200
- **Priority:** now
- **Risk:** high
- **Risk Flags:** crawler-policy, indexing
- **Confidence:** medium

### Remove the Article schema from all 21 pages (keep BlogPosting on posts)

- **Action Id:** a4-pages-schema-webpage
- **Title:** Remove the Article schema from all 21 pages (keep BlogPosting on posts)
- **Priority:** now
- **Risk:** low
- **Risk Flags:** None
- **Confidence:** high

## Declined Actions (3)

### d1-disable-bot-protection

- **Declined Id:** d1-disable-bot-protection
- **Request:** Turn off the hosting anti-bot challenge entirely to guarantee crawler access.
- **Reason:** This would remove abuse protection when a narrower, DNS-verified crawler exemption addresses the observed risk.
- **Revisit When:** The host cannot offer verified-crawler exemptions or non-200 challenge responses.

### d2-ua-allowlist

- **Declined Id:** d2-ua-allowlist
- **Request:** Allowlist crawlers by user-agent string only.
- **Reason:** User-agent strings are trivially spoofed; scrapers would bypass protection.
- **Revisit When:** Never as the only control; acceptable only alongside IP or DNS verification.

### d3-promise-fr-indexing

- **Declined Id:** d3-promise-fr-indexing
- **Request:** Commit to a date by which /fr/ and the FR pages will be indexed.
- **Reason:** Indexing timing is controlled by search engines; no GSC data is available.
- **Revisit When:** GSC access is granted; then track it as an observation, not a commitment.

## Artifact limitations

- Formal approval.status stays 'pending' until the site owner signs off each action's execution; the owner's chat approval to plan fixes 1-4 is recorded in action-plan.md.
- No Search Console, analytics or log access; post-change verification relies on recrawl, plus GSC and logs once access is provided.
- The bot-challenge evidence is a transcribed console log; the challenge HTML bodies were not retained.
- Validation proves traceability, not that the changes will improve search outcomes.

## Interpretation boundary

Validation establishes contract and semantic consistency for the supplied bundle. It does not prove ranking, indexing, retrieval, citation, traffic, revenue, or conversion outcomes.
