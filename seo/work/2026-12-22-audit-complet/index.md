# Audit complet de www.masterkey.ma : 22/12/2026 (lecture seule)

Demande du propriétaire : « Run god mode seo et analyse et fit moi si tout est ok ». Aucune modification du site ni de Search Console. Le propriétaire doit valider par écrit avant toute correction.

## Verdict
**Non, tout n'est pas ok.** La base technique est saine, mais deux pannes sont à réparer en premier :
1. le bouton « Contactez-nous » des 33 pages françaises ne mène nulle part ;
2. le cache du serveur ne fonctionne pas (module LSCache non activé chez l'hébergeur).

## Ce qui va
| Contrôle | Résultat |
|---|---|
| Vérification complète ([verif-2026-12-22](../../reports/verif-2026-12-22.md)) | 123 contrôles, 0 échec |
| 66 pages du sitemap | 200, index, canonical vers soi, hreflang FR/EN réciproque, GTM, Complianz, WhatsApp, téléphone |
| Titres, métas, H1 | 39-60 et 121-160 caractères, un seul H1 par page, aucun doublon |
| Images | 336 fichiers, tous avec texte alternatif et dimensions |
| Indexation Google | 64 pages sur 66 indexées. Les 2 autres (conditions d'utilisation FR/EN) ont été lues fin novembre, quand elles étaient encore en noindex |
| Devis en étapes | 6 étapes parcourues (EN ordinateur, FR mobile), rien envoyé |
| Galerie MLA | s'ouvre, flèches et fermeture OK (vidéo YouTube non testable ici) |
| Faits | aucune mention de Meet Morocco, pas de DMC, pas de mobilier promis, pas de prix ni d'avis inventés |

Lighthouse mobile, une mesure par page, réseau simulé :

| Page | Vitesse | Accessibilité | Bonnes pratiques | SEO | Affichage principal (LCP) | Réponse serveur |
|---|---|---|---|---|---|---|
| /fr/ | 92 | 99 | 100 | 100 | 2,2 s | 1,33 s |
| / | 92 | 99 | 100 | 100 | 2,2 s | 1,64 s |
| /fr/location-av/ | 92 | 100 | 100 | 100 | 2,7 s | 0,74 s |
| /fr/contact/ | 94 | 100 | 100 | 100 | 2,2 s | 0,62 s |
| /fr/nos-realisations/ | 80 | 100 | 100 | 100 | 4,6 s | 0,90 s |
| /fr/location-ecran-led-marrakech/ | 78 | 100 | 100 | 100 | 4,7 s | 0,50 s |

## À corriger
### Priorité 1
| # | Constat | Preuve | Correction proposée | Qui |
|---|---|---|---|---|
| 1 | Bouton « Contactez-nous » de l'en-tête FR sans lien ; pareil pour « Politique de confidentialité » et « Mentions légales » en bas de page | `href=""` sur les 33 pages FR ; clic testé, la page ne change pas. `header.php` lit le champ `contact_url_fr`, vide ; `footer.php` lit `pages_footer_fr`. Sur mobile, le menu a un lien « Contact » qui marche. Présent depuis avant le lancement | Remplir les 3 champs dans les options du thème : /fr/contact/, /fr/politique-de-confidentialite/, /fr/conditions-dutilisation/ | Claude, après accord |
| 2 | Aucun cache de page | 7 requêtes répétées sur 2 pages : 0,71 à 1,01 s, aucun en-tête de cache. L'administration affiche : « Les fonctions de mise en cache de LSCache sur cette page sont actuellement indisponibles ! Veuillez activer le module LSCache au niveau du serveur ou demandez à votre hébergeur » | Demander à l'hébergeur d'activer le module LSCache | Propriétaire |
| 3 | Un nouveau fichier CSS de 580 Ko est écrit sur le serveur à chaque visite d'une page qui contient le bloc « espace » (40 pages sur 66) | 3 vues de /fr/location-de-scene/ : 3 noms de fichier différents, contenu identique sauf l'identifiant `bloc-espace-…`. Cause : `uniqid()` dans `template-parts/blocks/bloc_espace.php`. Les fichiers s'accumulent entre deux purges du cache et le navigateur retélécharge 83 Ko à chaque page | Remplacer `uniqid()` par un identifiant stable, purger, contrôler l'affichage | Claude, après accord |
| 4 | Bandeau cookies entièrement en français sur les pages anglaises | capture d'écran ; sur mobile il couvre environ 60 % de l'écran | Traduire les textes du bandeau (Complianz / Polylang) | Claude, après accord |

### Priorité 2
| # | Constat | Correction proposée |
|---|---|---|
| 5 | Données envoyées à Google sur toutes les pages : nom « MasterKey », description « Event Agency Marrakech Morocco, AV & PA Hire Equipment : Master Key ». Contraire à « prestataire technique, pas une agence » | Nom « Master Key Audiovisual » (Yoast) et slogan WordPress « AV hire and event technical production in Marrakech » |
| 6 | Lien « Contactez MasterKey » des 4 guides de novembre : il mène à l'accueil, pas au contact | Vers /fr/contact/ et /contact-us/ |
| 7 | `tel:0661343689` sur /contact-us/ et /fr/contact/ : ne marche pas depuis l'étranger | `tel:+212661343689` |
| 8 | Lien vers la politique de cookies sur 4 pages légales : passe par une redirection et finit toujours sur la page française | /cookie-policy-eu/ (EN) et /fr/politique-de-cookies-ue/ (FR) |
| 9 | Textes de l'accueil et des guides | voir « Textes avant / après » |
| 10 | Première image chargée en retard sur /fr/nos-realisations/ et le guide LED (LCP 4,6-4,7 s) | Exclure la première image du chargement différé |
| 11 | Descriptions de photos en français sur la page anglaise /our-work/ (488 balises sur 535) | Traduire par lots |

### Priorité 3
Fil d'Ariane FR « Home » ; « &rsquo; » visible dans 2 fils d'Ariane FR ; titres « Company » et « Social » dans le pied de page FR ; articles EN classés « Non classé » ; auteur des articles déclaré comme une personne ; pas d'horaires, d'image ni de coordonnées GPS dans LocalBusiness ; pas de VideoObject pour les 2 vidéos ; sauts de niveau de titres sur 4 pages ; H1 répété en H2 sur 3 pages ; en-têtes de sécurité absents (hébergeur) ; « 50 invités » sur /fr/mariages/ contre « 100 à 10 000 » ailleurs.

## Textes avant / après (à valider)
| Page | Avant | Après |
|---|---|---|
| /fr/ | « ’éclairage transforme l’atmosphère » | « L’éclairage transforme l’atmosphère » |
| /fr/ | « Location Projécteur Vidéo » | « Location Projecteur Vidéo » |
| /fr/ | « Sonorisation /Sons Muraux / Technique / Grands Écrans LED » | « Sonorisation / Technique / Grands Écrans LED » |
| /fr/ | « nous sommes une référence en production technique événementielle, spécialisés dans… » | « nous assurons la production technique d’événements et sommes spécialisés dans… » |
| /fr/ | « une équipe d’experts composée des meilleurs ingénieurs du son, designers audio, mixeurs et techniciens de l’industrie » | « une équipe d’ingénieurs du son, de mixeurs et de techniciens » |
| / | « Wall Sounds / Technical / Big LED Screens » | « Sound / Technical / Big LED Screens » |
| / | « we are a leading event production company, specializing in » | « we are a technical event supplier, specializing in » |
| / | « powered by industry-leading audiovisual expertise » | « with technicians on site » |
| / | « a team of industry-leading audio designers, engineers, mixers, and technicians » | « a team of audio engineers, mixers and technicians » |
| 4 guides | « MasterKey » | « Master Key » |
| /av-hire/ | « 30 to 40 events a year since 2016 » | « 30 to 40 events a year · In Marrakech since 2016 » |
| /fr/location-av/ | « 30 à 40 événements par an depuis 2016 » | « 30 à 40 événements par an · À Marrakech depuis 2016 » |

## Où en est le site dans Google
Détail : [search-console-2026-12-22](../../search-console-2026-12-22.md).
- **28 jours (23/11-20/12) : 41 clics, 1 495 affichages**, contre 17 et 371 avant. La hausse est réelle, mais sur les recherches commerciales le site reste loin : position moyenne 57,5 sur les requêtes visibles contenant Marrakech, Maroc, Casablanca ou Agadir.
- **Relevé du 22/12** (Google Maroc en français, sauf « av hire » : Royaume-Uni en anglais ; un seul relevé, 10 premiers résultats) :

| Recherche | Master Key | AV Connect (même propriétaire) |
|---|---|---|
| prestataire audiovisuel marrakech | **6e** (/fr/), Instagram 4e | absent |
| av hire marrakech | **8e** (/av-hire/) | 5e |
| location matériel audiovisuel marrakech | absent | 3e |
| location sonorisation marrakech | absent | 2e |
| location écran led marrakech | absent (requête laissée à AV Connect le 21/12) | 7e |
| dj mariage marrakech | absent (section en ligne depuis le 22/12) | absent |

- **Autorité (Ahrefs, sur 100)** : masterkey.ma 0,6 ; masterkeyevent.com 9 ; avconnect.ma, prodisplay.ma, marrakechaudiovisual.com 7. Mais des sites à 0 sont dans les 5 premiers (eventscollection.ma, ecrangeant.ma, pixlab.ma, avhiremarrakech.com) : ces places sont accessibles avec de bonnes pages et quelques liens.
- **Fiche Google** (un relevé par l'API Google Maps) : 5,0/5 avec **29 avis**. Asimetrica en a 46, Starprod 40, High Tech Events 25. Horaires affichés : lundi-vendredi 9 h-17 h, samedi 9 h-12 h.
  - Le nom de la fiche contient des mots-clés (« Sound Light & LED Screen Hire and Services »). Les règles de Google demandent le nom réel de l'entreprise : à arbitrer par le propriétaire.
  - Adresse affichée « 35 Rue Moulay Abdellah », contre « 35, Avenue Mly Abdellah » sur le site : à harmoniser.

## Pages à faire relire par Google (propriétaire, Search Console → Inspecter l'URL → Demander une indexation)
À faire après la correction du bouton Contact. Pages modifiées depuis la dernière visite de Google :

| Ordre | Page | Dernière visite de Google |
|---|---|---|
| 1 | /av-hire/ | 26/11 |
| 2 | /fr/location-av/ | 10/12 |
| 3 | /fr/mariages/ | 28/11 |
| 4 | /wedding/ | 30/11 |
| 5 | /fr/corporate/ | 29/11 |
| 6 | /corporate-event/ | 19/12 |
| 7 | /fr/location-materiel-audiovisuel-casablanca/ | 03/12 |
| 8 | /av-hire-casablanca/ | 18/12 |
| 9 | /fr/location-decrans-led-muraux/ | 18/12 |
| 10 | /wall-led-screens-rental/ | 19/12 |

Ensuite : /fr/location-ecran-led-marrakech/ (27/11), /led-screen-rental-marrakech/ (02/12). Anciennes adresses redirigées, encore dans l'index : /fr/services-evenementiels/ (22/10), /fr/dmc-marrakech-maroc/, /incentive-programs-in-marrakech/, /contact/, /fr/contactez-nous/ (17/10), /gala-dinner-venue-marrakech/ (18/10), /dmc-marrakech/ (26/11).

## Message pour l'hébergeur
> Bonjour, sur l'hébergement de www.masterkey.ma, l'extension LiteSpeed Cache de WordPress affiche : « Les fonctions de mise en cache de LSCache sont actuellement indisponibles. Veuillez activer le module LSCache au niveau du serveur. » Pouvez-vous activer le module LSCache pour ce compte et me confirmer ? Merci.

## Erreurs de Claude corrigées dans ce dépôt
1. **Liens vides FR** : absents de mes contrôles du lundi. `migration/verify_launch.py` les cherche maintenant sur toutes les pages.
2. **« Location sonorisation marrakech en position 1 »** (rapport du 21/12) : faux signal. C'était 1 affichage, et sur la page d'accueil, pas sur la page Sonorisation. Le relevé du 22/12 ne montre pas le site dans les 10 premiers.
3. **« Réponse sous un jour »** : annoncé « non confirmé » le 22/12, alors que le propriétaire l'avait confirmé le 26/11.
4. **MLA Convention 2026** : mur LED incurvé, scène, pupitre, sonorisation et éclairage ont été déduits des photos, puis notés « confirmés ». À confirmer par le propriétaire. **Confirmé le 24/12/2026.**
5. **« 30 à 40 événements par an depuis 2016 »** : le propriétaire a confirmé 30 à 40 par an, et 2016 comme début, pas les deux ensemble.

## Questions au propriétaire
1. MLA Convention : Master Key a-t-il bien fourni le mur LED incurvé, la scène, le pupitre, le son et l'éclairage ? **Oui (24/12/2026).**
2. Les horaires de la fiche Google sont-ils exacts ? Si oui, ils peuvent être ajoutés aux données du site.

## Non mesuré
- Vitesse réelle des visiteurs (trafic trop faible pour les données Chrome) : les scores ci-dessus sont des tests en laboratoire.
- Liste des sites qui font un lien vers masterkey.ma (compte Ahrefs payant).
- Présence dans les réponses de ChatGPT, Perplexity ou des résumés IA de Google.
- Lecture de la vidéo YouTube, bloquée par le réseau de cette session.
- Rapport « Pages » complet de Search Console, absent de l'API.
- Réception d'une vraie demande de devis : aucun envoi pendant l'audit.

## Couverture
27 volets passés en revue ([orchestration-ledger.json](orchestration-ledger.json)) : 18 contrôlés, 9 sans objet pour cette demande. Coût des relevés Google : environ 0,04 $ (compte Composio).
