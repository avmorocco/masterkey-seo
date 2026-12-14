# Search Console masterkey.ma : relevé du 14/12/2026 (API, lecture seule)

Source : propriété `https://www.masterkey.ma/` (compte propriétaire), lue via l'API Search Console (connexion Composio). Données arrêtées au **12/12/2026**, Google ayant 2 à 3 jours de retard. Recherche web uniquement. Aucune modification faite dans Search Console.

## Évolution par semaine
| Semaine | Clics | Impressions | Position moyenne (pondérée) |
|---|---|---|---|
| 15–21/11 (ancien site) | 8 | 131 | — |
| 22–28/11 (lancement le 26/11) | 9 | 291 | — |
| 29/11–05/12 | 10 | 442 | 30,8 |
| **06–12/12** | **13** | **384** | **33,2** |

- Sur 4 semaines (15/11–12/12) : **40 clics, 1 248 impressions, taux de clic 3,2 %**.
- Depuis le lancement, les impressions sont environ 3 fois plus élevées que la semaine du 15/11. La dernière semaine baisse de 13 % par rapport à la précédente, mais la semaine du 29/11 comptait un pic isolé le 02/12 (114 impressions). Les volumes restent trop faibles pour conclure à une tendance.

## Pages (15/11–12/12)
| Page | Clics | Impr. | Position |
|---|---|---|---|
| / (accueil EN) | 24 | 548 | 6,1 |
| /av-hire-agadir-taghazout/ + /fr/location-materiel-audiovisuel-agadir-taghazout/ | **6** | 9 | ≈ 4 |
| /fr/ | 2 | 50 | 10,3 |
| /fr/location-av/ | 1 | 71 | **70,9** |
| /fr/services-evenementiels/ (ancienne URL, redirigée) | 1 | 134 | 60,4 |
| /incentive-programs-in-marrakech/ (redirigée le 27/11) | 0 | 74 | 49,6 |
| /fr/dmc-marrakech-maroc/ (redirigée le 26/11) | 0 | 69 | 72,0 |
| /fr/location-decrans-led-muraux/ | 1 | 40 | 47,6 |
| /av-hire/ | 0 | 39 | 38,0 |
| /fr/location-ecran-led-marrakech/ | 0 | 37 | 51,1 |
| /stage-rental/ | 0 | 28 | 42,4 |
| /sound-hire/ | 1 | 24 | 19,9 |

## Requêtes métier (15/11–12/12, impressions ≥ 20)
| Requête | Impr. | Position | Page visée |
|---|---|---|---|
| location écran marrakech | 56 | 54,2 | /fr/location-decrans-led-muraux/ |
| destination management company marrakech | 40 | 70,4 | aucune (DMC non proposé) |
| location matériel audiovisuel | 38 | 70,6 | /fr/location-av/ |
| matériel événementiel marrakech | 30 | 43,7 | /fr/location-av/ |
| location écran led marrakech | 28 | 60,8 | /fr/location-decrans-led-muraux/ |
| incentive marrakech | 25 | 69,9 | aucune (ancien article redirigé) |
| location événementiel marrakech | 25 | 60,9 | /fr/location-av/ |
| location mobilier évènement / mobilier événementiel marrakech | 24 + 24 | 60 / 82 | aucune (mobilier non proposé) |
| location de matériel aménagement marrakech | 23 | 75,2 | aucune |
| master key | 19 | 14,6 | accueil |

Évolution de quelques requêtes entre les deux dernières semaines (position, 29/11–05/12 → 06–12/12) : « location écran led marrakech » 57,9 → 62,7 (léger recul) ; « matériel événementiel marrakech » 40,4 → 48,0 (recul) ; « dj marrakech » 22,5 → 5,7 ; « location matériel son » à 1,5 et « location eclairage evenement » à 1 (1 à 2 impressions seulement).

## Indexation (inspection d'URL)
| URL | État | Dernière exploration |
|---|---|---|
| /fr/location-av/ | Indexée | 10/12 |
| /fr/traduction-simultanee/ | Indexée | 28/11 |
| /fr/location-materiel-audiovisuel-casablanca/ | Indexée | 03/12 |
| /video-capture-live-streaming/ | Indexée | 29/11 |
| /fr/location-de-systemes-sonores-et-de-micros/ | Indexée | **26/11** : Google n'a pas encore vu les marques ni la refonte « location sono » du 03/12 |
| /fr/dmc-marrakech-maroc/ | **Encore indexée** (ancienne version) | **17/10** : la redirection 301 du 26/11 n'a pas encore été vue |

Sitemap `sitemap_index.xml` : 66 URL et 147 images déclarées, 0 erreur, dernier téléchargement par Google le 03/12. L'API renvoie toujours « indexées : 0 », ce n'est pas une mesure : Google ne remplit plus ce champ.

## Ce que cela dit
1. **L'accueil EN porte 60 % des clics** (position 6), surtout sur des recherches de marque. Les pages de service n'ont presque aucun clic : elles sont en positions 40 à 70.
2. **La page ville Agadir · Taghazout marche déjà** : 6 clics pour 9 impressions, en position 4 environ, une semaine après sa publication (03/12). Casablanca : 1 clic pour 13 impressions (position 19 en EN, 46 en FR).
3. **Google n'a pas encore réexploré les anciennes URL redirigées** (DMC, incentive, services événementiels) : elles cumulent 277 impressions sur des requêtes que le site ne vise plus. Cela se résorbera seul. On peut accélérer en demandant l'indexation des pages cibles, mais cela se fait **dans l'interface Search Console** : l'API ne le permet pas.
4. **/fr/location-av/** est indexée et explorée le 10/12, mais reste en position 70 sur « location matériel audiovisuel ». La page est jeune (27/11) ; à suivre semaine après semaine.
