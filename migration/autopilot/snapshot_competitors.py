#!/usr/bin/env python3
"""Instantané des sitemaps concurrents (lecture seule, 2,5 s entre requêtes).
Usage : python3 snapshot_competitors.py AAAA-MM-JJ seo/competitors"""
import re, subprocess, sys, time
UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36'
DOMAINS = ['asimetricaprod.com', 'marrakechaudiovisual.com', 'audiovisualmarrakech.com', 'showpartners.net',
           'www.integral-location.ma', 'ecransledmaroc.com', 'eventscollection.ma', 'menaraanimation.com', 'www.masterkeyevent.com']
DATE, OUT = sys.argv[1], sys.argv[2]

def get(url):
    r = subprocess.run(['curl', '-sS', '-L', '--max-time', '40', '-A', UA, '-o', '-', '-w', '\n__CODE__%{http_code}', url],
                       capture_output=True, text=True, errors='replace')
    time.sleep(2.5)
    body, _, code = r.stdout.rpartition('\n__CODE__')
    body = re.sub(r'<!\[CDATA\[(.*?)\]\]>', r'\1', body, flags=re.S)
    return code.strip() or '000', body

for d in DOMAINS:
    tried, used, urls, queue = [], [], {}, []
    for start in ('sitemap_index.xml', 'sitemap.xml', 'wp-sitemap.xml'):
        u = f'https://{d}/{start}'; c, b = get(u); tried.append(f'{u} -> {c}')
        if c == '200' and '<loc>' in b: queue = [(u, b)]; break
    seen = set()
    while queue:
        u, b = queue.pop(0)
        if u in seen: continue
        seen.add(u); used.append(u)
        if '<sitemapindex' in b:
            for child in re.findall(r'<loc>\s*([^<\s]+)\s*</loc>', b):
                child = child.replace('http://', 'https://', 1)
                c, cb = get(child); tried.append(f'{child} -> {c}')
                if c == '200': queue.append((child, cb))
        else:
            for blk in re.findall(r'<url>(.*?)</url>', b, re.S):
                loc = re.search(r'<loc>\s*([^<\s]+)', blk); lm = re.search(r'<lastmod>\s*([^<\s]+)', blk)
                if loc: urls[loc.group(1)] = (lm.group(1)[:10] if lm else '')
    with open(f'{OUT}/{d}-{DATE}.txt', 'w') as f:
        f.write(f'# {d} sitemap snapshot {DATE}\n# used: {used}\n# tried: {tried}\n')
        for u, lm in sorted(urls.items(), key=lambda x: x[1], reverse=True): f.write(f'{u} | {lm}\n')
    print(d, len(urls), flush=True)
