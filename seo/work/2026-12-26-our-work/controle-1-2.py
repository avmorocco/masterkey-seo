# Contrôle de la version 1.2 de l'extension sur le vrai site (lecture seule, une demande toutes les 2,2 s)
# python3 -I controle-1-2.py           environ 1 minute : 6 photos de partage, 6 guides, 6 fiches projet, 4 pages de services
# python3 -I controle-1-2.py complet   environ 6 minutes : toutes les pages du sitemap et les 46 fiches projet
# Avant la 1.2 : une photo en trop sur 66 pages (20 guides, 46 fiches). Après : 0. Les pages de services gardent la leur, elles l'affichent.
import re, subprocess, sys, time
from collections import Counter
S = 'https://www.masterkey.ma'
UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36'
PARTAGE = {'/': 'accueil', '/fr/': 'accueil', '/our-work/': 'realisations', '/fr/nos-realisations/': 'realisations', '/blog/': 'actualites', '/fr/actualites/': 'actualites'}
COURT = ['/av-hire-cost-marrakech/', '/fr/prix-location-audiovisuelle-marrakech/', '/how-to-choose-av-company-marrakech/', '/fr/audiovisuel-conference-marrakech/',
         '/our-work/mla-convention-marrakech-2026/', '/fr/nos-realisations/mla-convention-marrakech-2026/', '/about-us/', '/fr/a-propos/', '/av-hire/', '/contact-us/']
seen, bad = {}, []


def get(path):
    if path in seen:
        return seen[path]
    time.sleep(2.2)
    out = subprocess.run(['curl', '-sS', '-m', '45', '-A', UA, '-w', '\n%{http_code}', S + path], capture_output=True, text=True, errors='replace').stdout
    page, _, code = out.rpartition('\n')
    if code != '200' or re.search(r'<b>(?:Warning|Notice|Deprecated|Fatal error)</b>:', page):
        bad.append((path, code, 'page en erreur'))
    seen[path] = page
    return page


def photo(page):
    """Photo de bandeau demandée par le thème : affichée, en trop, ou absente."""
    m = re.search(r'<link\b[^>]*rel="preload"[^>]*/mk-bg/(\d+)-', page)
    return 'aucune' if not m else 'affichée' if f'mk-bg-{m[1]}' in page.split('<body', 1)[-1] else 'en trop'


for path, name in PARTAGE.items():
    page = get(path)
    images = re.findall(r'property="og:image" content="[^"]*/([^"/]+)"', page)
    if images != [f'master-key-audiovisual-partage-{name}.jpg']:
        bad.append((path, 'photo de partage', images))
# LiteSpeed range la règle du menu dans la feuille de styles regroupée
styles = get('/fr/') + ''.join(get(x) for x in re.findall(r'<link[^>]*rel="stylesheet"[^>]*href="%s([^"]+)"' % S, get('/fr/')))
print('photos de partage lues :', len(PARTAGE), '| règle du menu présente :', bool(re.search(r'header \.container ?> ?\.row ?\{ ?flex-wrap: ?nowrap', styles)))
projects = [sorted(set(re.findall(r'href="%s(%s[a-z0-9-]+/)"' % (S, base), get(base)))) for base in ('/our-work/', '/fr/nos-realisations/')]
print('fiches projet trouvées :', [len(x) for x in projects])
if 'complet' in sys.argv:
    maps = re.findall(r'<loc>%s([^<]+)</loc>' % S, get('/sitemap_index.xml'))
    todo = [u for m in maps for u in re.findall(r'<loc>%s(/[^<]*)</loc>' % S, get(m))] + projects[0] + projects[1]
else:
    todo = COURT + projects[0][:2] + projects[1][-2:]
count, extra = Counter(), []
for path in dict.fromkeys(list(PARTAGE) + todo):
    if path.endswith('.xml'):
        continue
    k = photo(get(path))
    count[k] += 1
    if k == 'en trop':
        extra.append(path)
print('photo de bandeau :', dict(count))
print('en trop sur', len(extra), 'pages', extra[:8])
print('problèmes :', bad or 'aucun')
