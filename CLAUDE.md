# Instructions pour Claude : autopilot SEO de www.masterkey.ma

Langue de travail et des rapports : **français**. Propriétaire : Master Key Audiovisual (location AV et production technique, Marrakech).

## Règles
- Lire d'abord `seo/context.md`, `seo/backlog.md` et la fin de `seo/log.md`.
- **Ne jamais modifier le site en ligne sans accord écrit du propriétaire** dans la conversation. L'autopilot hebdomadaire est en **lecture seule** sur le site : il mesure, vérifie et propose.
- N'inventer aucune donnée (marques, quantités, clients, chiffres). Ce qui n'est pas confirmé dans `seo/context.md` reste une question.
- Ne jamais écrire de mot de passe, clé ou jeton dans ce dépôt.
- **Contenus et articles (demande du propriétaire, 29/11/2026)** : pour toute création, vérification ou mise à jour d'articles ou de pages, toujours utiliser les skills `seo-research` (mots-clés, intention de recherche, page propriétaire, doublons), `seo-content` (faits contre `seo/context.md`, utilité, corrections) et, pour les anciens articles, `blog-refresher`. Résultats dans `seo/work/<date>-<sujet>/`.
- **Photos de réalisations (propriétaire, 20/12/2026)** : **logo original Master Key en blanc, en bas à gauche, sur un cartouche flouté** (script `migration/watermark_logo_master_key.py`, logo du site `masterkey_logo.png`), WebP 1600 px. Remplace le texte « MASTER KEY AV » centré (03/12, « j'aime pas comment tu le mets ») pour toutes les nouvelles photos. Le logo reste hors des zones des badges des cartes (« Vidéo » en haut à gauche, « N photos » en bas à droite).
- Crawl limité : une requête toutes les 2 à 3 secondes, user-agent navigateur.

## Où chercher (pour lire le moins possible)
- Ce dépôt ne contient pas le site : www.masterkey.ma est sous WordPress. Rien n'est publié depuis ici, mais **le dépôt GitHub est public** : aucune donnée client ni note confidentielle.
- `seo/context.md` : faits confirmés. `seo/backlog.md` : priorités. `seo/log.md` est long : lire seulement la fin (`tail -c 6000 seo/log.md`).
- `seo/work/<date>-<sujet>/` : détail et preuves de chaque intervention. `seo/reports/` : rapports.
- `content/` : contenus et journal des modifications. `theme/masterkey/` : code ajouté au thème WordPress. `migration/` : redirections, contrôles, filigrane des photos.
- Accès WordPress (29/12/2026) : compte Éditeur séparé, dans l'environnement « masterkey-seo ». Mode d'emploi : `seo/work/2026-12-29-acces-claude/index.md`. L'accord écrit reste obligatoire avant toute modification.
- Image de partage (WhatsApp) de l'accueil, de Nos réalisations et d'Actualités : après toute modification de ces six pages, relancer `seo/work/2026-12-29-video-9-points/partage.py`, sinon l'ancienne image revient.
- `raw/` (41 Mo), `seo/competitors/`, `action-plan/`, `post-launch/` : archives. Ne pas les parcourir en entier ; chercher un mot précis avec grep.

## Passage hebdomadaire (lundi)
1. **Santé du site** (tout en une commande : `bash migration/autopilot/run_weekly.sh AAAA-MM-JJ <dossier de journaux>`, qui lance aussi les étapes 2 et 3) : `python3 migration/verify_launch.py --mode live --report seo/reports/verif-AAAA-MM-JJ.md` (redirections, pages, canonicals, hreflang, sitemap, GTM `GTM-KH28W392`). Vérifier aussi : bannière Complianz présente, bouton WhatsApp `https://wa.me/212661343689`, lien `tel:+212661343689`, archives .zip absentes (404), devis en étapes présent (« Étape 1 sur 6 » sur /fr/contact/ et /contact-us/, code entre les marqueurs MK-DEVIS-ETAPES de main.js et main.min.css, source : theme/masterkey/mk-devis-etapes.js). Ne jamais envoyer le formulaire lors des contrôles.
2. **Concurrents** : relire les sitemaps listés dans `seo/competitors/list.md`, comparer aux instantanés de `seo/competitors/`, noter les nouvelles pages.
3. **Contrôle des faits** : repérer sur le site toute affirmation contraire à `seo/context.md` (DMC, mobilier, chiffres non confirmés).
4. **Search Console (lecture seule)** : via Composio (`GOOGLE_SEARCH_CONSOLE_*`, compte « masterkeyevent », propriété `https://www.masterkey.ma/`). Relever les 7 derniers jours disponibles (données décalées de 2-3 jours) contre les 7 précédents : clics, impressions, position ; pages et requêtes principales ; requêtes qui montent ou baissent ; inspection d'URL des pages modifiées dans la semaine. Écrire `seo/search-console-AAAA-MM-JJ.md`. Ne jamais soumettre de sitemap, ajouter de propriété ni rien modifier dans Search Console. Si la connexion échoue, le noter dans le rapport.
5. **Rapport** `seo/reports/AAAA-MM-JJ.md` : ce qui a changé, résumé Search Console, problèmes trouvés (avec URL), 1 à 3 actions proposées tirées du backlog, données attendues du propriétaire.
6. Mettre à jour `seo/backlog.md` si besoin, puis commit et push sur `main` avec un message clair.

## Données à demander au propriétaire
Search Console est lu directement depuis le 14/12/2026 (étape 4) : plus d'export à demander. Demander seulement ce que l'API ne donne pas (rapport Indexation → Pages complet, si besoin).
