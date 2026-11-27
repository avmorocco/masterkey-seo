# Couverture Markdown (découverte par les LLM) : www.masterkey.ma, après lancement

**Statut :** terminé (constat). Capture du 26/11/2026, environ 18 h 40 UTC.
**Périmètre :** les 58 URL canoniques publiées (inventaire REST : 40 pages, 18 articles ; 29 EN, 29 FR). Preuves : `raw/postlaunch-2026-11-26/`.

## Constat

| Contrôle | Résultat |
|---|---|
| `/llms.txt` | **404** |
| `/sitemap.md` | **404** |
| Équivalents `.md` des pages | **0 / 58**. Aucun lien `.md` ni `alternate` Markdown dans les pages crawlées |
| Indice dans robots.txt | aucun (fichier généré par Yoast) |
| Commentaire dans les sitemaps XML | aucun. Les sitemaps servis sont encore ceux de 2020 (voir [site-audit.md](site-audit.md) D1) |

**Couverture : 0 % (0 sur 58).** Ce n'est pas un constat sur l'ensemble du site : les archives et les pièces jointes n'ont pas été inventoriées.

## Éligibilité proposée (à valider par le propriétaire)

| Groupe | Nombre | Proposition |
|---|---|---|
| Pages de services EN/FR (dont AV Hire, Location AV, DMC ×2) | ~30 | Éligibles |
| Accueil, à propos, blog/actualités, contact EN/FR | 10 | Éligibles (blog/actualités comme carte thématique) |
| Articles EN/FR | 18 | Éligibles |
| Conditions d'utilisation, mentions et confidentialité | 4 | Exclues tant qu'elles sont vides ou juridiques. À trancher |
| Pages très courtes (`/our-work/`, `/fr/nos-realisations/`) | 2 | Éligibles une fois complétées |
| `/wp-admin/`, recherche, formulaires, `/wp-json/` | — | Exclus (fonctionnels ou privés) |

## Prérequis
1. Corriger D1 (sitemaps 2020) : les cartes Markdown doivent refléter le même inventaire canonique que le sitemap XML.
2. Stabiliser le contenu (D5, O1).

## Mise en œuvre proposée (en attente de validation)
Profil défini par le propriétaire (`/llms.txt`, `/sitemap.md`, cartes thématiques EN/FR et un `.md` par URL éligible, servis en `text/markdown; charset=utf-8`), généré avec `manage_markdown_site.py` à partir du contenu relu de la même version, puis vérifié en ligne. Sur WordPress, cela passe par des fichiers statiques déposés à la racine, ou par une extension dédiée : à décider avec le propriétaire.

Ce n'est ni un facteur de classement, ni une garantie que les moteurs d'IA récupéreront ou citeront ces pages.
