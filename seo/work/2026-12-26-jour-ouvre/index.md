# Réponse « sous un jour ouvré » (26/12/2026)

**Accord :** à la question « Répondez-vous aussi aux demandes le dimanche ? », le propriétaire a répondu « Pas le dimanche ». Le texte de remplacement lui avait été montré avant.

**Pourquoi :** le site promettait une réponse « sous un jour », alors que les horaires publiés le 24/12 s'arrêtent le samedi à midi.

## Ce qui a changé

| Où | Avant | Après |
|---|---|---|
| 23 pages FR (26 phrases) | sous un jour | sous un jour ouvré |
| 23 pages EN (26 phrases) | within one day | within one working day |
| Formulaire de devis, dernière étape et message d'envoi, FR et EN (`assets/js/main.js`, source : `theme/masterkey/mk-devis-etapes.js`) | sous un jour / within one day | sous un jour ouvré / within one working day |
| Description Google de /fr/captation-video-streaming/ (1930) | … de vos conférences, … par nos techniciens. Devis sous 24 h. | … de conférences, … par nos techniciens. Devis sous 1 jour ouvré. |
| Description Google de /video-capture-live-streaming/ (1928) | … run by our technical crew. Quote in 24 h. | … by our technical crew. Quote in 1 working day. |

Dans les deux descriptions, un mot a été retiré (« vos », « run ») pour garder une longueur proche de 160 caractères.

## Ce qui n'a pas changé
- « Installation en 24 h à Casablanca » : c'est un délai d'installation, pas de réponse.
- /wedding-sound-lighting-marrakech/ : « several moments in one day » parle de la journée du mariage.
- Aucun titre, mot-clé, URL ni page cible : pas de nouvelle recherche de mots-clés.
- Aucune autre phrase du site ne promet une disponibilité le dimanche (recherche : 7j/7, 24/7, dimanche, week-end, à tout moment).

## Contrôles
- 46 pages relues en ligne : 46 conformes (page accessible, 52 phrases à jour, plus aucune ancienne promesse, un seul H1, données structurées valides, aucun lien vide).
- Comparaison avec les pages du 22/12 : seuls ces textes ont changé, avec les horaires (24/12) et la phrase de la page Mariages (25/12).
- Formulaire de devis parcouru jusqu'à la dernière étape sur /fr/contact/ et /contact-us/ : nouvelle phrase affichée, aucune erreur, rien envoyé. Le message après envoi a été vérifié dans le script en ligne, pas à l'écran.
- `theme/masterkey/mk-devis-etapes.js` est identique au code en ligne.

## Retour arrière
- Pages et articles : révision WordPress précédente de chaque contenu.
- Formulaire : version précédente de `mk-devis-etapes.js` dans l'historique du dépôt, à remettre entre les marqueurs MK-DEVIS-ETAPES de `main.js`.
- Descriptions : textes « avant » du tableau.

## Contenus modifiés

**Français**
- /fr/a-propos/ (1048)
- /fr/agence-evenementielle-marrakech-prestataire-technique/ (2308)
- /fr/captation-video-streaming/ (1930)
- /fr/choisir-prestataire-audiovisuel-marrakech/ (2210)
- /fr/conferences/ (1543)
- /fr/contact/ (1045) : 2 phrases
- /fr/corporate/ (1525)
- /fr/eclairage-evenementiel/ (1374)
- /fr/installation-audiovisuelle/ (1334)
- /fr/location-av/ (1843)
- /fr/location-de-backline/ (1468)
- /fr/location-de-scene/ (1503)
- /fr/location-de-systemes-sonores-et-de-micros/ (1418) : 2 phrases
- /fr/location-decrans-led-muraux/ (1406)
- /fr/location-materiel-audiovisuel-agadir-taghazout/ (2294)
- /fr/location-materiel-audiovisuel-casablanca/ (2148)
- /fr/mariages/ (1535)
- /fr/pourquoi-master-key-est-votre-agence-evenementielle-a-marrakech-pour-la-location-dequipements-audiovisuels/ (1825)
- /fr/prestataire-audiovisuel-dmc-agences-incentive-marrakech/ (2034)
- /fr/production-technique/ (1515)
- /fr/services-de-location-de-distribution-electrique-et-de-generateurs/ (1482)
- /fr/services-evenementiels-marrakech/ (2022)
- /fr/traduction-simultanee/ (1908) : 2 phrases

**Anglais**
- /about-us/ (685)
- /audiovisual/ (1254)
- /av-hire-agadir-taghazout/ (2292)
- /av-hire-casablanca/ (2146)
- /av-hire/ (1838)
- /av-supplier-dmc-incentive-agencies-marrakech/ (2032)
- /back-line-rental/ (1477)
- /conference-production/ (1803)
- /contact-us/ (865) : 2 phrases
- /corporate-event/ (1531)
- /electrical-distribution-and-generators-hire-services/ (1487)
- /event-agency-marrakech-technical-partner/ (2306)
- /event-services-marrakech/ (2020)
- /how-to-choose-av-company-marrakech/ (2208)
- /lighting-rental/ (1383)
- /simultaneous-translation-equipment/ (1906) : 2 phrases
- /sound-hire/ (1764) : 2 phrases
- /stage-rental/ (1509)
- /technical-event-production/ (1519)
- /video-capture-live-streaming/ (1928)
- /wall-led-screens-rental/ (1413)
- /wedding/ (1539)
- /why-master-key-is-your-event-agency-in-marrakech-for-audio-visual-hire-equipment/ (1824)
