# Priorités Search Console (demande A), 22/12/2026

Source unique : Search Console, propriété `https://www.masterkey.ma/`, lue en lecture seule via l'API, du 20/12/2025 au 19/12/2026. Contrôle complémentaire sur les 90 derniers jours (20/09 au 19/12/2026) et statut HTTP des anciennes URL.

## 0. Contrôle des totaux
- Total propriété sur 12 mois : **301 clics, 13 394 impressions**, position moyenne 26,8.
- Requêtes visibles : **42 clics, 6 707 impressions**. Le reste (259 clics, environ 86 %) est anonymisé par Google. Les conclusions par requête reposent donc sur une petite part des clics : elles restent des indications.
- Tendance mensuelle (clics/impressions) : déc. 11/365 · janv. 27/1 872 · févr. 44/2 630 · mars 58/2 238 · avr. 53/1 385 · mai 18/676 · juin 6/533 · juil. 5/621 · août 9/751 · sept. 11/394 · oct. 12/377 · nov. 27/698 · déc. (au 19) 28/1 065. Creux de mai à octobre, reprise depuis novembre.

## 1. Marque contre hors marque (requêtes visibles, 12 mois)
| | Requêtes | Clics | Impressions |
|---|---|---|---|
| Marque (master key, masterkey, fautes) | 32 | 25 | 491 |
| Hors marque | 371 | 17 | 6 216 |

Sur 90 jours : hors marque 2 clics pour 1 050 impressions ; marque 5 clics. Le trafic hors marque reste presque nul.

## 2. Hors marque en position 4 à 20
Seuil choisi : **10 impressions ou plus sur 12 mois** pour un couple requête et page (le site fait environ 13 000 impressions par an ; un seuil de 50 ou 100 ne laisserait presque rien).

| Requête | Page | Clics/Impr. | Position |
|---|---|---|---|
| location matériel événementiel marrakech | /fr/services-evenementiels/ (301 → /fr/production-technique/) | 4/128 | 12,1 |
| dmc marrakech | /dmc-marrakech/ (301) | 0/92 | 17,0 |
| brand event planner marrakech | /event-production/ (301) | 0/80 | 15,6 |
| dj hire marrakech | / | 1/79 | 9,3 |
| dmc production in marrakech | /fr/dmc-marrakech-maroc/ (301) | 0/75 | 11,3 |
| av equipment hire marrakech | /av-hire/ | 0/69 | 5,3 |
| best av rental company marrakech | /av-hire/ | 0/58 | 4,3 |
| destination management company in marrakech | /dmc-marrakech/ (301) | 0/28 | 16,8 |
| morocco av | / | 1/26 | 4,7 |
| av marrakech | / | 0/24 | 7,2 |
| av hire marrakech | /fr/location-av/ | 0/16 | 4,7 |
| location materiel evenementiel | /fr/services-evenementiels/ (301) | 0/14 | 7,6 |
| best av rental company marrakech | / | 0/11 | 14,5 |
| event management marrakech | / | 0/11 | 11,4 |
| gala dinner | /gala-dinner-venue-marrakech/ (301 → /corporate-event/) | 0/11 | 6,8 |
Hors tableau, faible volume : « av equipment rental morocco » (0/57, position 5,6).

Les requêtes DMC et incentive ne sont pas à travailler : Master Key n'est pas une DMC (décision du 26/11). Ces pages sont déjà redirigées.

