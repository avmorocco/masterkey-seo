# Corrections de l'audit : 22/12/2026

Accord écrit du propriétaire, 22/12/2026 : « Oui corrige tout sur le site », en réponse à la question posée à la fin de l'[audit complet](../2026-12-22-audit-complet/index.md).

- Statut : **en ligne et vérifié**.
- [Contrôle des textes](content-review.md) : faits vérifiés, avant et après.
- [Différences du thème](theme.diff) : 6 fichiers modifiés.
- [Descriptions des photos](photos-descriptions.tsv) : 245 photos, anglais et français.
- [Vérification complète après corrections](verif-apres.md) : 0 échec, contrôle des liens vides compris.

## Ce qui a été corrigé
| # audit | Correction | Où | Preuve en ligne |
|---|---|---|---|
| 1 | Bouton « Contactez-nous » → /fr/contact/ ; « Politique de confidentialité » et « Mentions légales » en bas de page | Site Options : `contact_url_fr` = 1045, `pages_footer_fr` = 3 et 1036 | 0 lien vide sur 66 pages ; 3 clics réels testés |
| 1 | La panne ne peut plus revenir de la même façon | `functions.php`, filtre `acf/acf_get_posts/args` | La page Site Options affiche les 4 pages FR qu'elle montrait vides |
| 3 | Identifiant stable du bloc « espace » | `template-parts/blocks/bloc_espace.php` | Même nom de fichier CSS sur 3 vues de /fr/location-de-scene/ et 2 vues de /wedding/ |
| 4 | Bandeau cookies en anglais sur les pages anglaises ; lien vers la bonne politique dans chaque langue | Langues → Traductions (Polylang), groupes complianz | Capture EN ordinateur et mobile, FR ordinateur |
| 5 | Nom « Master Key Audiovisual » ; slogan EN « AV hire and event technical production in Marrakech », FR « Location de matériel audiovisuel et production technique à Marrakech » | Yoast → Réglages essentiels ; Réglages → Général ; Polylang | Données `WebSite` des 66 pages |
| 6, 9 | Textes de l'accueil, 4 guides, /av-hire/, /fr/location-av/ | voir [content-review.md](content-review.md) | 0 ancien texte sur 66 pages |
| 7 | `tel:+212661343689` | /contact-us/ (865), /fr/contact/ (1045) | HTML en ligne |
| 8 | Lien vers la politique de cookies dans la bonne langue | pages 1027, 1033, 3, 1036 | HTML en ligne |
| 10 | Première image chargée tout de suite | `single.php`, `bloc-realisations.php` | `loading="eager"`, `fetchpriority="high"` |
| 11 | 245 photos de /our-work/ : description anglaise ; la description française passe dans le champ « Texte alternatif (FR) » | Médiathèque | 0 description dans la mauvaise langue sur 66 pages |
| P3 | Fil d'Ariane « Accueil » ; « &rsquo; » supprimé (titres 1525 et 1374) ; pied de page « Entreprise », « Réseaux sociaux », nom « MASTER KEY AUDIOVISUAL » | Polylang, titres de page, `footer.php` | 66 pages |
| P3 | Catégorie « Non classé » → « Guides » (adresses inchangées) | catégories 1 et 11 | `articleSection` |
| P3 | Auteur des articles déclaré comme l'entreprise, pas comme une personne ; photo ajoutée à `LocalBusiness` | `functions.php`, `footer.php` | données structurées |
| P3 | Sauts de niveau de titres (accueil et contact, FR et EN) et H1 répété (3 pages) | pages 541, 923, 865, 1045, 1531, 1374, 1535 | 0 saut, 0 répétition |
| P3 | « 50 invités » retiré de /fr/mariages/ (fourchette confirmée : 100 à 10 000) | page 1535 | HTML en ligne |

En plus : légende de la photo principale envoyée à Google dans la langue de la page (`inc/image-alt.php`), et champ français des photos lisible par l'API (`meta._mk_alt_fr`).

## Vitesse avant et après
Lighthouse mobile, réseau simulé, une mesure par page.

| Page | Note avant | Note après | Affichage principal (LCP) avant | après |
|---|---|---|---|---|
| /fr/nos-realisations/ | 80 | **92** | 4,6 s | **2,4 s** |
| /fr/location-ecran-led-marrakech/ | 78 | **93** | 4,7 s | **2,7 s** |
| /fr/ | 92 | 95 | 2,2 s | 2,1 s |
| / | 92 | 91 | 2,2 s | 2,1 s |

Un écart de 1 à 3 points n'est pas significatif. La réponse du serveur reste lente (0,66 à 2,6 s) : c'est le cache LSCache, à activer par l'hébergeur.

## Cause des liens vides
La page « Site Options » ne montrait que les pages d'une langue (filtre de Polylang). **Chaque enregistrement de cette page effaçait donc les liens français**, sans message. Le bouton Contact était déjà vide avant le lancement. Les 2 liens légaux, remplis fin novembre, ont probablement été effacés ainsi par un enregistrement plus récent, peut-être fait par Claude en décembre. Le filtre ajouté, limité à cette page, corrige ce comportement ; `migration/verify_launch.py` cherche maintenant les liens vides à chaque contrôle.

## Pas corrigé, et pourquoi
| Point | Raison |
|---|---|
| Cache du serveur (LSCache) | À activer par l'hébergeur. L'administration affiche toujours « indisponible » le 22/12 après les corrections |
| Horaires et position GPS dans `LocalBusiness` | Le propriétaire doit confirmer les horaires et l'adresse (« Rue » ou « Avenue ») |
| Données `VideoObject` | Date de mise en ligne des vidéos inconnue ; ces vidéos ne sont pas le contenu principal de leur page |
| En-têtes de sécurité | Réglage de l'hébergeur, sans effet mesuré sur le référencement |
| Prestations de la MLA Convention | Rien à corriger : confirmées par le propriétaire le 24/12/2026 (mur LED, scène, pupitre, son, lumière) |

## Retour arrière
- Thème : appliquer [theme.diff](theme.diff) à l'envers (Apparence → Éditeur de thème, ou FTP).
- Photos : remettre la colonne `description_fr` dans le texte alternatif standard.
- Pages et articles : révisions WordPress du 22/12/2026, ou la colonne « Avant » de [content-review.md](content-review.md).
- Catégories : renommer 1 et 11 en « Non classé ». Slogan et nom : anciennes valeurs dans content-review.md.
