# Checklist de lancement en 19 points : masterkey.ma (26/11/2026, environ 22 h 30 UTC)

Légende : ✅ conforme · 🔧 corrigé aujourd'hui · 📝 brouillon à valider · ⚠️ action de votre côté

| # | Point | État | Preuve / ce qui a été fait |
|---|---|---|---|
| 1 | Sitemap + robots.txt | ✅🔧 | Sitemaps Yoast seuls en ligne (anciens fichiers supprimés). **Archives « Non classé » passées en `noindex` et retirées du sitemap** (Yoast → Taxonomies). robots.txt Yoast, sans blocage, avec `Sitemap:` |
| 2 | Politique de confidentialité | 📝 | La page existe mais contient le **modèle WordPress par défaut** (commentaires, Gravatar…). Brouillon FR/EN conforme au fonctionnement réel : `content/legal/brouillons-juridiques.md` §1 |
| 3 | Conditions d'utilisation | 📝 | Pages vides (en `noindex` depuis aujourd'hui). Brouillon mentions légales + CGU FR/EN : §2 |
| 4 | Bannière cookies | 📝 | Aucune aujourd'hui (seul le cookie de langue est déposé). Plan Complianz + Consent Mode v2, à installer **avec GA4** : §3 |
| 5 | Secrets hors du frontend | ✅🔧⚠️ | Aucune clé ni aucun jeton dans le HTML (fil Instagram généré côté serveur, `.env` et `debug.log` en 403). **Corrigé :** le nom public et le slug du compte admin ne révèlent plus l'identifiant (`adminermasterkey` → `master-key-audiovisual`, affiché « Master Key Audiovisual » dans l'API et le schéma). **À faire par vous :** changer le mot de passe de `adminer@MasterKey` (identique au nom d'utilisateur) ; supprimer `readme.html` et `license.txt` dans Webuzo (ils révèlent la version de WordPress) ; envisager une limitation des tentatives de connexion et la désactivation de XML-RPC |
| 6 | Image de partage social | 🔧 | **Image par défaut Yoast définie** (« Turn-Key Event Production ») : les pages sans image (par exemple `/blog/`) en ont maintenant une |
| 7 | HTTPS forcé | ✅⚠️ | HTTP → HTTPS actif sur toutes les variantes, mais en 2 sauts pour `http://` (réglage serveur Webuzo). Pas d'en-tête HSTS : à ajouter côté serveur quand la redirection sera en 1 saut |
| 8 | Responsive mobile | ✅ | Balise viewport présente ; Lighthouse mobile OK ; pas de débordement horizontal sur les pages testées |
| 9 | Titres et méta-descriptions | ✅ | 58/58 présents et uniques, de 43 à 65 caractères pour les titres, 120 à 165 pour les descriptions (audit du 26/11) |
| 10 | Page 404 personnalisée | ✅ | Le thème affiche une 404 avec menu, recherche et liens (statut 404 correct). Détail : titre « Page not found » aussi sur `/fr/` |
| 11 | Texte alternatif des images | ✅ | 418/418 images avec `alt` (crawl du 26/11) |
| 12 | Compression des images | ✅⚠️ | Imagify actif (optimisation automatique, WebP générés). Mais **l'affichage des WebP est désactivé** : les JPG de 109 à 122 Ko de l'accueil sont encore servis. Option « Afficher les images WebP » à activer après un test visuel (la balise `<picture>` peut modifier la mise en page du thème) |
| 13 | Vitesse de chargement | ✅ | Lighthouse mobile sur le site en ligne : **95** (accueil, AV Hire, contact) ; LCP 2,6 s ; CLS ≈ 0 ; TBT ≤ 10 ms |
| 14 | Contraste des couleurs | ✅ | Aucun échec `color-contrast` (accessibilité 98–100). Seul point : un `h5` hors hiérarchie sur l'accueil |
| 15 | Favicon | ✅ | Icône du site 32/180/192 px déclarée. `/favicon.ico` en 404 (sans gravité, les navigateurs utilisent les balises) |
| 16 | Liens cassés | ✅🔧 | Lien téléphone du pied de page réparé plus tôt (58 pages). Liens internes : 0 cassé. Liens externes (réseaux sociaux, WhatsApp) non testables depuis cette session |
| 17 | Validation des formulaires | ✅ | Testé : bouton bloqué sans consentement ; envoi vide → 5 erreurs ; e-mail invalide refusé. **À noter :** la case « J'ai lu et accepté la politique de confidentialité » n'a pas de lien vers la politique |
| 18 | Protection anti-spam | 🔧 | Aucune avant. **WP Armour installé** (champs pièges invisibles, sans clé ni captcha) ; formulaire retesté, toujours fonctionnel |
| 19 | Statistiques | 🔧⚠️ | GTM `GTM-54GQG99` en place. **Suivi des envois du formulaire activé** dans GTM4WP (événements `gtm4wp.contactForm7Submitted` + événement GA4 recommandé). **À faire par vous :** créer la balise GA4 dans le conteneur GTM (puis installer la bannière cookies, point 4) |

## Ce qui a été modifié sur le site aujourd'hui (voir `seo/log.md`)
WP Armour installé · nom et slug publics de l'admin · Yoast : catégories en `noindex`, image de partage par défaut · GTM4WP : suivi Contact Form 7.

## Ce qui attend votre décision
1. Valider et compléter les brouillons juridiques (raison sociale, RC, ICE, CNDP, adresse, durée de conservation). Je les publie ensuite et j'ajoute le lien dans la case du formulaire.
2. Le jour où GA4 est prêt dans GTM : feu vert pour installer la bannière cookies.
3. Activer l'affichage WebP dans Imagify (je peux le faire et contrôler le rendu).
4. Sécurité : mot de passe, `readme.html` et `license.txt`, limitation des tentatives de connexion.
