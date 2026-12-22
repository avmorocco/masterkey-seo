#!/usr/bin/env python3
"""Post-launch SEO verification for www.masterkey.ma (owner-authorized, rate-limited).

Usage:
  python3 verify_launch.py --mode live     # after launch: every check
  python3 verify_launch.py --mode preprod  # before launch: new-site checks against /preprod/
Writes a Markdown report (default: launch-verification.md next to this script).
"""
import argparse, csv, json, os, re, subprocess, sys, time
from urllib.parse import urljoin
from datetime import datetime, timezone

ROOT = 'https://www.masterkey.ma'
UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 (owner-authorized SEO audit)'
DELAY = 2.5
HERE = os.path.dirname(os.path.abspath(__file__))
Q = '["\']'

def fetch(url, follow=False):
    """Return (status, location, body) without following redirects unless asked."""
    args = ['curl', '-sS', '--max-time', '30', '-A', UA, '-D', '-', '-o', '-', url]
    if follow: args.insert(1, '-L')
    out = subprocess.run(args, capture_output=True, text=True, errors='replace').stdout
    time.sleep(DELAY)
    blocks = re.split(r'\r?\n\r?\n', out)
    status, loc, i = None, None, 0
    while i < len(blocks) and re.match(r'HTTP/', blocks[i]):
        m = re.match(r'HTTP/\S+ (\d+)', blocks[i]); s = int(m.group(1)) if m else None
        if s != 200 or 'Connection Established' not in blocks[i]:
            status = s
            lm = re.search(r'(?im)^location:\s*(\S+)', blocks[i]); loc = urljoin(url, lm.group(1)) if lm else None
        i += 1
    return status, loc, '\n\n'.join(blocks[i:])

def meta(h, pattern):
    m = re.search(pattern, h, re.I | re.S); return m.group(1).strip() if m else None

def empty_links(h):
    """Texts of the links whose href is empty, once each."""
    found = re.findall(r'<a\b[^>]*\shref=(?:""|\'\')[^>]*>(.*?)</a>', h, re.S)
    return sorted({re.sub(r'\s+', ' ', re.sub(r'<[^>]+>', ' ', t)).strip()[:60] or '(image)' for t in found})

