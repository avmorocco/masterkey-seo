# seo/backlog.md : Master Key (masterkey.ma)

**Mis à jour :** 07/12/2026. **Classement :** demandes de devis attendues par heure de travail. Sans Search Console ni volumes de recherche, le « potentiel » est estimé sur l'**intention commerciale** de la requête, la **couverture des concurrents** et la **position de la page dans le parcours** (proche du devis ou non). Ce n'est pas une mesure. À recalibrer dès réception des exports Search Console.

## Les 3 premières

> **État au 27/11/2026 (passage autopilot, lecture seule) :** faits : n° 0 (téléphone), n° 1 (conflit /fr/ ↔ /fr/location-av/), n° 3 (adresse unique ; LocalBusiness reste à faire), n° 4 (articles de 2020), n° 5 (Traduction simultanée), n° 13 (pages légales, image de partage ; `x-default` à vérifier), n° 14 (archives « Non classé »).
> ✅ **Fait le 27/11 (accord du propriétaire) :** option « DMC » des formulaires 876/1044 remplacée par « Simultaneous Translation » / « Traduction simultanée ».
> ✅ **Constaté le 30/11 (passage autopilot) :** n° 2 (articles LED retitrés en informationnel), n° 7 (articles « production technique » redirigés vers les articles services événementiels), LocalBusiness en place (horaires manquants). **Prochaines :** n° 10 Captation et streaming, n° 11 Agadir, horaires LocalBusiness. Voir `seo/reports/2026-11-30.md`.
> ✅ **Fait le 27/11 :** « mobilier technique » → « pupitres, podiums et fauteuils de conférence » sur /conference-production/ et /fr/conferences/ (confirmé par le propriétaire).


