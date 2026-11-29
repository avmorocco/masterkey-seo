# Vérification seo-research des 8 articles du 29/11/2026

**Statut :** provisoire (pas de corpus formel `query-corpus.json` ni de volumes de recherche : aucun outil de volume n'est disponible).
**Date :** 29/11/2026. **Responsable :** Claude (autopilot SEO), décisions au propriétaire.
**Décision à prendre :** les 8 articles visent-ils les bonnes recherches, sans entrer en concurrence avec les pages existantes ? Que faut-il garder, modifier ou fusionner ?

## Sources

| Source | Fenêtre | Ce qu'elle contient | Limite |
|---|---|---|---|
| Export GSC Pages (`raw/gsc-2026-11-29/5052b0f9-Pages.csv`) | 6 mois, au 27/11/2026, Web | Clics, impressions, position par URL | Pas de requêtes ; la plupart des URL sont d'anciennes pages redirigées |
| Export GSC Requêtes (`masterkey-seo-audit/raw/gsc-2026-11-27/Requêtes.csv`) | 3 mois, 26/08 → 24/11/2026 | 73 requêtes visibles | 33 clics sur 40 anonymisés ; impressions = exposition du site, pas la demande totale |
| Recherche web (outil WebSearch, non localisée, 29/11/2026) | instantané | 4 requêtes testées | **Ce n'est pas une page de résultats Google Maroc** : pays et appareil non fixés, aucune position mesurée |
| Pages en ligne relues le 29/11 | — | Titres, H1/H2, présence des expressions | — |

## 1. Recherche de mots-clés (ce que disent les données)

Familles de requêtes réellement visibles dans GSC (3 mois) :

| Famille | Requêtes visibles (impr. ; position) | Intention |
|---|---|---|
| **Location matériel AV / événementiel (FR)** | location matériel audiovisuel (81 ; 60), matériel événementiel marrakech (72 ; 39), location événementiel marrakech (72 ; 60), location materiel evenementiel marrakech (13 ; 49), location sono marrakech (2 ; 60) | Transactionnelle : trouver un loueur |
| **Écrans** | location écran marrakech (45 ; 59) | Transactionnelle |
| **DMC / incentive** | dmc marrakech (88), incentive marrakech (67), incentive marokko (61), destination management company… (33), incentive morocco (21), dmc in marrakech (18), dmc maroc (11) | Trouver une DMC : **service non proposé** |
| **Mobilier** | mobilier événementiel marrakech (58) et variantes (~210) | **Service non proposé** (propriétaire, 27/11) |
| **Production / agence** | production audiovisuelle marrakech (6 ; 91), event production marrakech (4 ; 49), agence de production marrakech (4) | Commerciale, faible volume visible |
| Marque | master key, masterkey (75 ; 3-4) | Déjà acquise |

**Aucune requête visible** ne contient « services événementiels », « mariage », « wedding », « gala » ni « dîner ». Les 4 sujets ont été choisis d'après les **anciennes URL** de l'export Pages, pas d'après des requêtes connues.

## 2. Carte des intentions et propriétaire unique

| Famille | Intention réelle | Page propriétaire | État après le 29/11 | Décision |
|---|---|---|---|---|
| **Location matériel audiovisuel / événementiel Marrakech** (la plus forte demande visible du métier) | Transactionnelle | `/fr/location-av/` (`/av-hire/` en EN) | Page en position 39-60 ; « matériel événementiel » n'y figure qu'une fois. **Aucun des 8 articles ne la renforce directement** | **Objectif de leadership n° 1** : enrichir la page, lui faire des liens depuis les articles (voir §4) |
| Location écran Marrakech | Transactionnelle | `/fr/location-decrans-led-muraux/` | Doublon possible avec l'article du 05/11 `/fr/location-ecran-led-marrakech/` (même sujet) | Désigner la page service comme propriétaire ; l'article doit renvoyer vers elle avec l'ancre « location d'écran LED à Marrakech » |
| Services événementiels Marrakech | **Trouver une agence événementielle** : résultats = annuaires et profils d'agences | `/fr/services-evenementiels-marrakech/` (nouvel article) | Le guide informatif ne correspond qu'en partie à cette intention. **Recouvrement de contenu** avec l'article du 05/11 `/fr/production-technique-evenementielle-maroc/` (même plan : ce que comprend la technique, pourquoi un seul partenaire) | Garder ; envisager de fusionner l'article du 05/11 dans celui-ci (redirection 301) |
| Production technique événementielle Maroc | Commerciale | `/fr/production-technique/` | L'article du 05/11 porte presque le même titre que la page service (« Technique événementielle… » / « Production technique événementielle au Maroc ») | Problème **antérieur** au 29/11 : même décision de fusion |
| Wedding planner Marrakech (ancienne URL, 38 impr. ; 13,5) | Trouver un organisateur de mariage : service **non proposé** | `/wedding/` pour la technique de mariage | Le nouvel article vise les wedding planners et les couples pour la technique ; il ne captera pas « wedding planner marrakech », et ne doit pas le chercher | Garder comme contenu de soutien de `/wedding/` ; aucune attente de trafic sur cette requête |
| Gala dinner venue Marrakech (16 + 5 impr.) | Trouver un **lieu** : service non proposé | `/corporate-event/` | Nouvel article : technique de gala, intention voisine mais différente | Garder comme soutien ; demande visible quasi nulle |
| DMC / incentive Marrakech (~300 impr. sur 3 mois) | Trouver une DMC | Aucune (décision du propriétaire du 26/11) | L'article se présente comme fournisseur des DMC. Les DMC ne cherchent pas leur fournisseur AV avec « dmc marrakech » | Garder (honnête, utile en prospection) ; **ne pas** attendre de trafic sur « dmc marrakech » |
| Mobilier événementiel | Service non proposé | — | — | Différé (décision du propriétaire) |

## 3. Écarts de contenu

- La demande transactionnelle « location matériel audiovisuel / événementiel » reste mal servie : c'est le vrai écart, sur une page existante, pas un sujet d'article.
- `/fr/production-technique/` ne contient pas « services événementiels » alors que l'ancienne page (2 352 impressions sur 12 mois) y redirige.
- Résultats web observés (non localisés) : surtout des **annuaires** (Kerix, annuaire-gratuit, Telecontact), des profils d'agences et des loueurs. Les fiches annuaires et Google Business Profile comptent autant que les articles pour ces requêtes.

## 4. Décisions proposées (deux pistes)

**Piste court terme**
1. *Maintenant* : ajouter dans les 8 articles un lien vers `/fr/location-av/` ou `/av-hire/` avec une ancre descriptive (« location de matériel audiovisuel et événementiel à Marrakech »). Effort faible.
2. *Maintenant* : ajouter dans `/fr/production-technique/` un court paragraphe « services événementiels » avec un lien vers l'article.
3. *Ensuite* : fusionner `/fr/production-technique-evenementielle-maroc/` (et son équivalent EN) dans l'article « services événementiels », avec une redirection 301. **À valider par le propriétaire.**
4. *Ensuite* : faire renvoyer l'article LED du 05/11 vers la page service LED.

**Piste leadership (objectif : top 3, sans garantie)**
- **« location matériel audiovisuel Marrakech » / « location matériel événementiel Marrakech »** → `/fr/location-av/`. Travail : contenu enrichi (liste réelle du matériel, quand le propriétaire la fournira), liens internes depuis tous les articles, fiches annuaires cohérentes, avis Google. Jalons : top 20, puis top 10, puis top 3 dans GSC, confirmés par une observation localisée.
- **« AV hire Marrakech »** (EN) → `/av-hire/`, qui était en position 8,7 sur 12 mois. Même méthode.
- **Volumes de recherche indisponibles** : à mesurer (Keyword Planner ou outil équivalent) avant de classer ces cibles par ordre de demande.

## Limites

Aucun volume de recherche ; les impressions GSC ne mesurent que l'exposition du site. Les recherches web ne remplacent pas une page de résultats Google localisée au Maroc. Les articles ont 0 jour d'ancienneté : leur performance ne pourra être mesurée qu'à partir de l'export GSC du 10/12, puis du 26/12/2026.
**Revoir ce document** à l'export GSC du 10/12/2026, ou si le propriétaire modifie l'offre.
