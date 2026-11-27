# Search Console : analyse de l'export du 26/11/2026

**Source :** export Performances fourni par le propriétaire (Web, 3 derniers mois, **25/08 → 24/11/2026**), copié dans `raw/gsc-2026-11-26/`.
**Onglets reçus :** Graphique, Pages, Appareils, Apparence (vide), Filtres. **Onglets manquants :** Requêtes, Pays. Sans l'onglet Requêtes, impossible de choisir une requête (étapes 9 et 10).
**Limite importante :** les données s'arrêtent le 24/11, **avant le lancement du 26/11**. Elles décrivent uniquement l'ancien site. Aucun effet du lancement n'est encore mesurable.

## Chiffres globaux
- 40 clics, 1 352 impressions, CTR 2,96 %.
- Ordinateur : 24 clics, 1 051 impressions, position 50,2. Mobile : 16 clics, 288 impressions, position 18,5, CTR 5,6 %. Tablette : 0 clic, 13 impressions.
- Apparence : aucune ligne, donc aucun résultat enrichi.
- Tendance juste avant le lancement : du 18 au 24/11, 7 clics et 190 impressions, contre 5 clics et 75 impressions du 11 au 17/11. Les positions quotidiennes passent de 50-70 à 19-35. La hausse précède le lancement, elle ne lui est donc pas due.

## Pages (statut actuel vérifié le 26/11 par requête HTTP)
| Page (ancien site) | Clics | Impr. | Pos. | Aujourd'hui |
|---|---|---|---|---|
| / | 24 | 257 | 7,5 | 200 (même URL) |
| /fr/ | 10 | 162 | 5,9 | 200 |
| /av-hire/ | 2 | 85 | **14,1** | 200, recréée |
| /fr/services-evenementiels/ | 1 | 329 | 56,5 | 301 → /fr/production-technique/ |
| /fr/dmc-marrakech-maroc/ | 1 | 159 | 55,1 | 301 → /fr/production-technique/ |
| /incentive-programs-in-marrakech/ | 0 | 165 | 69,7 | 200 (article de 2020, sujet tourisme et incentive) |
| /fr/location-av/ | 0 | 151 | 61,2 | 200, recréée |
| /event-agency-marrakech/ | 0 | 40 | 61,8 | 301 → /about-us/ |
| /contact/, /fr/contactez-nous/ | 1 + 1 | 33 + 31 | 24,5 / 22,9 | 301 → pages contact |
| /dmc-marrakech/ | 0 | 21 | **13,1** | 301 → /technical-event-production/ |
| /event-services/ | 0 | 17 | **18,1** | 301 → /technical-event-production/ |
| /wedding-planner-marrakech/ | 0 | 10 | **15,1** | 301 → /wedding/ |
| /why-master-key-is-your-event-agency…/ | 0 | 10 | **14,9** | 200 |
| /fr/organisateur-de-mariage/ | 1 | 4 | **10,5** | 301 → /fr/mariages/ |

Les 17 URL redirigées ont toutes été vérifiées : un seul saut 301, vers la page prévue dans `migration/redirect-map.csv`.

## Ce que ces données disent
1. **85 % des clics (34 sur 40) viennent de l'accueil EN et FR, en position 6 à 8.** Ce sont probablement des recherches sur le nom de la marque. Je ne peux pas le confirmer sans l'onglet Requêtes.
2. **Hors accueil, rien ne ramène de trafic.** Les pages de service étaient en position 55 à 70.
3. **Environ la moitié des impressions par page (698) portait sur des URL désormais redirigées**, pour 4 clics. Le risque de perte lié au lancement est donc faible. Les vraies pertes possibles concernent les pages en 10-18 : /dmc-marrakech/, /event-services/, /wedding-planner-marrakech/, /fr/organisateur-de-mariage/. Leurs volumes sont minimes (4 à 21 impressions).
4. **Seule vraie candidate « page 2 » à surveiller : /av-hire/** (85 impressions, position 14,1, CTR 2,35 %). Elle a été recréée au même endroit avec un titre et une description revus. Il faut l'onglet Requêtes pour savoir sur quelles recherches elle sort.
5. **/incentive-programs-in-marrakech/ affiche beaucoup d'impressions (165) mais ne ramène aucun visiteur, et son sujet est hors de votre métier** (tourisme et incentive, alors que vous ne faites pas de DMC). C'est un argument pour trancher la question 13 : retirer et rediriger les articles de 2020.
6. **Sur mobile, le site se positionne bien mieux (18,5 contre 50).** C'est cohérent avec une recherche locale à Marrakech.