def main():
    ap = argparse.ArgumentParser(); ap.add_argument('--mode', choices=['live', 'preprod'], required=True)
    ap.add_argument('--report', default=os.path.join(HERE, 'launch-verification.md')); a = ap.parse_args()
    base = ROOT if a.mode == 'live' else ROOT + '/preprod'
    res = []  # (section, check, ok, detail)
    def add(sec, chk, ok, det=''): res.append((sec, chk, ok, det)); print(('PASS ' if ok else 'FAIL ') if ok is not None else 'INFO ', sec, '|', chk, '|', det, flush=True)

    # 1. Redirect map (live only)
    if a.mode == 'live':
        for r in csv.DictReader(open(os.path.join(HERE, 'redirect-map.csv'))):
            old, new, act = r['old_path'], r['new_path'], r['action']
            if '*' in old: continue
            s, loc, _ = fetch(ROOT + old)
            if act == '301':
                ok = s == 301 and loc == ROOT + new
                det = f'{s} -> {loc}'
                if ok:
                    s2, _, _ = fetch(ROOT + new); ok = s2 == 200; det += f' (target {s2})'
                add('Redirects', old, ok, det)
            else:
                add('Unchanged URLs', old, s == 200, f'{s}' + (f' -> {loc}' if loc else ''))
        for test, want in [('/preprod/', ROOT + '/'), ('/preprod/sound-hire/', ROOT + '/sound-hire/')]:
            s, loc, _ = fetch(ROOT + test); add('Staging paths', test, s == 301 and loc == want, f'{s} -> {loc}')
        for test in ['http://www.masterkey.ma/', 'https://masterkey.ma/', 'http://masterkey.ma/']:
            s, loc, _ = fetch(test); add('Host/HTTPS', test, s == 301 and loc == ROOT + '/', f'{s} -> {loc} (single hop expected)')

    # 2. New-site inventory from REST
    inv = []
    for t in ('pages', 'posts'):
        s, _, body = fetch(f'{base}/wp-json/wp/v2/{t}?per_page=100&_fields=link')
        try: inv += [p['link'] for p in json.loads(body)]
        except Exception: add('Inventory', t, False, f'REST {s}')
    add('Inventory', 'REST URLs', len(inv) > 0, f'{len(inv)} URLs')
    for must in ('/av-hire/', '/fr/location-av/'):
        add('Recreated pages', must, base + must in inv, 'present in REST inventory' if base + must in inv else 'MISSING: create it (pages-a-creer.md)')
    noindex_ok = []
    empty = {}  # link text -> pages where its href is empty (missed until the audit of 22/12/2026)
    for u in inv:
        s, loc, h = fetch(u)
        for t in empty_links(h): empty.setdefault(t, []).append(u.replace(ROOT, ''))
        if 'One moment, please' in h: add('Pages', u, False, 'bot-challenge page served'); continue
        rob = meta(h, r'<meta name=' + Q + r'robots' + Q + r' content=' + Q + r'([^"\']*)') or ''
        can = meta(h, r'<link rel=' + Q + r'canonical' + Q + r' href=' + Q + r'([^"\']*)')
        langs = re.findall(r'hreflang=' + Q + r'([^"\']+)', h)
        legal = re.search(r'/(terms-of-service|conditions-dutilisation)/$', u)
        probs = []
        if s != 200: probs.append(f'status {s}')
        if a.mode == 'live':
            if 'noindex' in rob and not legal: probs.append(f'robots="{rob}"')
            if can != u and not legal: probs.append(f'canonical={can}')
            if '/preprod' in h: probs.append('"/preprod" still in HTML')
        if not langs: probs.append('no hreflang')
        add('Pages', u.replace(ROOT, ''), not probs, '; '.join(probs) or f'robots="{rob or "none"}" canonical={"self" if can == u else can}')
    add('Links', 'no empty link (href="")', not empty, '; '.join(f'"{t}" on {len(p)} pages, e.g. {p[0]}' for t, p in empty.items()))
    # 3. Tags on home
    s, _, h = fetch(base + '/')
    add('Tracking', 'Search Console verification meta', 'google-site-verification' in h, 'expected content lVsgz9DKXoCSMMv72Alcd9z8BJ7wsXNr9gN5iC20VTU (unless verified by DNS)')
    add('Tracking', 'Google Tag Manager GTM-KH28W392', 'GTM-KH28W392' in h, '')
    add('Tracking', 'Hotjar (optional)', None, 'present' if 'hotjar' in h.lower() else 'absent')

    # 4. Sitemaps and robots (live only; robots.txt lives at the root)
    if a.mode == 'live':
        s, _, rb = fetch(ROOT + '/robots.txt')
        add('robots.txt', 'no site-wide Disallow', s == 200 and not re.search(r'(?im)^disallow:\s*/\s*$', rb), f'status {s}')
        add('robots.txt', 'Sitemap line', 'sitemap_index.xml' in rb, '')
        s, _, idx = fetch(ROOT + '/sitemap_index.xml')
        add('Sitemaps', 'index is Yoast', s == 200 and 'yoast' in idx.lower(), f'status {s}')
        locs = set()
        for child in re.findall(r'<loc>([^<]+)</loc>', idx):
            s, _, x = fetch(child)
            add('Sitemaps', child.replace(ROOT, ''), s == 200 and 'All In One SEO' not in x and '/preprod' not in x, f'status {s}' + (' STALE AIOSEO FILE' if 'All In One SEO' in x else ''))
            locs |= set(re.findall(r'<loc>([^<]+)</loc>', x))
        page_locs = {l for l in locs if not re.search(r'\.(jpe?g|png|webp|gif|svg)$', l)}
        missing = [u for u in inv if u not in page_locs and not re.search(r'/(terms-of-service|conditions-dutilisation)/$', u)]
        add('Sitemaps', 'all indexable URLs listed', not missing, f'missing {len(missing)}: {missing[:8]}')
        for st in ('/sitemap.xml', '/page-sitemap.xml', '/post-sitemap.xml'):
            s, loc, x = fetch(ROOT + st)
            add('Sitemaps', f'{st} not the 2020 file', 'All In One SEO' not in x, f'{s}' + (f' -> {loc}' if loc else ''))

    # Report
    now = datetime.now(timezone.utc).strftime('%Y-%m-%d %H:%M UTC')
    fails = [r for r in res if r[2] is False]
    L = [f'# Launch verification ({a.mode}): www.masterkey.ma', '',
         f'**Run:** {now} · **Checks:** {len(res)} · **Failed:** {len(fails)} · **Result:** {"PASS" if not fails else "FAIL"}', '',
         '| Section | Check | Result | Detail |', '|---|---|---|---|']
    L += [f'| {s} | `{c}` | {"✅" if ok else ("❌" if ok is False else "ℹ️")} | {d} |' for s, c, ok, d in res]
    L += ['', 'Checks prove delivered HTML/HTTP state only; they do not prove indexing, rankings or traffic.']
    open(a.report, 'w').write('\n'.join(L) + '\n'); print('report:', a.report, '| failed:', len(fails))

if __name__ == '__main__':
    main()
