# Horaires d'ouverture sur masterkey.ma (24/12/2026)

**Accord** : « Ajouter les horaires », réponse du propriétaire à la proposition « ajouter au site ceux de votre fiche Google, s'ils sont exacts (lundi-vendredi 9 h-17 h, samedi 9 h-12 h) ». Elle vaut accord et confirmation des horaires.

## Faits du lieu
| Donnée | Valeur | Source |
|---|---|---|
| Horaires | Lundi-vendredi 9 h-17 h, samedi 9 h-12 h | propriétaire, 24/12/2026 ; identiques à la fiche Google lue le 22/12 |
| Adresse, téléphone, e-mail | inchangés | [context.md](../../context.md) |
| Dimanche | pas de réponse aux demandes (26/12/2026), rien d'affiché dans les horaires | propriétaire |
| Jours fériés, Ramadan | non précisés, donc rien d'affiché | à demander si besoin |

## Avant et après
| Endroit | Avant | Après |
|---|---|---|
| /fr/contact/ (1045), sous « Contact » | rien | **Horaires** : Du lundi au vendredi : de 9 h à 17 h ; Samedi : de 9 h à 12 h |
| /contact-us/ (865), sous « Contact » | rien | **Opening hours** : Monday to Friday: 9 am to 5 pm ; Saturday: 9 am to noon |
| Données `LocalBusiness` de toutes les pages (`footer.php`) | pas d'horaires | `openingHoursSpecification` : lundi-vendredi 09:00-17:00, samedi 09:00-12:00 ([footer.diff](footer.diff)) |

Même style que les titres « Adresse » et « Contact ». Aucun autre texte du site ne donnait d'horaires. Titres SEO, métas, adresses et mots-clés inchangés : `seo-research` non relancé.

## Contrôles
- 66 pages du sitemap relues après la mise en ligne : toutes en 200, données JSON-LD valides, un seul `LocalBusiness` par page avec les bons horaires, adresse et téléphone inchangés, aucun lien vide.
- Affichage regardé sur ordinateur et mobile, en français et en anglais : visible, même style que « Contact », rien ne dépasse.
- Devis en étapes testé jusqu'à l'étape 6 sur les deux pages : aucune erreur, rien envoyé.
- `footer.php` : premier enregistrement refusé par une erreur passagère du serveur (ancienne version restée en place), réussi au deuxième essai.

## Pour changer les horaires plus tard
Modifier les trois endroits du tableau **et** la fiche Google, pour qu'ils restent identiques.

## Limites
- La position GPS n'est pas ajoutée : l'adresse de la fiche Google (« Rue ») et celle du site (« Avenue ») sont à accorder d'abord.
- Le site promet une réponse « sous un jour ». Une demande envoyée le samedi après-midi peut attendre le lundi : vérifié le 26/12/2026 (« Pas le dimanche »), la promesse est devenue « sous un jour ouvré » (seo/work/2026-12-26-jour-ouvre/index.md).
- Google choisit seul d'afficher ou non ces horaires.

## Retour arrière
Appliquer [footer.diff](footer.diff) à l'envers, et restaurer la révision WordPress précédente des pages 865 et 1045.
