#!/usr/bin/env python3
"""Image de partage (WhatsApp, LinkedIn) de l'accueil, de Nos réalisations et d'Actualités, par l'accès de Claude.

python3 -I partage.py <dossier de sauvegarde> <numéro de page> [...]          met la nouvelle image
python3 -I partage.py <dossier de sauvegarde> --retirer <numéro de page> [...] revient à la situation d'avant
Le code d'accès est ajouté par le réseau de la session. Peut être relancé.

Avec l'extension masterkey-our-work 1.2 ou plus : la photo est rangée dans le champ de Yoast (`mk_partage`) et résiste aux
modifications de la page. Ce script ne sert alors qu'à changer une photo.

Sans elle, trois enregistrements dans une seule demande : Yoast note l'image de partage au moment où la page est enregistrée,
à partir de la photo mise en avant. Si cette photo reste sur la page, le thème la précharge pour chaque visiteur (120 à 144 Ko)
sans l'afficher. Le lot la pose, fait relire la page par Yoast, puis la retire : seule l'image de partage change.
Limite : une modification ultérieure de la page fait relire Yoast et remet l'image par défaut. Relancer alors ce script.
"""
import difflib, html, json, os, re, subprocess, sys, tempfile, time

SITE = 'https://www.masterkey.ma'
HERE = os.path.dirname(os.path.abspath(__file__))
UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36'
IMAGES = {
    'accueil': ('Image de partage : accueil', "Opening night of M&I Global Fest 2024: hall, chandeliers and light beams towards the stage",
                "Soirée d'ouverture du M&I Global Fest 2024 : salle, lustres et faisceaux lumineux vers la scène"),
    'realisations': ('Image de partage : Nos réalisations', 'Plenary session in front of the giant “Innovate with Data” LED wall, Dell Technologies at the Hyatt Regency Casablanca',
                     'Salle plénière face au mur LED géant « Innovate with Data », Dell Technologies au Hyatt Regency Casablanca'),
    'actualites': ('Image de partage : Actualités', 'Video control desk with several cameras at the Entendre Symposium 2026 in Marrakech',
                   'Régie vidéo avec plusieurs caméras au Symposium Entendre 2026 à Marrakech'),
}
PAGES = {541: 'accueil', 923: 'accueil', 1302: 'realisations', 1495: 'realisations', 861: 'actualites', 1052: 'actualites'}


def curl(args, url):
    time.sleep(2.2)
    out = subprocess.run(['curl', '-sS', '-A', UA, '--max-time', '90', '-w', '\n%{http_code}'] + args + [url], capture_output=True, text=True)
    text, _, code = out.stdout.rpartition('\n')
    if not code.startswith('2'):
        sys.exit(f'ARRÊT {url} : {code} {text[:300]} {out.stderr[:200]}')
    return text


def api(path, data=None, upload=None):
    args = []
    if upload:
        args = ['-X', 'POST', '-H', 'Content-Type: image/jpeg', '-H', f'Content-Disposition: attachment; filename="{os.path.basename(upload)}"', '--data-binary', '@' + upload]
    elif data is not None:
        with tempfile.NamedTemporaryFile('w', suffix='.json', delete=False, encoding='utf-8') as body:
            json.dump(data, body, ensure_ascii=False)
        args = ['-X', 'POST', '-H', 'Content-Type: application/json', '--data-binary', '@' + body.name]
    return json.loads(curl(args, SITE + '/wp-json' + path))


def lines(page):
    """Page publique, une balise ou un texte par ligne, sans les codes qui changent à chaque visite."""
    page = re.sub(r'("?(?:nonce|_wpnonce|ajax_nonce|security)"?\s*[:=]\s*)"[^"]*"', r'\1""', page)
    page = re.sub(r'(<script type="application/ld\+json"[^>]*>)(.*?)(</script>)', lambda m: m[1] + '\n' + json.dumps(json.loads(m[2]), ensure_ascii=False, indent=0) + '\n' + m[3], page, flags=re.S)
    return [html.unescape(x).strip() for x in re.sub(r'(<[^>]+>)', r'\n\1\n', page).split('\n') if x.strip()]


save, remove = sys.argv[1], '--retirer' in sys.argv
ids = [int(x) for x in sys.argv[2:] if x.isdigit()]
os.makedirs(save, exist_ok=True)
photos = {}
for name in ({PAGES[i] for i in ids} if not remove else ()):
    file = f'{HERE}/images/master-key-audiovisual-partage-{name}.jpg'
    slug = os.path.basename(file)[:-4]
    known = [m for m in api(f'/wp/v2/media?context=edit&search={slug}&x={time.time()}') if slug in m['source_url']]
    photo = known[0] if known else api('/wp/v2/media', upload=file)
    title, en, fr = IMAGES[name]
    photo = api(f"/wp/v2/media/{photo['id']}", {'title': title, 'alt_text': en, 'meta': {'_mk_alt_fr': fr}})
    photos[name] = photo['id']
    print('photo', photo['id'], photo['source_url'], photo['media_details'].get('width'), 'x', photo['media_details'].get('height'), '|', html.unescape(photo['alt_text']), '|', photo['meta']['_mk_alt_fr'])
for i in ids:
    before = api(f'/wp/v2/pages/{i}?context=edit&x={time.time()}')
    public = curl([], before['link'])
    if not os.path.exists(f'{save}/page-{i}.json'):
        json.dump(before, open(f'{save}/page-{i}.json', 'w', encoding='utf-8'), ensure_ascii=False)
        open(f'{save}/page-{i}.html', 'w', encoding='utf-8').write(public)
    photo = 0 if remove else photos[PAGES[i]]
    if before['featured_media'] not in (0, photo) and not remove:
        sys.exit(f"ARRÊT : la page {i} a déjà une autre photo ({before['featured_media']})")
    if 'mk_partage' in before:
        api(f'/wp/v2/pages/{i}', {'mk_partage': photo})
    else:
        steps = [0] if remove else [photo, photo, 0]
        batch = api('/batch/v1', {'validation': 'require-all-validate', 'requests': [
            {'method': 'POST', 'path': f'/wp/v2/pages/{i}', 'body': {'featured_media': x}} for x in steps]})
        if [x['status'] for x in batch['responses']] != [200] * len(steps):
            sys.exit(f"ARRÊT page {i} : {json.dumps(batch)[:400]}")
    after = api(f'/wp/v2/pages/{i}?context=edit&x={time.time()}')
    same = all(before[k] == after[k] for k in ('content', 'title', 'excerpt', 'slug', 'status', 'template', 'parent', 'menu_order', 'mk_langue', 'meta', 'author'))
    now = curl([], after['link'])
    print('\n==', i, after['link'], '| photo rangée dans Yoast', after.get('mk_partage', 'non (extension avant 1.2)'), '| texte et réglages de la page identiques :', same, '| image de partage :', re.search(r'og:image" content="([^"]+)', now)[1].rsplit('/', 1)[1])
    for x in difflib.unified_diff(lines(public), lines(now), lineterm='', n=0):
        if x[:1] in '+-' and x[:3] not in ('+++', '---'):
            print('   ', x[:200])
