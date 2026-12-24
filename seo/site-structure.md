# Comment masterkey.ma est construit (seo-autopilot, Setup étape 1)

**Exécuté le :** 26/11/2026, en lecture seule. Aucune modification du site.
**Adaptation :** `seo-autopilot` est prévu pour un dépôt de code. masterkey.ma est un **WordPress sans dépôt**. Les « fichiers » sont donc des réglages en base de données, des fichiers d'extensions ou de thème sur l'hébergement Webuzo, et des écrans de l'administration. Sources : code HTML en ligne, API REST, liste des extensions vue depuis l'administration, en-têtes HTTP.

| Élément | Où c'est géré | Fichier ou stockage sous-jacent | Preuve |
|---|---|---|---|
| **Pages et articles** | WordPress → Pages / Articles (éditeur de blocs). Pages de services sur le modèle « Service ». Mise en page avec les blocs All Bootstrap Blocks (`areoi/*`) et les blocs ACF (`acf/bloc-wysiwyg`, `acf/bloc-space`) | Base `wp_posts`. Modèle : `wp-content/themes/masterkey/template-parts/template-service.php`. Blocs ACF : `wp-content/themes/masterkey/` + ACF Pro | REST `/wp/v2/pages?slug=av-hire` → `"template":"template-parts/template-service.php"` |
| **Langues EN/FR** | Polylang (Langues ; traduction reliée dans la boîte « Langues » de chaque page) | Taxonomies Polylang en base. Extension `wp-content/plugins/polylang/` | `<link rel="alternate" hreflang="en|fr">` dans le `<head>` |
| **Titres SEO** | Yoast SEO : champ « Titre SEO » de chaque page, sinon modèle par défaut (Yoast → Réglages → Types de contenu) | Méta `_yoast_wpseo_title` (base). Extension `wp-content/plugins/wordpress-seo/` | Balise `<title>` produite par Yoast |
| **Méta-descriptions** | Yoast SEO, champ « Méta description » (ou éditeur en masse de Yoast) | Méta `_yoast_wpseo_metadesc` | `<meta name="description">` |
| **H1** | Titre de la page WordPress, affiché dans le bandeau par le thème | `wp_posts.post_title` + thème `masterkey` | H1 = titre de la page (constaté lors des modifications C7) |
| **Canonicals** | Yoast, automatique (vers la page elle-même). Peut être forcé par page dans Yoast → Avancé | Méta `_yoast_wpseo_canonical` si forcé | `<link rel="canonical" href=".../av-hire/">` |
| **Indexation (noindex)** | Global : Réglages → Lecture. Par page : Yoast → Avancé | Option `blog_public`, méta `_yoast_wpseo_meta-robots-noindex` | `noindex` sur les conditions d'utilisation (C9) |
| **Sitemap XML** | Yoast, généré à la volée : `/sitemap_index.xml` → `page-`, `post-`, `category-sitemap.xml`. `/sitemap.xml` redirige vers l'index | Aucun fichier physique (les anciens fichiers 2020 ont été supprimés de `public_html`) | Index Yoast, 3 sous-sitemaps |
| **robots.txt** | Généré par WordPress + bloc Yoast (modifiable dans Yoast → Outils → Éditeur de fichiers) | **Virtuel**, aucun fichier `robots.txt` physique | En-tête `Link: <…/wp-json/>` (réponse produite par WordPress), bloc « START YOAST BLOCK » |
| **Données structurées** | Yoast, graphe automatique (WebPage, BreadcrumbList, Organization, WebSite ; Article + Person sur les articles). Organisation : Yoast → Réglages → Représentation du site | Options `wpseo_titles` / `wpseo_social` (base) | `<script class="yoast-schema-graph">` |
| **Redirections** | Extension Redirection (Outils → Redirection) : 16 règles actives + règle `/preprod/*`. Redirection HTTPS faite par le serveur LiteSpeed (réglage Webuzo) | Tables `wp_redirection_*`. Côté serveur, réglage Webuzo et `public_html/.htaccess` | 301 vérifiés le 26/11 |
| **Formulaire de devis** | Contact Form 7. Formulaire choisi par page dans le champ ACF « Select Form Contact » (876 EN / 1044 FR) | Méta ACF par page | Constaté lors de la création des pages |
| **Menus, pied de page, coordonnées** | Apparence → Menus (« Menu header », « Menu header FR »). Site Options (ACF) : adresse, téléphone, réseaux sociaux | Options ACF et menus en base | Lus le 26/11 |
| **Horaires d'ouverture** | Trois endroits à garder identiques à la fiche Google : pages contact 1045 (FR) et 865 (EN), sous « Contact », et données `LocalBusiness` | `footer.php`, `openingHoursSpecification` | En ligne le 24/12/2026 |
| **Site Options : piège des langues** | La page contient les liens FR et EN (bouton Contact, pied de page). Avant le 22/12/2026, elle n'affichait pas les pages FR et **chaque enregistrement effaçait leurs liens**. Un filtre corrige cela. Avant d'enregistrer cette page, vérifier que les 4 services FR y sont affichés | `functions.php`, bloc `MK-OPTIONS-LANGUES` | Testé le 22/12/2026 |
| **Descriptions des photos (alt)** | Médiathèque : « Texte alternatif » = **anglais**, « Texte alternatif (FR) » = français. Remplir les deux à chaque ajout de photo | `inc/image-alt.php`, méta `_mk_alt_fr`, lisible et modifiable par l'API : `/wp/v2/media/<id>`, `meta._mk_alt_fr` | 245 photos complétées le 22/12/2026 |
| **Nom et slogan envoyés à Google** | Nom : Yoast → Réglages essentiels du site. Slogan : Réglages → Général, traduction FR dans Langues → Traductions | Options `wpseo_titles`, `blogdescription`, chaînes Polylang | Données `WebSite` |
| **Textes du bandeau cookies** | Source en français dans Complianz, anglais dans Langues → Traductions (groupe complianz) | Chaînes Polylang | Testé le 22/12/2026 |
| **Suivi** | GTM4WP (`GTM-KH28W392`, relu en ligne le 22/12/2026). Vérification Search Console dans Yoast → Connexions au site (affichée sur l'accueil) | Options des extensions | `GTM-KH28W392` dans le code |
| **Cache** | LiteSpeed Cache (à vider après chaque modification) | Extension + serveur LiteSpeed | Actif |

## Comment ajouter une page « à la manière du site »
Pages → Ajouter, modèle **Service**, mise en page `areoi/div > row > column` avec des titres « title-section », des blocs ACF WYSIWYG et des espaceurs. Ensuite : langue et traduction dans Polylang, titre et description dans Yoast, formulaire dans le champ ACF, entrée de menu. C'est la méthode utilisée pour AV Hire et DMC (voir `migration/journal-modifications-preprod.md`).

## Ce qui manque pour le reste de seo-autopilot
- **Pas de dépôt :** pas de commits pour son « contrôle des faits », ni de PR. Les modifications passent par l'administration WordPress, avec un journal.
- **Search Console non connectée à cette session** : nécessaire pour les positions 8–20, l'indexation et le taux de clic.
- **Aucun accès en lecture aux fichiers du thème** dans cette session : les chemins de fichiers ci-dessus viennent de l'API et du HTML, pas d'une lecture directe du code.