## 3. CTR faible pour la position
- **/av-hire/** : CTR 2,2 % en position 9,8 sur 12 mois. Sur 90 jours, la position moyenne descend à 24,2 (4 clics pour 100 impressions). Plusieurs requêtes en position 4 à 6 n'apportent aucun clic.
- **/fr/services-evenementiels/** (désormais redirigée) : 0,5 % pour 2 433 impressions, en position 42,6. Faible, mais la position explique ce CTR.
- Accueil EN : 3,9 % en position 9,6. Accueil FR : 4,0 % en position 15,2. Rien d'anormal.

## 4. Sujets sans page adaptée (par intention)
| Intention | Impressions 12 mois | Décision |
|---|---|---|
| Mobilier événementiel (location mobilier, chaises, décoration) | environ 1 200 | **Hors offre** (pas de mobilier, 27/11) : ne pas créer de page |
| DMC, incentive, agence réceptive | environ 1 400 | **Hors offre** : déjà renvoyé vers Taskala et Attendance (22/12) |
| Wedding planner | environ 300 | Hors offre (Master Key n'organise pas le mariage) : la page /wedding/ vise la technique de mariage |
| DJ (dj hire, dj mariage, wedding dj) | environ 280 | **À clarifier** : fournissez-vous des DJ, ou seulement la cabine et le son ? |
| Location matériel événementiel / audiovisuel en français | environ 1 500 | Page existante faible (voir action 3) |
| Location écran / écran LED Marrakech | environ 290 | Pages existantes, positions 50 à 75 (voir action 5) |
| Casablanca (location événementiel, matériel) | environ 80 | Page existante, position 51 |

## 5. Cannibalisations possibles (à vérifier dans la Search Console, onglet Pages par requête)
1. **Accueil EN et /av-hire/** : « best av rental company marrakech » est classée en 4,3 sur /av-hire/ et en 14,5 sur l'accueil. L'accueil capte aussi « av marrakech », « morocco av » et « dj hire marrakech ».
2. **/fr/production-technique/ et /fr/location-av/** : la meilleure requête française hors marque (« location matériel événementiel marrakech », 4 clics, position 12) passait par /fr/services-evenementiels/, redirigée vers la production technique. Or l'intention est la location, c'est-à-dire /fr/location-av/.
3. **Écrans LED** : deux pages par langue sont en ligne (EN /wall-led-screens-rental/ et /led-screen-rental-marrakech/ ; FR /fr/location-decrans-led-muraux/ et /fr/location-ecran-led-marrakech/). Les requêtes « écran » se répartissent entre /fr/location-av/ (181 impressions, position 75) et les deux pages FR LED.

## 6. Actions (10 au maximum, l'existant d'abord)
| # | Page | Action | Preuve chiffrée | Effort | Impact |
|---|---|---|---|---|---|
| 1 | /av-hire/ | Rafraîchir (modèle D) : réponse d'ouverture sur « AV equipment hire in Marrakech and across Morocco », section « Why clients choose us » avec faits vérifiables (30 à 40 événements par an, lieux cités dans les réalisations) | 3 requêtes en position 4 à 6 (184 impr.), 0 clic ; position 90 j : 24,2 | Faible | Fort |
| 2 | Accueil EN | Lien de l'accueil vers /av-hire/ avec l'ancre « AV equipment hire in Marrakech », pour que l'accueil ne concurrence plus la page service | Cannibalisation n° 1 | Faible | Moyen |
| 3 | /fr/location-av/ | Refonte FR (modèle D) sur « location matériel audiovisuel et événementiel à Marrakech » (title, H1, ouverture, FAQ). Pas de mobilier | « location matériel audiovisuel » 407 impr. pos. 45 ; page 455 impr. AV pos. 59 ; 90 j pos. 66 | Moyen | Fort |
| 4 | Redirection /fr/services-evenementiels/ | Faire pointer la 301 vers /fr/location-av/ plutôt que vers /fr/production-technique/ (à valider) | 4 des 17 clics hors marque de l'année ; intention location | Faible | Moyen |
| 5 | Pages LED FR et EN | Définir une page par intention (location de mur LED d'un côté, guide de l'autre), avec un lien croisé. Mesurer en février (modifs du 21/12) | « location écran marrakech » 206 impr. pos. 63 ; « location écran led marrakech » 82 impr. pos. 70 | Faible | Moyen |
| 6 | /wedding/ (ou rien) | Selon votre réponse sur les DJ : section « DJ et sonorisation de mariage » sur /wedding/, pas de nouvelle page | DJ environ 280 impr. ; « dj hire marrakech » pos. 9,3 sur l'accueil | Faible | Moyen |
| 7 | /fr/location-materiel-audiovisuel-casablanca/ | Ajouter les faits confirmés : Dell au Hyatt Regency, YouTube Arabia au Barceló, installation en 24 h | Requêtes Casablanca environ 80 impr., page pos. 51 | Moyen | Faible à moyen |
| 8 | /corporate-event/ | Ajouter un H2 « Gala dinners in Marrakech » avec réponse directe (la page reçoit l'ancienne URL gala) | « gala dinner » pos. 6,8 ; « gala event marrakech » pos. 7,4 | Faible | Faible |
| 9 | Fiche Google et avis | Collecter des avis réels (preuve absente du site) ; c'est la première faiblesse relevée | Aucun avis affiché ; CTR hors marque quasi nul | Moyen (propriétaire) | Moyen |
| 10 | Mesure | Noter la date de chaque changement et comparer 4 à 8 semaines plus tard (positions, clics, CTR) | Base de ce rapport | Faible | — |

## 7. Limites
- 86 % des clics sont sur des requêtes anonymisées.
- Les volumes de recherche ne sont pas connus : seules les impressions Search Console sont utilisées.
- Une partie des impressions sur 12 mois concerne d'anciennes URL aujourd'hui redirigées. Les positions des pages de destination se lisent sur les 90 derniers jours.
