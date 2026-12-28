#!/usr/bin/env python3
"""Contrôle des faits : toutes les URL page/post du sitemap, texte visible, motifs contraires à seo/context.md.
Lecture seule, 2,5 s entre requêtes. Les mentions de DMC comme clients sont normales : à trier à la lecture."""
import html, re, subprocess, time
UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36'
def get(u):
    o = subprocess.run(['curl', '-sS', '-L', '--max-time', '30', '-A', UA, u], capture_output=True, text=True, errors='replace').stdout
    time.sleep(2.5); return o
PAT = {
    'DMC': r'\bDMC\b',
    'mobilier non proposé': r'mange[- ]debout|\bchaises?\b|\bchairs?\b|chapiteau|\btentes?\b|lounge furniture',
    'mobilier/furniture': r'\bmobilier\b|\bfurniture\b',
    '20 ans/years': r'\b(20|twenty|vingt)\+?\s*(ans|years)', '11 ans/years': r'\b(11|eleven|onze)\s*(ans|years)',
    'Crestron': r'crestron', 'témoignages': r't[ée]moignage|testimonial',
    'voiture/jet-ski/quad': r'jet[- ]?ski|\bquads?\b|cal[èe]che|car rental|location de voiture',
    'tiers 2020': r'travel design|enjoy travel', 'certifi': r'certifi',
    'quantités traduction': r'\d+\s*(canaux|channels|récepteurs|receivers|cabines|booths|casques|headsets)',
    'marque non confirmée': r'\b(Shure|Sennheiser|d&b|Martin Audio|Martin MAC|Chauvet|Barco|Absen|Christie|Panasonic|Sony|Blackmagic|Midas|DiGiCo|JBL|QSC|Meyer Sound|Avolites|grandMA|MA Lighting|Roland|Novastar|Epson|Bose|Audio-Technica|ROE|Unilumin)\b',
    'faits retirés': r'depuis 2010|since 2010|agence événementielle ultime|ultimate event agency|MasterKey Pro Solutions|Meet Morocco',
    'délai sans « ouvré »': r'sous un jour(?! ouvré)|sous 24 ?h|within one day|within 24 ?h',
    'chiffres (+ de N)': r'(plus de|over|more than)\s+\d[\d\s,.]*\s*(événements|events|clients|projets|projects)',
}
idx = get('https://www.masterkey.ma/sitemap_index.xml'); urls = []
for sm in re.findall(r'<loc>([^<]+)</loc>', idx):
    if re.search(r'(page|post)-sitemap', sm):
        urls += [u for u in re.findall(r'<loc>([^<]+)</loc>', get(sm)) if not re.search(r'\.(jpe?g|png|webp|gif|svg)$', u)]
print('URLS', len(urls))
for u in urls:
    h = get(u)
    t = re.sub(r'(?is)<(script|style|noscript)\b.*?</\1>', ' ', h)
    t = html.unescape(re.sub(r'(?s)<[^>]+>', ' ', t)); t = re.sub(r'\s+', ' ', t)
    for k, p in PAT.items():
        for m in re.finditer(p, t, re.I):
            print(f'HIT {k} | {u.replace("https://www.masterkey.ma", "")} | …{t[max(0, m.start()-90):m.end()+90]}…')
