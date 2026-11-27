# Plan de migration : `/preprod/` → `www.masterkey.ma`

**Statut :** prêt à exécuter. Décisions prises le 26/11 : **recréer `/av-hire/` et `/fr/location-av/`, et migrer les pages DMC aux mêmes URL** (contenu prêt dans [pages-a-creer.md](pages-a-creer.md)). Il reste l'exécution, qui demande un accès admin/hébergement. Aucune modification n'a été faite sur le site.
**Mesures :** [§6](#6-mesures-avant-lancement-26112026) · contrôle automatique : [verify_launch.py](verify_launch.py) · dernier pré-contrôle : [preprod-precheck.md](preprod-precheck.md)
**Constats :** 26/11/2026. Crawl autorisé de 54 URL de préprod et des 33 URL actuelles. Preuves dans `raw/preprod-2026-11-26/`.
**Fichiers :** [redirect-map.csv](redirect-map.csv) (38 lignes) · [htaccess-redirects.txt](htaccess-redirects.txt) (règles prêtes à coller)

Le domaine ne change pas : pas de « changement d'adresse » dans Search Console. Ce qui protège le référencement acquis, c'est **une redirection 301 directe de chaque ancienne URL vers son équivalent**, et **un nouveau site indexable dès la mise en ligne**. Aucune migration ne garantit de garder 100 % des positions. Une fluctuation de quelques semaines est normale.

## 1. État de la préprod

| Point | Résultat | Action |
|---|---|---|
| Indexation | **`noindex, nofollow` sur 54/54 pages** (réglage WordPress « Demander aux moteurs de ne pas indexer ») | Correct pour une préprod. **À décocher au lancement, sinon tout le site sort de Google** |
| Canonical | absente sur 54/54 (Yoast ne la met pas sur les pages en noindex) | Apparaîtra automatiquement après le lancement, à vérifier |
| Plugin SEO | **Yoast** (le site actuel utilise Rank Math) | Les redirections enregistrées dans Rank Math seront perdues : elles sont remplacées par le `.htaccess` |
| Fichiers sitemap | Yoast utilise **les mêmes noms** (`page-sitemap.xml`, `post-sitemap.xml`) que les vieux fichiers AIOSEO de 2020 à la racine | **Supprimer ces vieux fichiers est obligatoire** (ancienne action A2), sinon ils masqueront aussi les sitemaps du nouveau site |
| Hreflang EN/FR | 54/54, réciproques | ok (ajouter `x-default` = EN, optionnel) |
| H1 / méta-descriptions / alt images | 1 H1 par page, 54/54 descriptions, 414/414 images avec alt | ok |
| Poids HTML | 24–72 Ko (contre ~360 Ko aujourd'hui) | gros progrès |
| Schéma | WebPage + Organization + Breadcrumb partout. Article seulement sur les 18 articles | ok (corrige l'ancien défaut A4) |
| Pages très courtes | `/our-work/` (29 mots), `/fr/nos-realisations/` (40), `/terms-of-service/` (8), `/fr/conditions-dutilisation/` (9), pages contact (~80) | Compléter avant le lancement ou mettre en noindex (conditions vides) |
| Articles | les 12 anciens articles existent avec **le même slug** | aucune redirection nécessaire |
| Liens codés en dur | 7 liens vers la racine, 1 vers `/preprod` | réglés par le remplacement d'URL (étape B3) |
| Page « One moment, please » | 3/54 requêtes concernées | ticket hébergeur A3 toujours valable |

## 2. Décisions prises (26/11/2026)

| Ancienne page | Décision | Effet |
|---|---|---|
| `/av-hire/` + `/fr/location-av/` | **Recréées** dans le nouveau site, à la même URL | Pas de redirection ; contenu dans [pages-a-creer.md](pages-a-creer.md) §1–2 |
| `/dmc-marrakech/` + `/fr/dmc-marrakech-maroc/` | **Migrées** à la même URL | Pas de redirection ; [pages-a-creer.md](pages-a-creer.md) §3–4. L'ancienne redirection `/dmc/` pointe désormais vers `/dmc-marrakech/` |

Correspondance finale : **21 URL inchangées, 17 redirections 301**, toutes directes, sans chaîne.

Changements d'intention à accepter : `/wedding-planner-marrakech/` → `/wedding/` (on passe de « wedding planner » à « production technique de mariage ») et `/event-services/` → `/technical-event-production/`.

**Idéalement, avant de décider :** exportez de Search Console (Performances → Pages, 12 derniers mois) la liste des URL qui reçoivent des clics, ainsi que les liens externes (Liens → Pages les plus liées). Je n'ai pas cet accès. C'est le seul moyen de savoir quelles pages comptent vraiment.

## 3. Procédure de lancement

### A. La veille
1. **Sauvegarde complète du site actuel** (fichiers + base de données), conservée hors du dossier public. C'est le plan de retour en arrière.
2. Sauvegarde complète de la préprod.
3. Copier le dossier `wp-content/uploads` actuel (images 2020–2025) pour le fusionner ensuite. Les anciennes images restent ainsi à la même adresse (Google Images, liens externes).
4. ✅ *Fait le 26/11 ([journal](journal-modifications-preprod.md)).* **Créer les 4 pages** de [pages-a-creer.md](pages-a-creer.md) dans la préprod (modèle Service, slugs exacts, traductions reliées dans Polylang, menu). Compléter les pages très courtes (`/our-work/`, `/fr/nos-realisations/`, conditions d'utilisation).
5. Vérifier qu'aucune extension de la préprod ne bloque l'indexation (mode maintenance, « coming soon », mot de passe).
6. **Reporter les balises de suivi dans la préprod** (elles sont sur l'ancien site, pas sur la nouvelle version) :
   - ✅ *Fait le 26/11.* **Vérification Search Console :** Yoast → Réglages → Connexions du site → Google : `lVsgz9DKXoCSMMv72Alcd9z8BJ7wsXNr9gN5iC20VTU`. Sans elle, Search Console peut perdre la validation de votre propriété juste au moment où vous en avez besoin (sauf si elle est validée par DNS : vérifiez dans Search Console → Paramètres → Validation de la propriété).
   - **Google Tag Manager `GTM-54GQG99`**, avec le même plugin ou le même code que sur l'ancien site. Ouvrez le conteneur GTM et vérifiez qu'il contient un **tag GA4**. L'ancien tag `UA-210764015-1` (Universal Analytics) ne collecte plus rien depuis 2024. S'il n'y a pas de GA4, créez-le maintenant, sinon vous n'aurez aucun chiffre de trafic pour comparer avant et après.
   - Hotjar : facultatif, à reprendre si vous l'utilisez encore.
7. **Pré-contrôle :** prévenez-moi et je relance `verify_launch.py --mode preprod`. Les 4 pages et les balises de suivi doivent passer au vert.

### B. Mise en ligne (de préférence en période creuse)
1. Déployer la préprod à la racine. Utiliser l'outil « staging → live » de l'hébergeur s'il existe, sinon Duplicator, All-in-One WP Migration ou WP-CLI.
2. Fusionner l'ancien `wp-content/uploads` avec le nouveau, sans écraser les fichiers du nouveau.
3. **Remplacer les URL dans la base de données** (gère les données sérialisées) :
   ```bash
   wp search-replace 'https://www.masterkey.ma/preprod' 'https://www.masterkey.ma' --all-tables --precise --dry-run
   ```
   Si le résultat est cohérent, relancer sans `--dry-run`. Faire de même pour la variante échappée `https:\/\/www.masterkey.ma\/preprod`.
4. Réglages → Général : les deux adresses doivent être `https://www.masterkey.ma`.
5. **Réglages → Lecture : DÉCOCHER « Demander aux moteurs de recherche de ne pas indexer ce site ».**
6. Réglages → Permaliens : cliquer sur Enregistrer, sans rien changer.
7. **Supprimer les vieux fichiers à la racine** : `sitemap.xml`, `page-sitemap.xml`, `post-sitemap.xml`, `sitemap.xsl` (AIOSEO 2020).
8. Désactiver Rank Math s'il traîne encore. Un seul plugin SEO doit être actif (Yoast).
9. Coller le contenu de [htaccess-redirects.txt](htaccess-redirects.txt) dans le `.htaccess` racine, **au-dessus** de `# BEGIN WordPress`. Ne **pas** reprendre l'ancienne redirection `/about-us/` → `/event-agency-marrakech/` : `/about-us/` devient une vraie page, et la garder créerait une boucle.
10. Supprimer ou renommer le dossier `/preprod/` (sauvegarde gardée hors du dossier public). La règle `/preprod/*` → `/*` s'applique alors.
11. Vider le cache LiteSpeed et le CDN.

### C. Juste après (je m'en charge dès que vous me prévenez)
Je lance `python3 verify_launch.py --mode live`. Il contrôle :
- les 33 anciennes URL et les 3 anciennes redirections : un seul 301 vers la bonne cible, ou 200 pour les URL inchangées ;
- les 54 nouvelles pages : statut 200, **`index, follow`**, canonical vers elle-même et **sans `/preprod/`**, hreflang sans `/preprod/` ;
- les sitemaps : générés par Yoast, toutes les URL indexables présentes, aucune URL `/preprod/` ;
- robots.txt : pas de `Disallow: /` ;
- `/preprod/...` redirigé vers la racine ;
- aucune redirection en chaîne ou en boucle.

### D. Search Console (vous)
1. Sitemaps : supprimer les anciens, soumettre `https://www.masterkey.ma/sitemap_index.xml`, puis faire de même dans Bing Webmaster Tools.
2. Inspection d'URL → Demander l'indexation pour `/`, `/fr/` et les principales pages de services.
3. Suivre pendant 4 à 8 semaines : Pages (indexées / non indexées), Performances par page (anciennes vs nouvelles URL), Statistiques d'exploration.

## 4. Retour en arrière
Si un problème bloquant apparaît (site cassé, pages en noindex massivement, erreurs 5xx) : restaurer la sauvegarde A1 (fichiers + base) et retirer le bloc `.htaccess`. Garder la sauvegarde **au moins 3 mois**.

## 5. Ce qui reste valable des actions précédentes
- **A2 (vieux sitemaps)** : intégrée à l'étape B7, obligatoire.
- **A1 (/fr/ canonical) et A4 (schéma Article)** : rendues inutiles par le nouveau site, qui est correct sur ces deux points. À revérifier après le lancement.
- **A3 (ticket hébergeur pour la page anti-bot)** : toujours à envoyer, et de préférence avant le lancement.

## 6. Mesures avant lancement (26/11/2026)

### Performance : Lighthouse 12.6.1, mobile, mesure en laboratoire

| Page | Perf | Accessibilité | Bonnes pratiques | SEO* | LCP | TBT | Poids transféré |
|---|---|---|---|---|---|---|---|
| Accueil, actuel | 68 | 72 | 93 | 100 | 6,2 s | 204 ms | 2 073 Ko |
| Accueil, nouveau | **94** | **98** | **100** | 66* | **2,3 s** | 6 ms | 956 Ko |
| Page service, actuelle (`/event-production/`) | 76 | 85 | 93 | 100 | 6,9 s | 55 ms | 1 640 Ko |
| Page service, nouvelle (`/technical-event-production/`) | **96** | **100** | **100** | 66* | **2,6 s** | 28 ms | 771 Ko |
| Article, actuel | 74 | 89 | 93 | 100 | 9,5 s | 33 ms | 1 709 Ko |
| Article, nouveau | **97** | **100** | **100** | 66* | **2,3 s** | 0 ms | 865 Ko |

\* Le seul point SEO en échec sur le nouveau site est `is-crawlable`, c'est-à-dire le `noindex` de préprod. Il disparaît à l'étape B5.
Limites : une seule mesure par page, depuis un serveur de test, réseau mobile simulé. Les scripts tiers de l'ancien site (GTM, Analytics, unpkg) étaient bloqués par le réseau de la session, ce qui **avantage l'ancien site** dans ces chiffres : l'écart réel est probablement plus grand. Ce sont des mesures de laboratoire, pas les Core Web Vitals de vos visiteurs réels (à suivre dans Search Console après le lancement).
Accessibilité de l'ancien site : contrastes, liens sans nom, attributs ARIA. Nouveau site : seulement un ordre de titres à revoir sur l'accueil (`heading-order`).

### Préprod (crawl de 54 URL et pré-contrôle)
- 54/54 en statut 200, H1 unique, hreflang réciproque, méta-description présente, 414/414 images avec alt.
- Pré-contrôle [preprod-precheck.md](preprod-precheck.md) : **6 échecs, tous attendus avant lancement** (les 4 pages à créer, la balise Search Console, GTM).
- Page anti-bot : 3/54 requêtes concernées pendant le crawl (ticket hébergeur A3).

### Suivi des données (manque important)
| Élément | Ancien site | Nouveau site |
|---|---|---|
| Vérification Search Console (balise meta) | présente | **absente** |
| Google Tag Manager `GTM-54GQG99` | présent | **absent** |
| Universal Analytics `UA-210764015-1` | présent (ne collecte plus rien depuis 2024) | absent (normal) |
| Hotjar | présent | absent |

### Base de comparaison après le lancement
- Ancien site : crawl complet du 26/11 (`raw/crawl.json`, 36 URL), Lighthouse ci-dessus.
- À fournir par vous, de préférence **avant** le lancement : export Search Console (Performances → Pages et Requêtes, 3 et 12 derniers mois). C'est la seule base fiable pour mesurer l'effet de la migration sur les clics.

## Limites
- Pas d'accès Search Console : le choix des pages prioritaires repose sur la structure des pages, pas sur le trafic réel.
- Je n'ai pas inventorié les archives (catégories, auteurs, pièces jointes) de l'ancien site. Si Search Console montre du trafic dessus, il faudra ajouter des redirections.
- HTML brut analysé, sans exécution du JavaScript.
- Je n'ai pas d'accès admin, FTP ou hébergement, donc je ne peux pas exécuter la migration moi-même. J'ai préparé tout ce qu'il faut, et je vérifierai le résultat.

## 7. Accès pour exécuter depuis cette session (26/11/2026, 14:55 UTC)

| Accès | État | Ce que ça permet |
|---|---|---|
| WordPress REST (mot de passe d'application « WordPress masterkey.ma (Claude SEO) ») | **Enregistré, mais pas encore reçu par WordPress** : `rest_not_logged_in` sur la préprod **et** à la racine, alors que le même mécanisme fonctionne sur avconnect.ma | Créer et publier les 4 pages, puis vérifier |
| cPanel (2083/2087/8443), SSH/SFTP (22) | **Bloqués** par le réseau de la session (HTTPS 443 seulement) | Déploiement, base de données, fichiers sitemap, `.htaccess` : impossible depuis ici |
| Ordinateur du propriétaire relié (Remote Control) | Aucun dossier partagé | Permettrait FTP/SSH depuis votre machine |

**Cause probable du refus WordPress :** le serveur ne transmet pas l'en-tête `Authorization` à PHP, ce qui est fréquent sur les hébergements mutualisés. Correctif (sans risque, réversible) : en haut de `/preprod/.htaccess`, au-dessus de `# BEGIN WordPress` :
```
SetEnvIf Authorization "(.*)" HTTP_AUTHORIZATION=$1
```
À vérifier aussi : le mot de passe d'application a bien été créé dans `/preprod/wp-admin/` (et non sur l'ancien site), et aucune extension de sécurité ne désactive les mots de passe d'application.
