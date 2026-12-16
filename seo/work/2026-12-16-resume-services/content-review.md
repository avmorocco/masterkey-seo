# Revue de contenu : résumé en haut des pages de service

## Constat (relevé en ligne le 16/12)
- **Déjà « réponse d'abord »**, non modifiées : /av-hire/ et /fr/location-av/ (réécrites le 30/11), /simultaneous-translation-equipment/ et /fr/traduction-simultanee/, /video-capture-live-streaming/ et /fr/captation-video-streaming/.
- **Les 22 autres pages de service** commençaient par une formule générale (« Sublimez votre événement… », « Enhance your event… ») : le lecteur devait lire 90 à 160 mots avant de savoir quoi, où et comment demander un devis.

## Ce qui a été ajouté
Un bloc ACF « wysiwyg » (classe `mk-resume`) inséré juste après le titre H2 de section, avant le texte existant (qui reste intact). 39 à 59 mots, en 2-3 phrases : la prestation, où (Marrakech, Agadir, tout le Maroc), ce qui est inclus, une preuve quand elle existe, et « Devis sur demande, réponse sous un jour ».

## Registre des faits (tous dans seo/context.md ou seo/log.md)
| Fait utilisé | Source |
|---|---|
| Zones : Marrakech, Agadir, tout le Maroc | context.md §4 |
| Livraison, installation et techniciens inclus | context.md §2 (/av-hire/) |
| 100 à 10 000 participants | context.md §3, confirmé 26/11 |
| Depuis 2016 (début 2016) | context.md §1, confirmé 26/11 et 16/12 |
| Réponse sous un jour ; devis sur demande, aucun prix | context.md §1 et §6 |
| Caractéristiques par service (micros sans fil, systèmes modulaires ; LED intérieur/extérieur, plein soleil, sur mesure ; scènes modulables ; groupes de secours, transformateurs, armoires ; conception et programmation lumière) | context.md §2 |
| Références : Symposium Entendre, International Biotech Days, Big Dogs EMEA 2026 (Belden, RUCKUS), Balderton CEO Retreat, mariage Rhea & Guntash (Selman, Vogue India) | réalisations confirmées par le propriétaire, seo/log.md 01/12 à 12/12 |

Non écrit faute de confirmation : « devis gratuit », marques, quantités, prix, délais de montage.

## Vérification
22 pages : HTTP 200, un seul bloc `mk-resume`, placé entre le titre de section et le premier H3. Capture mobile de /fr/mariages/ : lisible, aucune erreur JavaScript.

## Retour arrière
Supprimer le bloc « En bref / In short » dans l'éditeur, ou restaurer le contenu sauvegardé (scratchpad de la session : stpages/backup-resume/<id>.json).

## Mesure
Comparer dans le rapport du lundi (Search Console) le taux de clic et la position de ces 22 URL sur 4 semaines. Aucun effet n'est garanti.