> **Ajout du 26/11, 21 h 30 (audit technique P1) : priorité absolue, avant les trois actions ci-dessous.**
> **0. Réparer le lien téléphone du pied de page (58 pages).** Requête : toutes (canal d'appel direct). Page : pied de page de tout le site. Modification : Site Options → « Phone1 Footer Url » = `tel:+212661343689` (au lieu de `+212661343689`, qui mène à une 404). Pourquoi : chaque appel manqué depuis un mobile est une demande de devis perdue ; 2 minutes ; aucun risque.

### 1. Supprimer la concurrence entre l'accueil et la page « Location AV » (FR et EN)
- **Requêtes visées :** « location matériel audiovisuel Marrakech » (→ `/fr/location-av/`) et « AV hire Marrakech » (→ `/av-hire/`). L'accueil prend « prestataire audiovisuel Marrakech » / « audiovisual company Marrakech ».
- **Pages :** `/fr/` (titre SEO actuel « Location Matériel Audiovisuel à Marrakech | Master Key », **le même que la nouvelle page Location AV**) et `/` (« AV Hire & Event Production in Marrakech | Master Key »).
- **Modification précise :**
  - `/fr/` → titre SEO « **Prestataire audiovisuel à Marrakech | Master Key** » (48 car.). Description : « Prestataire audiovisuel à Marrakech pour agences, DMC, hôtels et wedding planners : son, écrans LED, lumière, scène et production technique, partout au Maroc. »
  - `/` → titre SEO « **Audiovisual Company in Marrakech | Master Key** » (45 car.).
  - Ajouter sur l'accueil (FR/EN) un lien visible vers `/fr/location-av/` et `/av-hire/` (« location de matériel AV »).
- **Pourquoi en premier :** c'est la requête la plus commerciale du métier. Deux pages qui la visent se partagent les signaux, et Google peut choisir la mauvaise. Le correctif ne prend que 15 minutes dans Yoast et ne change aucune URL. Le conflit vient de la création de la page Location AV le 26/11.

### 2. Rendre la page « Location écran LED » imbattable et lui laisser la requête
- **Requête visée :** « location écran LED Marrakech » (requête du guide). Deux concurrents ont une page dédiée : Intégral Solution, Écrans LED Maroc.
- **Pages :** `/fr/location-decrans-led-muraux/` (service), en concurrence avec l'article `/fr/location-ecran-led-marrakech/`. Même chose en EN : `/wall-led-screens-rental/` contre `/led-screen-rental-marrakech/`.
- **Modification précise :**
  - Articles retitrés en informationnel : « **Quel écran LED choisir pour une conférence à Marrakech ?** » (FR) / « **How to Choose an LED Screen for an Event in Marrakech** » (EN), avec un lien vers la page de service en tête d'article.
  - Page de service : ajouter un bloc « **Ce que nous louons** » avec des **faits confirmés** (pas des panneaux, taille maximale du mur, intérieur et extérieur, régie et technicien inclus, délai de montage) et un exemple réel (lieu et taille). Les données sont à fournir (context §8 Q6).
- **Pourquoi :** c'est la requête la plus transactionnelle, et la concurrence a des pages dédiées. Le retitrage seul prend environ 20 minutes. Le bloc de faits demande vos données, et c'est lui qui distinguera la page.

### 3. Cohérence de l'adresse (NAP) et données LocalBusiness
- **Requête visée :** « prestataire audiovisuel Marrakech » et les recherches locales (carte Google, annuaires).
- **Pages :** `/contact-us/`, `/fr/contact/` (« 2 arset bata, imm kerni ») contre le pied de page de toutes les pages (« 35, Avenue Mly Abdellah »).
- **Modification précise :** une seule adresse partout (site, Google Business Profile, annuaires de l'étape 20), puis un schéma `LocalBusiness` (adresse, téléphone, horaires, zone desservie) ajouté au graphe Yoast.
- **Pourquoi :** les résultats sur ces requêtes sont dominés par des annuaires et des fiches locales. Une adresse contradictoire affaiblit la fiche locale. **Bloqué** tant que vous n'avez pas confirmé l'adresse (context §8 Q1).

## Suite du backlog (ordre proposé)

| # | Action | Requête / page | Effort | Dépend de |
|---|---|---|---|---|
| 4 | ✅ FAIT 27/11 : Retirer et rediriger les 6 articles de 2020 repris de tiers (C1) | DMC / incentives | 20 min | Votre accord + coup d'œil à Search Console |
| 5 | Page **Traduction simultanée** (EN/FR) | « traduction simultanée Marrakech » (gap) | 1 h | Confirmation de la prestation (§8 Q3) |
| 6 | « Our Work » : grille et 23 fiches projet FR/EN, **en ligne depuis le 26/12** (seo/work/2026-12-26-our-work/index.md) | Toutes (preuve avant devis) | Fait | Relecture des textes par le propriétaire pour ouvrir les fiches à Google |
| 7 | Retitrer les articles « production technique » pour lever le conflit avec `/technical-event-production/` et `/fr/production-technique/` | « technical event production Morocco » | 15 min | — |
| 8 | Page comparative « Écran LED ou vidéoprojecteur ? » (étape 18) | « écran LED ou vidéoprojecteur conférence » | 1 h | Caractéristiques confirmées |
| 9 | Générateur de brief AV (étape 19) | Outil, aimant à devis | 2–3 h | Votre validation |
| 10 | Page Captation et streaming | « live streaming event Marrakech » (gap) | 1 h | §8 Q9 |
| 11 | Pages par ville (Agadir d'abord) | « location écran LED Agadir », « sonorisation Agadir » | 1 h / ville | Zones confirmées (§8 Q2) |
| 12 | Annuaires (étape 20) + fiche GigHeaven à corriger | Local / liens | 1 h (vous soumettez) | Adresse confirmée |
| 13 | `x-default` hreflang, image de partage par défaut, pages légales | Technique | 30 min | — |
| 14 | Archives « Non classé » en `noindex`, hors sitemap (audit P2) | Technique | 5 min | — |
| 15 | Zones et capacité alignées sur vos réponses (fact-check) | 9 à 16 pages | 30 min | Context §8 Q2, Q4 |

## Données qui feraient bouger ce classement
Exports Search Console (Performances → Requêtes et Pages, 3 et 12 mois) ; nombre de demandes de devis par page, si le formulaire envoie un événement GA4 via GTM.


## Mise à jour du 30/11/2026
- Captation et streaming : les pages existent depuis le 27/11 (`/fr/captation-video-streaming/`, `/video-capture-live-streaming/`) et sont **au menu depuis le 30/11**. L'action n° 10 « page dédiée à créer » est close.
- Page principale Location AV renforcée le 30/11 (piste leadership « location matériel audiovisuel / événementiel Marrakech »). Suite : liste réelle du matériel (propriétaire), avis Google, annuaires.
- En attente du propriétaire : horaires ✅ (24/12), interventions à Agadir ou Taghazout (page ville), droits des photos de la traduction simultanée.

## Mise à jour du 03/12/2026 (passage manuel)
- Fait : traduction simultanée avec réalisation réelle (Oil & Gas Summit), marques du parc, page Casablanca, menu Zones, 3 réalisations ajoutées (M&I, R & H, Oil & Gas).
- Priorité suivante : enrichir À propos et Contact (pages < 230 mots) ; avis Google ; filigrane centré sur les anciennes photos ; page Agadir (fait local requis) ; politique cookies FR.

## Décision du 03/12/2026 : masterkeyevent.com = concurrent (pas de fusion)
Objectif : dépasser masterkeyevent.com sur les recherches communes.
1. « location sono / sonorisation marrakech » → /fr/location-de-systemes-sonores-et-de-micros/ : titre, H1 et texte avec ces formulations, FAQ, liens internes.
2. « matériel événementiel marrakech » → /fr/location-av/ (déjà renforcée le 30/11 et le 03/12) : suivre dans GSC.
3. « événementiel marrakech » → accueil FR : vérifier que la formulation est présente.
4. Suivi hebdomadaire du sitemap de masterkeyevent.com par l'autopilot.

## Mise à jour du 07/12/2026 (passage autopilot)
- Site sain (123/123), aucun problème retenu. masterkeyevent.com : premier relevé de sitemap (30 URL).
- Nouvelle piste contre masterkeyevent.com : page **« Régie technique / location de régie »** (FR/EN). Prestation confirmée le 27/11 ; le concurrent a « location-regie-marrakech » et « technical-show-control-marrakech ». À passer par seo-research et seo-content.
- Toujours en attente : avis Google, horaires ✅ (24/12), droits des photos de la traduction simultanée, export GSC du 10/12.

## Mise à jour du 14/12/2026 (passage autopilot)
- Site sain (123/123), aucun problème retenu ; aucune nouvelle page concurrente (masterkeyevent.com inchangé).
- Search Console lu directement par l'API depuis le 14/12 (voir seo/search-console-2026-12-14.md), plus d'export à demander. Nouvelle action : demander l'indexation (interface GSC) des pages Sonorisation et des cibles des redirections DMC et incentive.
- Propositions inchangées : avis Google, page Régie technique, « événementiel Marrakech » sur l'accueil FR.

### Propositions reçues le 20/12 (autre session, analyse Search Console du groupe 21/11-18/12)
> ✅ **Écran LED fait le 21/12** (méta des guides + page orientée production, voir log). À relire dans 4-6 semaines : positions « mur led conférence », « location écran led marrakech » par page.
- **Écran LED** : déjà fait le 30/11 → guide /fr/location-ecran-led-marrakech/ retitré « Quel écran LED choisir… » avec 3 liens vers /fr/location-decrans-led-muraux/. **Reste** : (a) sa méta description commence encore par « Location d'écran LED à Marrakech » → la recentrer sur le choix de l'écran (sans risque) ; (b) **décision du propriétaire** : donner à la page commerciale un angle production (mur LED pour conférences, galas, régie) et renvoyer la location seule vers la page écran LED d'avconnect.ma (Master Key laisserait la requête « location écran LED » à AV Connect).
- **DMC / incentive** : les anciennes URL /fr/dmc-marrakech-maroc/, /dmc-marrakech/, /incentive-programs-in-marrakech/ redirigent (301) vers production technique et corporate. Proposition : lien depuis /fr/production-technique/ et /technical-event-production/ vers Meet Morocco (meetmoroccodmc.com) pour l'organisation complète d'un séjour ou d'un incentive. Cohérent avec « Master Key n'est pas une DMC ». ❌ **Refusé par le propriétaire le 21/12** : « ne fait pas de lien entre Meet Morocco et Master Key ». Aucun lien ni mention de Meet Morocco sur masterkey.ma.

## Mise à jour du 21/12/2026 (passage autopilot)
- Site sain (122/123 ; le seul écart est une page anti-robot de l'hébergeur sur http://, pas le site). Devis en étapes présent sur 4 pages, 3 essais sur 3. Aucune nouvelle page concurrente.
- Search Console 13–19/12 : 8 clics, 348 impressions, position 24,2 (33,2 la semaine précédente). « location sono(risation) marrakech » en position 1 après la relecture de la page Sonorisation les 14-15/12. **[Correction du 22/12 : faux signal, 1 affichage par requête, sur la page d'accueil et non sur la page Sonorisation. Voir search-console-2026-12-22.md]**
- Actions proposées : demander l'indexation de /fr/location-av/, /av-hire/ et /fr/production-technique/ (propriétaire, interface GSC) ; méta description du guide LED (proposition du 20/12) ; avis Google.

## Décision du 22/12/2026 : DMC partenaires
- Guide LED : la méta description était **déjà faite le 21/12**, rien de plus à faire.
- Lien « organisation complète du séjour ou de l'incentive » depuis /fr/production-technique/ et /technical-event-production/ vers les **DMC partenaires Taskala Événement et Attendance MICE** → **décision finale : mention en texte seul, sans lien** (propriétaire, 22/12). Paragraphe FR/EN transmis le 22/12 à la session qui gère le site pour mise en ligne sur /fr/production-technique/ et /technical-event-production/.

- [ ] **Mesure /av-hire/** (modifiée le 22/12/2026) : comparer vers le 2-16/02/2027 les requêtes av equipment hire marrakech, best av rental company marrakech, av equipment rental morocco, av hire marrakech (clics, CTR, position) à la base du rapport seo/work/2026-12-22-priorites-search-console/.
- [ ] **Mesure /fr/location-av/ et 301 services-evenementiels** (22/12/2026) : vers le 2-16/02/2027, familles « matériel événementiel marrakech », « location matériel audiovisuel », « matériel événementiel maroc » (base : seo/work/2026-12-22-location-av-fr/keyword-research.md).
- [ ] **Mesure DJ** (section ajoutée le 22/12/2026 sur /wedding/ et /fr/mariages/) : vers le 2-16/02/2027, requêtes dj hire marrakech, dj mariage marrakech, wedding dj marrakech, dj mariage maroc.
- [ ] **Mesure pages Casablanca** (22/12/2026) : vers le 2-16/02/2027, requêtes location événementiel casablanca, location de matériel événementiel casablanca, av hire casablanca.

## Audit complet du 22/12/2026 (corrigé le 22/12, accord « Oui corrige tout sur le site », détail : seo/work/2026-12-22-corrections-audit/index.md)
- [x] **P1** Les 3 liens vides des pages FR, et la cause (Site Options n'affichait pas les pages FR).
- [ ] **P1 (propriétaire)** Demander à l'hébergeur d'activer le module LSCache. Juste après : vérifier que les lectures protégées de l'accès de Claude (`context=edit`) ne sont pas mises en cache.
- [x] **P1** Bloc « espace » : identifiant stable, le fichier CSS ne change plus à chaque visite.
- [x] **P1** Bandeau cookies en anglais sur les pages EN.
- [x] **P2** Nom et slogan envoyés à Google ; lien Contact des 4 guides ; `tel:` des pages contact ; liens vers la politique de cookies ; textes de l'accueil ; première image non différée ; 245 descriptions de photos EN de /our-work/.
- [x] **P3** Fil d'Ariane FR, pied de page FR, catégorie « Guides », auteur des articles, niveaux de titres, « 50 invités ».
- [x] **MLA Convention** : mur LED, scène, pupitre, son et lumière confirmés par le propriétaire le 24/12/2026. Texte en ligne exact, rien à changer.
- [x] **Horaires** confirmés par le propriétaire et mis en ligne le 24/12/2026 (pages contact et `LocalBusiness`, détail : seo/work/2026-12-24-horaires/index.md).
- [ ] **Propriétaire** : demander l'indexation des 10 pages listées dans l'audit (bouton Contact réparé).
- [ ] Après accord sur l'adresse (« Rue » ou « Avenue ») : ajouter la position GPS à `LocalBusiness`.
- [x] /fr/mariages/ : « les services… les plus complets », formule non prouvée, retirée le 25/12/2026 (accord « Corriger page mariages »).
- [x] **Délai de réponse** : « sous un jour » devient « sous un jour ouvré » le 26/12/2026 (« Pas le dimanche ») sur 46 pages, le formulaire de devis et 2 descriptions Google. Détail : seo/work/2026-12-26-jour-ouvre/index.md.

## Nouvelle page « Our Work » (en ligne depuis le 26/12/2026)
- [x] Mise en ligne de la grille et des 46 fiches (extension `masterkey-our-work` 1.1.0), contrôlées en ligne sans problème.
- [ ] **Propriétaire** : dire quelles fiches ouvrir à Google (case « Texte relu »).
- [x] Photos, textes, projets et présentation : le propriétaire garde la page comme elle est (« Garder comme ça », 29/12).
- [ ] **Propriétaire** : années et ville manquantes, prestations de Balderton (liste : seo/work/2026-12-26-our-work/content-review.md).
- [ ] **Mesure** : vers le 25/01-8/02/2027, impressions de /our-work/ et des fiches ouvertes, et position des pages de services (elles ne doivent pas baisser).
- [x] En-tête du site : de 1200 à 1249 px de large, le menu français passait sur le logo ; de 1250 à 1273 px, la page défilait de côté. Corrigé le 26/12 par l'extension 1.1.0.
- [x] Pages d'accueil : défilement de côté de 994 à 1200 px (carrousel d'articles). Corrigé le 26/12 dans le style du thème.
- [x] /corporate-event/ : article en double devant « The Golden Globe Awards ». Corrigé le 26/12.

## Mise à jour du 28/12/2026 (passage autopilot)
- Site sain (124/124), devis en étapes présent, aucun problème retenu. Pages Location AV relues par Google le 24/12 (demande d'indexation réussie).
- Concurrent : Asimetrica publie « av-rental-cost-marrakech » (24/12). Réponse : guide « ce qui fait le prix d'une location AV » **sans prix** (devis uniquement), vers le devis en étapes. Préparé le 29/12, voir ci-dessous.
- À demander à l'indexation : /our-work/, /fr/nos-realisations/, /fr/contact/.

## Guide « Prix d'une location audiovisuelle à Marrakech » (en ligne depuis le 29/12/2026)
- [x] Recherche, textes FR et EN, image à la une et aperçu privé (accord « Préparer le guide »). Détail : seo/work/2026-12-29-guide-prix/index.md.
- [x] Deux articles et 6 liens vers eux mis en ligne (pages Location, Contact et guides « Choisir son prestataire »).
- [x] « Depuis 2016, nous équipons 30 à 40 événements par an » corrigé sur /fr/location-av/ et /av-hire/.
- [ ] **Propriétaire** : demander à Google l'indexation de /fr/prix-location-audiovisuelle-marrakech/ et /av-hire-cost-marrakech/.
- [ ] **Propriétaire (facultatif)** : l'acompte qui bloque la date vaut-il pour tous les services ? Le déplacement hors de Marrakech est-il compté en plus ?
- [ ] Prochaine mise à jour de l'extension `masterkey-our-work` : ajouter `flex-wrap:nowrap` à la règle `mkow-entete` (menu français sous le logo pour une fenêtre de 1200 à 1203 px avec barre de défilement visible).
- [ ] **Mesure** : du 26/01 au 23/02/2027 (impressions, clics, requêtes prix / coût / devis, arrivées sur le formulaire).
- [x] Image de partage (WhatsApp, LinkedIn) de l'accueil, de Nos réalisations et d'Actualités, FR et EN : en ligne le 29/12/2026. À relancer après toute modification de ces six pages : seo/work/2026-12-29-video-9-points/partage.py
- [ ] **Accord du propriétaire** : mise à jour de `masterkey-our-work` (photo préchargée pour rien sur 66 pages, image de partage durable, `flex-wrap`). Détail : seo/work/2026-12-29-video-9-points/index.md
