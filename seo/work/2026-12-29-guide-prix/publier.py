#!/usr/bin/env python3
"""Publie le guide des prix par l'accès « Claude » (extension masterkey-acces-claude).

python3 -I publier.py <site> <dossier de sauvegarde> <copie locale de WordPress>
Le code d'accès n'est jamais ici : la connexion est ajoutée par le réseau de la session (en local, variable MKAC_CODE).
Peut être relancé : ce qui est déjà fait n'est pas refait.
"""
import json, os, subprocess, sys, tempfile, time

SITE, SAVE, WP = sys.argv[1].rstrip('/'), sys.argv[2], sys.argv[3]
HERE = os.path.dirname(os.path.abspath(__file__))
THEME = os.path.join(HERE, '../../../theme/masterkey-guide-prix')
UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36'
LOCAL = '127.0.0.1' in SITE
IMAGE = 'guide-prix-regie-video-symposium-entendre-marrakech.webp'
MODELS = {'en': 2208, 'fr': 2210}
PAGES = {1843: 'pages', 1838: 'pages', 1045: 'pages', 865: 'pages', 2210: 'posts', 2208: 'posts'}


def api(method, path, data=None, upload=None):
    time.sleep(0 if LOCAL else 2.5)
    cmd = ['curl', '-sS', '-A', UA, '--max-time', '120', '-X', method, '-w', '\n%{http_code}']
    if LOCAL:
        cmd += ['-H', 'X-Claude-Key: ' + os.environ['MKAC_CODE']]
    body = None
    if upload:
        cmd += ['-H', 'Content-Type: image/webp', '-H', f'Content-Disposition: attachment; filename="{IMAGE}"', '--data-binary', '@' + upload]
    elif data is not None:
        body = tempfile.NamedTemporaryFile('w', suffix='.json', delete=False, encoding='utf-8')
        json.dump(data, body, ensure_ascii=False)
        body.close()
        cmd += ['-H', 'Content-Type: application/json', '--data-binary', '@' + body.name]
    out = subprocess.run(cmd + [f'{SITE}/wp-json{path}'], capture_output=True, text=True)
    if body:
        os.unlink(body.name)
    text, _, code = out.stdout.rpartition('\n')
    if not code.startswith('2'):
        sys.exit(f'ARRÊT {method} {path} : {code} {text[:400]} {out.stderr[:200]}')
    return json.loads(text)


def replace(contents):
    """Change les phrases avec le code testé de l'extension du guide : {id: contenu} -> {id: [contenu, résultats, texte lisible]}."""
    run = subprocess.run(['php', os.path.join(HERE, 'remplacer.php'), WP, THEME], input=json.dumps(contents), capture_output=True, text=True)
    return json.loads(run.stdout)


me = api('GET', '/wp/v2/users/me?context=edit')
print('connecté :', me['username'], me['roles'])
articles = json.load(open(os.path.join(THEME, 'articles.json'), encoding='utf-8'))

found = {lang: api('GET', f"/wp/v2/posts?context=edit&status=any&slug={a['slug']}") for lang, a in articles.items()}
ids = {lang: posts[0]['id'] for lang, posts in found.items() if posts}
if len(ids) < 2:
    photos = [m for m in api('GET', '/wp/v2/media?context=edit&search=' + IMAGE[:-5]) if IMAGE[:-5] in m['source_url']]
    photo = photos[0] if photos else api('POST', '/wp/v2/media', upload=os.path.join(THEME, 'assets', IMAGE))
    photo = api('POST', f"/wp/v2/media/{photo['id']}", {'title': 'Régie vidéo, Symposium Entendre, Marrakech', 'alt_text': articles['en']['alt'], 'meta': {'_mk_alt_fr': articles['fr']['alt']}})
    print('photo', photo['id'], photo['source_url'], '|', photo['alt_text'], '|', photo['meta']['_mk_alt_fr'])
for lang, a in articles.items():
    if lang in ids:
        continue
    model = api('GET', f'/wp/v2/posts/{MODELS[lang]}?context=edit')
    ids[lang] = api('POST', '/wp/v2/posts', {
        'status': 'draft', 'title': a['title'], 'slug': a['slug'], 'content': a['content'], 'featured_media': photo['id'],
        'author': model['author'], 'categories': model['categories'], 'comment_status': 'closed', 'ping_status': 'closed', 'mk_langue': {'langue': lang}})['id']
api('POST', f"/wp/v2/posts/{ids['fr']}", {'mk_langue': {'langue': 'fr', 'traduction': ids['en']}})
for lang, a in articles.items():
    api('POST', '/wp-abilities/v1/abilities/yoast-seo/update-post-seo-data/run', {'input': {'post_id': ids[lang], 'seo_title': a['seo_title'], 'meta_description': a['description']}})
    post = api('GET', f'/wp/v2/posts/{ids[lang]}?context=edit')
    other = 'en' if lang == 'fr' else 'fr'
    ok = post['content']['raw'] == a['content'] and post['title']['raw'] == a['title'] and post['slug'] == a['slug'] and post['mk_langue'] == {'langue': lang, 'traduction': ids[other]}
    if not ok:
        sys.exit(f"ARRÊT : l'article {lang} enregistré diffère du texte préparé, rien n'est publié ({post['slug']}, {post['mk_langue']})")
    if post['status'] != 'publish':
        post = api('POST', f'/wp/v2/posts/{ids[lang]}', {'status': 'publish'})
    print('article', lang, post['id'], post['status'], post['link'])

os.makedirs(SAVE, exist_ok=True)
raw = {}
for pid, kind in PAGES.items():
    raw[pid] = api('GET', f'/wp/v2/{kind}/{pid}?context=edit')['content']['raw']
    backup = os.path.join(SAVE, f'avant-{pid}.txt')
    if not os.path.exists(backup):
        open(backup, 'w', encoding='utf-8', newline='').write(raw[pid])
for pid, (content, results, words) in replace(raw).items():
    if content != raw[int(pid)]:
        api('POST', f'/wp/v2/{PAGES[int(pid)]}/{pid}', {'content': content})
        saved = api('GET', f'/wp/v2/{PAGES[int(pid)]}/{pid}?context=edit')['content']['raw']
        results.append('enregistré' if replace({pid: saved})[pid][2] == words else 'À CONTRÔLER : texte enregistré différent')
    print('page', pid, results)