## Étapes 9 à 12 : état
| Étape | État |
|---|---|
| 9. Requêtes en 8-20 | **Partiel** : pages identifiées (tableau ci-dessus), requêtes inconnues faute d'onglet Requêtes |
| 10. Page 2 → page 1 | **En attente** : /av-hire/ est la candidate. La requête reste à confirmer avec l'onglet Requêtes |
| 11. Taux de clic | Accueil : 9,3 % en position 7,5, normal. /av-hire/ : en position 14, le levier est le classement plus que le taux de clic. Titres déjà réécrits le 26/11 |
| 12. Indexation | Non vérifiée : il faut l'export Indexation → Pages |

## Prochaine mesure
Refaire un export le **10/12/2026** (J+14) et le **26/12/2026** (J+30), en comparant par page de destination.

---

# Export 12 mois (25/11/2025 → 24/11/2026), reçu le 26/11

Copié dans `raw/gsc-2026-11-26/12-mois/`. Il manque toujours les onglets Requêtes et Pays.
**Totaux :** 274 clics, 12 318 impressions. Ordinateur : 178 clics, position 30,6. Mobile : 96 clics, position 12,6. Aucun résultat enrichi.

## Le fait principal : une chute vers le 19-25 avril 2026
| Mois | Clics | Impressions | Position moy. (pondérée) |
|---|---|---|---|
| 12/2025 | 11 | 365 | 24,3 |
| 01/2026 | 27 | 1 872 | 19,5 |
| 02/2026 | 44 | 2 630 | 23,3 |
| 03/2026 | **58** | 2 238 | **13,7** |
| 04/2026 | 53 | 1 385 | 13,9 |
| 05/2026 | 18 | 676 | 33,5 |
| 06/2026 | 6 | 533 | 47,4 |
| 07/2026 | 5 | 621 | 50,0 |
| 08/2026 | 9 | 751 | 52,9 |
| 09/2026 | 11 | 394 | 38,2 |
| 10/2026 | 12 | 377 | 42,3 |
| 11/2026 (au 24) | 17 | 381 | 42,2 |

- Du 15/01 au 18/04 : 171 clics, environ 81 impressions par jour, position 17,8 (pic les 10 et 13 avril : 10 et 8 clics par jour).
- Du 19/04 au 24/11 : 84 clics, environ 19 impressions par jour (**-77 %**), position 42,7.
- La bascule est nette entre le 18 et le 25 avril : la position passe de 10-15 à 36-45 en une semaine.
- **La cause n'est pas établie.** Les données ne permettent pas de trancher entre une mise à jour Google, une modification du site ou un problème technique à cette date. Question posée au propriétaire : qu'est-ce qui a changé sur le site ou l'hébergement entre le 15 et le 25 avril 2026 (thème, extensions, préprod, hébergement, contenus) ? L'onglet Requêtes montrerait quelles recherches ont été perdues.

