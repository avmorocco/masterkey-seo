# Contrôle du contenu (seo-content, 29/12/2026)

**Lecteur :** entreprise, agence, wedding planner ou DMC qui prépare une demande de devis. **Action attendue :** ouvrir le formulaire de devis. **Règles suivies :** réponse directe de 40 à 60 mots en haut, FAQ de 40 à 60 mots, aucun superlatif, aucun prix, un seul appel à l'action.

## Registre des affirmations
| Affirmation du guide | Source |
|---|---|
| Pas de grille de prix, devis sur demande | context.md, question 10 ; pages Location et Contact |
| Livraison, installation et techniciens compris | context.md (offre) ; /av-hire/, /fr/location-av/ |
| Dell Technologies Innovate with Data, Hyatt Regency Casablanca, 2026 : LED, son, lumière, scène, traduction, captation, streaming | propriétaire, 20/12 |
| Mariage au Beldi Country Club (H & E) : son, lumière, régie DJ, scène, distribution électrique | propriétaire, 01/12 ; fiche du projet |
| Paradigms 2025 : écran aussi large que la scène | fiche du projet |
| Mariage R & H : matériel par espace (cérémonie, cocktail, dîner et soirée) | propriétaire, 03/12 |
| Mariage H & D, Palais Namaskar, 2026 (photo) | propriétaire, 21/12 |
| 3rd Morocco Oil & Gas Summit, Four Seasons, deux jours, octobre 2023 | propriétaire, 03/12 |
| Dell Technologies SENAL, Es Saadi Palace, 11-14 octobre 2026 | propriétaire, 21/12 ; dates lues sur les visuels de l'événement |
| Symposium Entendre 2026, Kenzi Menara Palace : son, lumière, LED, caméras, streaming, traduction | fiche du projet |
| Mariage dans une villa, 2026 : groupes électrogènes ; Scarabeo Camp : distribution électrique | fiches des projets |
| Casablanca : installation en 24 heures | propriétaire, 03/12 |
| Balderton CEO Retreat 2026, Fairmont Taghazout Bay | propriétaire, 03/12 (prestations non précisées, donc seulement le lieu et l'année) |
| International Biotech Days 2025 : traduction ; Big Dogs EMEA 2026 : direct | fiches des projets ; propriétaire, 01/12 |
| Cabines, récepteurs, casques, interprètes | propriétaire, 29/11 |
| Réponse sous un jour ouvré, horaires | propriétaire, 24/12 et 26/12 |
| Choix du formulaire (« Autre / je ne sais pas encore ») | theme/masterkey/mk-devis-etapes.js |
| Règles générales du métier (plein air, dalles LED, montage, électricité) | explication de métier, sans chiffre |

**Laissé de côté, faute de confirmation :** stock d'écrans LED, marques Shure, Sennheiser, Midas et grandMA, acompte, supplément de déplacement, tarif d'une journée supplémentaire.

## Contrôles faits
- Même structure en français et en anglais : 6 titres de niveau 2, 12 de niveau 3, 24 liens, 4 photos avec texte alternatif.
- 46 adresses vérifiées : toutes en 200. Les fiches projet citées sont encore en `noindex` tant que « Texte relu » n'est pas coché : les visiteurs les voient, Google non.
- Aperçu : 12 largeurs de 320 à 1920 px, aucun débordement, aucune erreur de script.
- Aucune suite de 6 mots commune avec l'article d'Asimetrica. Les phrases communes avec nos pages sont des faits courts (offre, horaires, noms d'événements).

## Liens entrants à ajouter à la mise en ligne
| Page | Où | Texte du lien |
|---|---|---|
| /fr/location-av/ | FAQ « Combien coûte la location ? » | Voir les 8 facteurs qui font varier le prix |
| /av-hire/ | FAQ "How much does AV hire cost?" | See the 8 factors that change your quote |
| /fr/contact/ | FAQ « Comment obtenir un prix ? » | Ce qui fait varier le prix d'une location |
| /contact-us/ | FAQ "How do I get a price?" | What changes the cost of AV hire |
| /fr/choisir-prestataire-audiovisuel-marrakech/ | point 10 | ce qui fait varier le prix |
| /how-to-choose-av-company-marrakech/ | point 10 | what changes the price |

## Trouvé en relisant le site
1. **Phrase à corriger (accord à obtenir).** Les pages Location réunissent deux faits confirmés séparément (audit du 22/12) :
   - /fr/location-av/ : « Depuis 2016, nous équipons 30 à 40 événements par an, de l'Es Saadi Palace… » → « À Marrakech depuis 2016, Master Key équipe aujourd'hui 30 à 40 événements par an, de l'Es Saadi Palace… »
   - /av-hire/ : "Since 2016 we have equipped 30 to 40 events a year, from…" → "In Marrakech since 2016, Master Key now equips 30 to 40 events a year, from…"
2. **Acompte.** /fr/eclairage-evenementiel/ et /lighting-rental/ disent qu'un acompte bloque la date. Non confirmé dans context.md : le guide n'en parle pas.
3. **Vos propres devis.** Le guide conseille de vérifier cinq lignes sur chaque devis (quantités, livraison et montage, techniciens, essais, électricité) : les devis de Master Key doivent les montrer.
4. **Menu.** Fenêtre de 1200 à 1203 px avec barre de défilement visible : le menu français passe sous le logo. À corriger à la prochaine mise à jour de l'extension (`flex-wrap:nowrap` dans la règle `mkow-entete`), sans urgence.

## Questions au propriétaire (facultatives)
1. L'acompte qui bloque la date vaut-il pour tous les services ?
2. Hors de Marrakech, le déplacement est-il compté en plus ?
