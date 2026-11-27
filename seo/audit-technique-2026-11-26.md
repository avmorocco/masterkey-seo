# Audit technique quotidien (seo-autopilot, Daily étape 1) : 26/11/2026, environ 21 h 30 UTC

**Périmètre :** les 58 URL du sitemap Yoast (38 pages, 18 articles, 2 catégories) et les 62 cibles de liens internes hors sitemap. Requêtes séquentielles, HTML brut. Preuves dans `raw/audit-2026-11-26/health.json`.

## ✅ Ce qui passe
- 58/58 en **200**, aucune redirection dans le sitemap.
- 58/58 **canonicals** vers la page elle-même ; aucun `noindex` dans le sitemap ; aucune page bloquée par robots.txt.
- **Un H1** par page ; **aucun titre ni aucune description en double** (hors catégories, voir P2) ; aucun titre de plus de 65 caractères ni aucune description de plus de 165 caractères.
- **Contenu présent dans le HTML serveur** sur toutes les pages (pas de contenu chargé seulement en JavaScript).
- **Aucune page orpheline** : chaque URL du sitemap reçoit au moins un lien d'une autre page.
- 16 anciennes URL : un seul 301 vers une page en 200 (contrôle `verify_launch.py`).

## ❌ Problèmes confirmés

### P1. Lien téléphone cassé dans le pied de page : 58 pages (critique pour les devis)
- **URL :** toutes, par exemple https://www.masterkey.ma/
- **Preuve :** `<a href="+212661343689">+212 (0) 661343689</a>` dans le `<footer>`. Sans `tel:`, le navigateur lit une adresse relative, par exemple `https://www.masterkey.ma/av-hire/+212661343689`, qui renvoie une **404**. Sur mobile, toucher le numéro ouvre une page d'erreur au lieu d'appeler.
- **Correction :** Site Options → Footer → « Phone1 Footer Url » : `+212661343689` → **`tel:+212661343689`**.

### P2. Archives de catégorie « Non classé » indexables et dans le sitemap
- **URL :** https://www.masterkey.ma/category/non-classe/ · https://www.masterkey.ma/fr/category/non-classe-fr/
- **Preuve :** présentes dans `category-sitemap.xml`, sans méta-description, avec un titre en double (« Non classé Archives | Master Key »), une seule page qui les relie, et des liens vers `/author/adminermasterkey/` qui redirigent vers l'accueil.
- **Correction :** Yoast → Réglages → Taxonomies → Catégories → « Afficher les catégories dans les résultats de recherche » : **Non** (les retire aussi du sitemap). À terme, classer les articles dans de vraies catégories (Guides, Actualités).

### P3. Pages très courtes indexables
- **URL :** `/our-work/` (29 mots), `/fr/nos-realisations/` (40 mots).
- **Preuve :** comptage du contenu principal du HTML serveur.
- **Correction :** études de cas (backlog #7, décision C4), ou `noindex` en attendant.

### P4. Page vide liée depuis tout le site
- **URL :** `/terms-of-service/`, liée depuis le pied de page de 29 pages. Elle est en `noindex` depuis aujourd'hui, mais **vide**.
- **Correction :** rédiger les conditions (juridique), ou retirer le lien du menu de pied de page en attendant.

### P5. Redirection `http://` en 2 sauts
- **Preuve :** `http://masterkey.ma/` → 301 `https://masterkey.ma/` → 301 `https://www.masterkey.ma/` (re-test à 20 h 47 UTC).
- **Correction :** dans Webuzo, rediriger le HTTPS forcé directement vers `https://www.masterkey.ma` (faible impact).
