# Instructions pour Claude : autopilot SEO de www.masterkey.ma

Langue de travail et des rapports : **français**. Propriétaire : Master Key Audiovisual (location AV et production technique, Marrakech).

## Règles
- Lire d'abord `seo/context.md`, `seo/backlog.md` et la fin de `seo/log.md`.
- **Ne jamais modifier le site en ligne sans accord écrit du propriétaire** dans la conversation. L'autopilot hebdomadaire est en **lecture seule** sur le site : il mesure, vérifie et propose.
- N'inventer aucune donnée (marques, quantités, clients, chiffres). Ce qui n'est pas confirmé dans `seo/context.md` reste une question.
- Ne jamais écrire de mot de passe, clé ou jeton dans ce dépôt.
- **Contenus et articles (demande du propriétaire, 29/11/2026)** : pour toute création, vérification ou mise à jour d'articles ou de pages, toujours utiliser les skills `seo-research` (mots-clés, intention de recherche, page propriétaire, doublons), `seo-content` (faits contre `seo/context.md`, utilité, corrections) et, pour les anciens articles, `blog-refresher`. Résultats dans `seo/work/<date>-<sujet>/`.
- **Photos de réalisations (propriétaire, 03/12/2026)** : filigrane « MASTER KEY AV » **au centre, flouté et semi-transparent** (script `migration/watermark_master_key_av.py`), WebP 1600 px. Remplace l'ancienne signature en bas à droite pour toutes les nouvelles photos.
- Crawl limité : une requête toutes les 2 à 3 secondes, user-agent navigateur.

## Passage hebdomadaire (lundi)
1. **Santé du site** : `python3 migration/verify_launch.py --mode live --report seo/reports/verif-AAAA-MM-JJ.md` (redirections, pages, canonicals, hreflang, sitemap, GTM `GTM-KH28W392`). Vérifier aussi : bannière Complianz présente, bouton WhatsApp `https://wa.me/212661343689`, lien `tel:+212661343689`, archives .zip absentes (404).
2. **Concurrents** : relire les sitemaps listés dans `seo/competitors/list.md`, comparer aux instantanés de `seo/competitors/`, noter les nouvelles pages.
3. **Contrôle des faits** : repérer sur le site toute affirmation contraire à `seo/context.md` (DMC, mobilier, chiffres non confirmés).
4. **Rapport** `seo/reports/AAAA-MM-JJ.md` : ce qui a changé, problèmes trouvés (avec URL), 1 à 3 actions proposées tirées du backlog, données attendues du propriétaire.
5. Mettre à jour `seo/backlog.md` si besoin, puis commit et push sur `main` avec un message clair.

## Données à demander au propriétaire
Exports Search Console (Performances : Requêtes, Pages ; Indexation), une fois par mois. Prochaine mesure : 10/12/2026 (J+14 après le lancement), puis 26/12/2026.
