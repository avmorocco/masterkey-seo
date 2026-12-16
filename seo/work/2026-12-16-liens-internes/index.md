# Liens internes vers les pages de service (16/12/2026)

Origine : vidéo envoyée par le propriétaire (« faire des liens internes vers vos meilleures pages, pas seulement la page d'accueil »). Accord : « Oui » (16/12).

| Étape | Document | Résultat |
|---|---|---|
| seo-research (Search Console) | ci-dessous | Requêtes et pages sur 3 mois (14/09 → 13/12) |
| Analyse du maillage | ci-dessous | 39 pages citaient un service sans lien vers sa page |
| Application | [liens.md](liens.md) | **70 liens sur 21 pages** |

## Ce que dit Search Console (14/09 → 13/12/2026, propriété https://www.masterkey.ma/)
- Le site est jeune dans Google : presque tous les clics viennent de la marque (« master key », « masterkey »).
- Requêtes de service déjà vues, avec la page que Google associe :
  - « location matériel audiovisuel » : 75 impressions, /fr/location-av/, position 66
  - « location écran marrakech » / « location écran led marrakech » : impressions réparties entre /fr/location-decrans-led-muraux/ (pos. 44-54), le guide /fr/location-ecran-led-marrakech/ et /fr/location-av/. Les pages sont distinctes (service ou guide), d'où l'importance des liens du guide vers la page service.
  - « location sono marrakech » / « location sonorisation marrakech » : /fr/location-de-systemes-sonores-et-de-micros/, position 11 à 23 (la plus proche de la 1re page)
  - « matériel événementiel marrakech », « location événementiel marrakech » (72 impressions chacune) : encore attribuées à l'ancienne URL /fr/services-evenementiels/ (déjà en 301 vers /fr/production-technique/)
  - Requêtes « mobilier » et « DMC » : hors offre (pas de mobilier, pas de DMC), à ne pas viser.

## Méthode
1. Relevé des 66 pages et articles publiés (API WordPress).
2. Pour chaque page, recherche des mentions d'un service (sonorisation, écrans LED, éclairage, scène, backline, groupes électrogènes, traduction simultanée, captation, production technique, et leurs équivalents anglais) **sans lien vers la page de ce service**.
3. Lien sur la **première mention** dans le texte (jamais dans un titre ni dans un lien existant), **un seul lien par page cible**, **6 au maximum par page**, uniquement vers des pages de même langue.
4. Relecture manuelle des contextes : retrait des faux sens (« stage lighting », « captation de la scène », « stage height ») et du résumé « En bref » (pour ne pas le surcharger).
5. Pages exclues : réalisations (cartes en texte simple), mentions légales, contact, accueil.

## Vérification
21 pages en 200 et les 70 liens présents en ligne après purge ; les 13 pages cibles en 200 (aucune redirection). Contrôle du sens de chaque ancre avant publication.

## Retour arrière
Contenu d'origine sauvegardé (scratchpad de la session : stpages/backup-il/<id>.json), restaurable par l'API.

## Suivi
Rapport du lundi : position de « location sono marrakech », « location écran (led) marrakech » et « location matériel audiovisuel » sur 4 semaines. Aucun effet garanti.