## Pages sur 12 mois
- **/av-hire/ était la meilleure page de service : 30 clics, 1 478 impressions, position 8,7** (première page). Sur les 3 derniers mois, elle n'est plus qu'en position 14,1 avec 2 clics. La recréer à la même URL était donc le bon choix. C'est la priorité de l'étape 10.
- /fr/location-av/ : 19 clics, 1 004 impressions, position 48 (elle aussi recréée à la même URL).
- /fr/services-evenementiels/ : **2 352 impressions**, 12 clics, position 41,5. Elle est maintenant redirigée vers /fr/production-technique/, dont la correspondance n'est que partielle. Cette page doit donc couvrir la notion de « services événementiels » dans son texte.
- /dmc-marrakech/ : 638 impressions, position 14,3, 2 clics. C'est une recherche DMC, que le propriétaire ne propose pas : perte acceptée.
- Les URL désormais redirigées pèsent **49 clics sur 282 (17 %)** et environ 6 200 impressions par page sur 12 mois. Toutes sont vérifiées : 301 en un saut.
- Articles de 2020 hors métier : /incentive-programs-in-marrakech/ (705 impressions, 0 clic, position 56), /marrakech-incoming-travel-agency/ (57 impressions, 0 clic), /fr/agence-receptive-a-marrakech/ (30 impressions, position 9,4, 0 clic). Ils ne rapportent rien : cela soutient la question 13.

## Conséquences pour le plan
1. Étape 10 : pousser **/av-hire/**, qui a déjà été en première page (contenu, liens internes depuis l'accueil et les pages de service, avis). La requête cible reste à confirmer avec l'onglet Requêtes.
2. Enrichir /fr/production-technique/ avec une section « services événementiels » (après accord).
3. Expliquer la chute d'avril avant de conclure quoi que ce soit sur l'effet du lancement.

---

# Onglet Requêtes (3 mois, 26/08 → 24/11/2026), reçu le 27/11

Fichier : `raw/gsc-2026-11-27/performance.xlsx` (+ `Requêtes.csv`, `Pays.csv`). 73 requêtes visibles. Seuls 7 clics sur 40 sont attribués à une requête visible, tous de marque : « master key » (5 clics, position 4), « masterkey » (2 clics, position 3,5). Les 33 autres clics viennent de requêtes anonymisées par Google.

## Groupes de requêtes (impressions, position moyenne)
| Groupe | Requêtes principales | Impr. | Pos. | Lecture |
|---|---|---|---|---|
| Marque | master key, masterkey | 75 | 3-4 | OK |
| **Location matériel AV / événementiel (FR)** | location matériel audiovisuel (81 ; 60), matériel événementiel marrakech (72 ; **39**), location événementiel marrakech (72 ; 60), location materiel evenementiel marrakech (13 ; 49) | ~240 | 39-60 | **Cible n°1** → /fr/location-av/ |
| Écrans | location écran marrakech (45 ; 59) | 45 | 59 | → /fr/location-decrans-led-muraux/ |
| **Mobilier événementiel** | mobilier événementiel marrakech (58), location mobilier évènement marrakech (49), location mobilier marrakech (44), location mobilier événementiel marrakech (10), location de matériel aménagement (10) | ~210 | 57-77 | **À décider** : Master Key loue-t-il du mobilier ? |
| DMC / incentive | dmc marrakech (88), incentive marrakech (67), incentive marokko (61), destination management company… (33), incentive morocco (21), dmc in marrakech (18), dmc maroc (11) | ~300 | 50-76 | Hors offre (pas de DMC) : perte acceptée |
| Anglais génériques | event management (24), event production marrakech (4)… | faible | 48-87 | Faible demande visible |

## Conclusions
- **Il n'existe aucune requête commerciale en page 2 (positions 8-20).** Les petites requêtes en positions 1-16 n'ont qu'une impression chacune, elles ne sont pas exploitables. L'étape 10 au sens strict (page 2 → page 1) n'a pas de candidate. La meilleure cible commerciale est « matériel événementiel marrakech », en position 39 avec 72 impressions.
- **Concurrence interne :** /fr/ et /fr/location-av/ ont le même titre (« Location (de) matériel audiovisuel à Marrakech »). Il faut différencier l'accueil FR (prestataire audiovisuel et production technique) et laisser /fr/location-av/ porter « location matériel audiovisuel / événementiel Marrakech ». C'était le point 1 du backlog.
- /fr/location-av/ ne cite « événementiel » qu'une fois et ne parle pas de « matériel événementiel ».
- Pays : Maroc 20 clics (1 071 impressions, position 45) ; Royaume-Uni 8 clics (46 impressions, position **11,6**) ; France 2 clics. La clientèle d'agences britanniques justifie de soigner les pages EN.
