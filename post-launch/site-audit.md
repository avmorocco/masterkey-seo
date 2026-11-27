# Audit SEO après lancement : www.masterkey.ma

**Statut :** provisoire (audit public du site en ligne. Pas d'accès Search Console, analytics ni journaux serveur)
**Capture :** 26/11/2026, 18 h 39–18 h 55 UTC, environ 15 minutes après la mise en ligne de la nouvelle version
**Crawl :** autorisé par le propriétaire. 58 URL (inventaire REST : 40 pages, 18 articles), plus 16 anciennes URL redirigées et les URL techniques. Requêtes séquentielles espacées de 2,5 s, HTML brut sans exécution du JavaScript.
**Référence avant lancement :** audit du matin (`site-audit.md` à la racine du dossier de travail) (ancien site, 33 URL)

## 1. Charte

| Élément | Valeur |
|---|---|
| Objectif | Vérifier que le lancement préserve le référencement acquis et lister ce qui reste à corriger |
| Pile | WordPress 7.1.5, LiteSpeed, **Yoast SEO**, Polylang (EN par défaut, FR sous `/fr/`), thème `masterkey`, ACF Pro, GTM4WP, Redirection |
| Langues | en-GB, fr-FR |
| Non disponible | Search Console, Bing Webmaster Tools, GA4, journaux serveur, Google Business Profile, Core Web Vitals réels |
| Exclus | `/wp-admin/`, contenus privés, archives de catégories (2 URL listées par Yoast, non auditées) |

## 2. Preuves (`raw/postlaunch-2026-11-26/`)

| Fichier | Prouve | sha256 (12) |
|---|---|---|
| `crawl.json`, `live-pages.json`, `pages/*.html` | Statut, balises robots, canonical, titre, description, H1, hreflang, schéma, images pour les 58 URL | bd04086a88e5 / 1b0979e98dcd |
| `launch-verification.md` | Redirections, chemins de préprod, HTTPS, sitemaps, balises de suivi (script `verify_launch.py --mode live`, corrigé pour les redirections relatives) | — |
| `robots.txt`, `sitemap_index.xml` | Fichiers générés par Yoast | 3e093cadf99d / b206b3cc6cb3 |
| `page-sitemap.xml`, `post-sitemap.xml`, `sitemap.xml` | **Encore les fichiers AIOSEO de 2020** (même empreinte que ce matin) | 43c087c23c82 |

## 3. Avant / après

| Point | Ancien site (matin) | Nouveau site (soir) |
|---|---|---|
| Canonical de `/fr/` | ❌ vers la page d'accueil anglaise | ✅ `/fr/` vers elle-même, et 58/58 canonicals vers la page elle-même |
| Schéma des pages | ❌ `Article` sur 21 pages | ✅ WebPage + Breadcrumb + Organization. `Article` uniquement sur les 18 articles |
| Titres avec la marque en double | ❌ 33/33 | ✅ 0 |
| Métadonnées FR en anglais | ❌ 5 pages | ✅ 0 (aucun doublon de titre ni de description) |
| Images sans alt | ❌ sur toutes les pages | ✅ 0 sur 418 |
| H1 | 1 par page, mais vide sur `/partners/` | ✅ 1 par page, partout |
| Poids HTML | 352–371 Ko | ✅ 25–71 Ko |
| Hreflang EN/FR | ✅ réciproque (sans x-default) | ✅ réciproque sur 58/58 (sans x-default) |
| Anciennes URL | — | ✅ 16/16 en un seul 301 vers une page en 200. 4 pages clés (AV Hire, Location AV, DMC ×2) **à la même URL** |
| Sitemaps | ❌ fichiers 2020 | ❌ **toujours les fichiers 2020** (D1) |
| `http://` → `https://www.` | ❌ 2 sauts | ❌ 2 sauts (D3) |
| Vérification Search Console / GTM | présentes | ✅ présentes |

## 4. Constats

**D** = défaut confirmé, **S** = risque de sécurité, **O** = opportunité, **U** = inconnu.

### Critique

**S1. Identifiant administrateur exposé avec un mot de passe trivial.** Portée : tout le site.
Les données structurées des 18 articles publient l'auteur `adminer@MasterKey`. C'est l'identifiant de connexion du compte **administrateur**, et son mot de passe est identique au nom d'utilisateur (communiqué dans la conversation). La page de connexion est standard (`/wp-login.php`), et le pare-feu de l'ancien site (AIOS) n'existe plus. N'importe qui peut prendre le contrôle du site.
*Action immédiate (propriétaire) :* changer le mot de passe et activer une limitation des tentatives ou la double authentification. Ensuite, donner à ce compte un nom public différent (Utilisateurs → Profil → « Nom à afficher publiquement »), ou attribuer les articles à un auteur éditorial.

**D1. Les fichiers sitemap de 2020 masquent toujours ceux de Yoast.** Portée : découverte de 49 des 58 URL.
`/sitemap.xml`, `/page-sitemap.xml` et `/post-sitemap.xml` sont des fichiers statiques AIOSEO du 15/12/2020, servis avant WordPress. L'index Yoast (`sitemap_index.xml`, déclaré dans robots.txt) renvoie donc vers des listes de 2020 qui contiennent 12 anciennes URL, dont 9 redirigées, et ignorent 49 URL actuelles, dont les 4 pages recréées.
*Action (propriétaire, Webuzo) :* supprimer les 3 fichiers de `public_html`. Puis soumettre `sitemap_index.xml` dans Search Console. Je reverifie ensuite.

### Important

**D2. Le dossier de préprod répond encore.** `/preprod/` et ses pages sont en 200 (`noindex, nofollow`). Pas de risque d'indexation immédiat, mais c'est une deuxième copie du site, avec son administration et ses extensions à maintenir.
*Action :* renommer le dossier `preprod`. La règle Redirection `^/preprod/(.*)$` → `/$1` prendra alors le relais.

**D4. Données Organization minimales.** Le nœud `Organization` s'appelle « MasterKey », sans `sameAs` (Facebook, Instagram et LinkedIn figurent pourtant dans le pied de page), sans adresse ni téléphone. Or l'adresse (35, Avenue Mly Abdellah, Marrakech) et le téléphone (+212 661 343 689) sont visibles sur toutes les pages.
*Action :* Yoast → Réglages → Représentation du site : nom « Master Key Audiovisual », profils sociaux. L'adresse et le téléphone passent par Yoast Local SEO (payant), ou par un schéma `LocalBusiness` ajouté au thème (`seo-schema` / `seo-local`).

### Moyen

**D3. Deux redirections pour `http://`** (`http://www.` → `https://masterkey.ma/` → `https://www.`). Règle serveur héritée. Correctif : les 3 premières lignes de `migration/htaccess-redirects.txt` en haut du `.htaccess`.

**D5. Pages très courtes indexables :** `/our-work/` (29 mots), `/fr/nos-realisations/` (40), `/terms-of-service/` (8), `/fr/conditions-dutilisation/` (9). Les pages contact font environ 80 mots. Compléter les réalisations (projets, lieux, photos légendées), rédiger les conditions ou les mettre en `noindex`.

**D6. Pas de `x-default`** sur les 58 hreflang. Faible effort, mais pas d'option native dans Polylang gratuit (filtre `pll_rel_hreflang_attributes` ou extension).

**O1. Titres et descriptions longs :** 7 titres de plus de 65 caractères (le plus long en fait 120, sur l'article FR « Pourquoi Master Key… ») et 4 descriptions de plus de 165 caractères (dont `/av-hire/` et `/fr/location-av/`). Google risque de les tronquer. À raccourcir dans Yoast.

**O2. Image de partage manquante sur 9 pages** (pas de `og:image`). Définir une image par défaut dans Yoast → Réglages → Représentation du site.

**O3. Suivi :** GTM est présent mais vide côté GA4 (à configurer par le propriétaire). Sans GA4 ni Search Console, l'effet du lancement ne peut pas être mesuré.

### Inconnus

**U1. Indexation réelle :** l'état de l'indexation et l'effet sur les clics ne sont pas observables sans Search Console. À suivre pendant 4 à 8 semaines (`seo-performance`).

**U2. Page anti-bot de l'hébergeur :** aucune pendant ce crawl (0/58 + 0/24). Trois cas ont été vus plus tôt dans la journée. Le ticket à l'hébergeur (A3) reste conseillé.

**U3. Performance réelle :** les mesures de laboratoire du 26/11 sur la même version (Lighthouse mobile 94–97, LCP 2,3–2,6 s) ne remplacent pas les Core Web Vitals des visiteurs.

## 5. Priorités et responsables

| # | Action | Type | Responsable | Effort |
|---|---|---|---|---|
| 1 | **S1** : changer le mot de passe admin, protéger la connexion, nom public d'auteur | Sécurité | Propriétaire | 10 min |
| 2 | **D1** : supprimer les 3 sitemaps 2020, puis soumettre `sitemap_index.xml` | Défaut | Propriétaire (Webuzo) + GSC | 5 min |
| 3 | **D2** : renommer `/preprod/` | Défaut | Propriétaire (Webuzo) | 2 min |
| 4 | **D4** : représentation du site dans Yoast (nom, profils sociaux) + LocalBusiness | Défaut | Éditeur / `seo-schema` | 30 min |
| 5 | **D3** : une seule redirection `http://` | Défaut | Propriétaire / hébergeur | 5 min |
| 6 | **O3** : GA4 dans GTM | Mesure | Propriétaire | 30 min |
| 7 | **D5, O1, O2, D6** : pages courtes, longueurs, image de partage, x-default | Contenu | Éditeur | 2–3 h |

Aucune de ces actions n'a été faite dans cet audit. Elles sont **en attente de validation**.

## 6. Limites
- Analyse limitée au HTML brut et aux URL publiées exposées par l'API REST. Catégories, pièces jointes et pages d'auteur non auditées.
- Aucune donnée Search Console, analytics ou journaux serveur : rien ici ne prouve l'indexation, le classement ou le trafic.
- Capture faite 15 minutes après le lancement. Les caches (LiteSpeed, Google) peuvent encore évoluer.

## 7. Suite
1. Vous : S1, puis D1 et D2 dans Webuzo. Prévenez-moi, et je relance `verify_launch.py --mode live` (objectif : 0 échec).
2. Si vous le souhaitez, je fais D4, O1 et O2 directement dans l'administration WordPress.
3. Avec un accès Search Console : établir une base et suivre le lancement (`seo-performance`).

---

## Mise à jour (26/11/2026, environ 19 h 15 UTC) : sitemaps
**D1 corrigé.** Le propriétaire a supprimé les fichiers 2020. Résultat : `/sitemap.xml` redirige en 301 vers `/sitemap_index.xml`, et les sitemaps Yoast listent 40 pages, 18 articles et 2 catégories. **0 URL indexable manquante.** Contrôle live : 4 échecs restants (D2 `/preprod/` ×2, D3 `http://` ×2).

## Mise à jour (26/11/2026, environ 19 h 45 UTC) : dossier préprod, HTTPS et Search Console
- **D2 corrigé :** `/preprod/` renvoie un 301 vers `/`, et `/preprod/sound-hire/` vers `/sound-hire/`, grâce à la règle Redirection après le renommage du dossier.
- `addl-sitemap.xml` (vide, 2020) est passé à la corbeille et renvoie maintenant une 404. Plus aucun ancien sitemap dans `public_html`.
- Search Console (propriété `https://www.masterkey.ma/`) : seule `sitemap_index.xml` était soumise, et elle a été renvoyée le 26/11. La dernière lecture avant ce renvoi indiquait 12 pages découvertes, sans doute faite avant la suppression des fichiers 2020. **À vérifier sous 1 à 2 jours : la colonne « Pages découvertes » devrait passer à 58 environ.** Une éventuelle propriété Domaine `masterkey.ma` appartient à un autre compte et n'a pas été vérifiée.
- **D3 toujours ouvert :** `http://www.` puis `https://masterkey.ma/` puis `https://www.` (2 sauts). La première redirection est faite par le serveur (LiteSpeed/Webuzo) **avant** le `.htaccess`, sans en-tête WordPress, et vers le domaine sans `www`. La règle ajoutée au `.htaccess` ne s'applique donc pas aux requêtes `http://`. Correctif : dans Webuzo, régler la redirection HTTPS forcée du domaine vers `https://www.masterkey.ma`, ou la désactiver pour laisser faire le `.htaccess`. Impact faible (les deux sauts sont des 301).
- Contrôle live : **2 échecs restants, tous les deux liés à D3**. Pages, redirections, sitemaps et chemins de préprod sont OK.
