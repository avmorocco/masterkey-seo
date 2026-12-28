#!/usr/bin/env python3
"""Contrôles complémentaires du lundi (lecture seule, 2,5 s entre requêtes) : Complianz, WhatsApp, tel:, GTM,
archives, redirections d'hôte. Une page anti-robot de l'hébergeur (« One moment, please ») est signalée comme telle."""
import subprocess, time
UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36'
R = 'https://www.masterkey.ma'
def get(url):
    out = subprocess.run(['curl', '-sS', '--max-time', '30', '-A', UA, '-o', '-', '-w', '\n__C__%{http_code} %{redirect_url}', url],
                         capture_output=True, text=True, errors='replace').stdout
    time.sleep(2.5)
    body, _, tail = out.rpartition('\n__C__'); p = tail.split(' ', 1)
    return p[0], (p[1].strip() if len(p) > 1 else ''), body
for p in ['/', '/fr/', '/av-hire/', '/fr/location-av/', '/contact-us/', '/fr/contact/', '/our-work/', '/fr/nos-realisations/']:
    c, _, h = get(R + p)
    print(f'PAGE {p} {c} complianz={"cmplz" in h} wa={"https://wa.me/212661343689" in h} tel={"tel:+212661343689" in h} '
          f'badwa={"wa.me/tel:" in h} gtm={h.count("GTM-KH28W392")} old_gtm={"GTM-54GQG99" in h} challenge={"One moment, please" in h}')
for z in ['masterkey-preprod.zip', 'preprod_backup.zip', 'preprod.zip', 'backup-1-1-2024.zip']:
    c, loc, _ = get(f'{R}/{z}'); print(f'ARCHIVE /{z} {c} {loc}')
for u in ['https://masterkey.ma/', 'http://masterkey.ma/', 'http://www.masterkey.ma/', 'https://masterkey.ma/av-hire/']:
    c, loc, h = get(u); print(f'HOST {u} {c} -> {loc} challenge={"One moment, please" in h}')
