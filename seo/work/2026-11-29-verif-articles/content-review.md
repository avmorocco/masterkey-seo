# Relecture seo-content des 8 articles du 29/11/2026

**Statut :** provisoire. Relecture seule : aucune modification faite en ligne.
**Source relue :** `content/articles-2026-11-29/articles.js` et les pages en ligne relues le 29/11.
**Faits autorisés :** `seo/context.md` uniquement.

## 1. Vérification des faits

| Affirmation (articles) | Où | Source dans context.md | Verdict |
|---|---|---|---|
| Depuis 2016, basé à Marrakech | services, DMC | « Créée en 2016 » ; adresse Marrakech | ✅ |
| 100 à 10 000 participants | services, gala, DMC | confirmé le 26/11 | ✅ |
| Casablanca, Rabat, Tanger, Agadir, Taghazout | services, DMC | zones confirmées le 27/11 | ✅ |
| **« intervient régulièrement à Agafay »** / « works regularly in Agafay » | services FR/EN | Agafay **absent** des zones confirmées ; un seul événement connu (Scarabeo) | ❌ **à corriger** : « est déjà intervenue à Agafay » |
| Matériel de traduction simultanée en propre | services, gala, DMC | confirmé le 26/11 | ✅ |
| Captation et streaming | services, gala, DMC | prestation régulière confirmée | ✅ |
| Réponse sous un jour | services, DMC | confirmé le 26/11 | ✅ |
| WhatsApp +212 661 343 689 | les 8 | même numéro confirmé | ✅ |
| « Nous travaillons étroitement avec les wedding planners » | mariage | site : « We work closely with… wedding planners » | ✅ |
| « Notre équipe reste sur place du montage à la fin de la soirée » | mariage | techniciens inclus, mais la présence jusqu'à la fin n'est pas confirmée | ⚠️ à confirmer par le propriétaire |
| « Vous gardez la relation client ; nous rendons compte à votre chef de projet le jour J » | DMC | **non confirmé** (méthode de travail) | ⚠️ à confirmer, sinon reformuler |
| J & M, Palais Namaskar ; Materne, Es Saadi ; Paradigms, Beldi ; YouTube Arabia, Barceló | mariage, DMC | réalisations publiées | ✅ |
| Conseils techniques généraux (placement des enceintes, transition dîner-soirée…) | tous | savoir-faire général, pas un fait chiffré | ✅ (aucun chiffre ni marque) |

**Aucun prix, aucune marque, aucun avis client, aucune statistique inventés.** Il y a 1 erreur à corriger et 2 formulations à faire valider.

## 2. Utilité et intention (d'après keyword-research.md)

- **Services événementiels** : guide clair, mais les personnes qui tapent « services événementiels Marrakech » cherchent surtout une agence, et les résultats observés sont des annuaires. L'article sert mieux à rassurer un prospect qu'à capter cette requête. Il recouvre l'article du 05/11 « Technique événementielle : pourquoi choisir Master Key ».
- **Mariage** : le plus utile des quatre (moments de la journée, points à vérifier dans les lieux, exemple réel). Il ne doit pas chercher à capter « wedding planner Marrakech » (service non proposé), et il ne le fait pas.
- **Gala** : utile, mais générique. Aucune réalisation de gala réelle à citer pour l'instant.
- **DMC** : clair et honnête (« nous ne sommes pas une DMC »). C'est surtout un outil de prospection, avec peu de trafic attendu.

## 3. Points faibles (constats)

1. **Aucune expérience vécue détaillée** : les exemples se limitent au nom du projet. Ce qui manque : votre rôle, le matériel utilisé, une difficulté surmontée (accès, électricité, météo). Ce n'est possible qu'avec vos informations.
2. **Lien vers la page la plus importante absent** : les articles mariage, gala et DMC ne renvoient pas vers `/fr/location-av/` ou `/av-hire/`, la page qui porte la demande principale (« location matériel audiovisuel / événementiel Marrakech »).
3. **Aucune page existante ne renvoie vers les nouveaux articles**, hormis la liste du blog et le sitemap. Il manque des liens depuis `/wedding/`, `/fr/mariages/`, `/corporate-event/`, `/fr/corporate/` et `/fr/production-technique/`.
4. **Texte alternatif des images** : le thème remplace le texte alternatif par le titre de l'article. Les articles anglais affichent une photo dont la description d'origine est en français. Effet mineur.
5. **H1 français longs** (jusqu'à 95 caractères pour « services événementiels »). Lisibles, mais ils pourraient être plus courts.
6. **Recouvrement** entre l'article « services événementiels » et `/fr/production-technique-evenementielle-maroc/` (EN : `/event-technical-production-morocco/`). Même plan, même promesse.

## 4. Corrections proposées

| N° | Correction | Pages | Validation |
|---|---|---|---|
| C1 | « intervient régulièrement à Agafay » → « est déjà intervenue à Agafay » (EN : « has worked in Agafay ») | services FR/EN | Correction d'une erreur |
| C2 | Méthode DMC : remplacer par « Nous travaillons à partir de votre programme et de votre brief client, et votre chef de projet a un interlocuteur technique unique sur place. » Ou garder la phrase actuelle si vous la confirmez | DMC FR/EN | **Votre confirmation** |
| C3 | Mariage : garder « reste sur place du montage à la fin de la soirée » seulement si c'est votre pratique | mariage FR/EN | **Votre confirmation** |
| C4 | Ajouter un lien vers la location AV avec l'ancre « location de matériel audiovisuel et événementiel à Marrakech » (EN : « AV equipment hire in Marrakech ») | mariage, gala, DMC (FR/EN) | Faible risque |
| C5 | Ajouter un lien vers l'article depuis la page de service correspondante (`/wedding/` → article mariage, `/corporate-event/` → gala et DMC, `/fr/production-technique/` → services) | 6 pages service | Faible risque |
| C6 | Fusionner `/fr/production-technique-evenementielle-maroc/` et `/event-technical-production-morocco/` dans les articles « services événementiels », avec une redirection 301 | 2 + 2 articles | **Votre décision** |
| C7 | Raccourcir le H1 de l'article services FR : « Services événementiels à Marrakech : le rôle du prestataire technique » | services FR | Faible risque |
| C8 | Enrichir chaque article d'un paragraphe « Ce que nous avons fait » (rôle, matériel, difficulté), dès que vous fournissez les informations | 4 sujets | **Vos informations** |

## 5. Vérification après correction

Faits revus contre context.md ; pages rendues relues ; titres et descriptions uniques ; liens vérifiés (aucun lien cassé) ; hreflang conservé ; purge du cache. Mesure : export GSC du 10/12 et du 26/12, par page de destination.
