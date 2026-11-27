# Étapes 9 à 12 : bloquées sans données Search Console (26/11/2026)

> **Mise à jour 26/11 :** export Performances reçu (sans onglets Requêtes ni Pays). Analyse : `search-console-2026-11-26.md`. Les pages DMC du tableau ci-dessous sont désormais redirigées (301).

`seo-autopilot` impose de ne jamais combler une donnée manquante par une supposition. Aucune donnée Search Console n'est disponible dans cette session : pas de connecteur, pas d'export fourni. Voici ce que chaque étape attend, et l'état honnête aujourd'hui.

| Étape | Ce qu'il faut | État |
|---|---|---|
| 9. Requêtes en positions 8–20 sans contenu dédié | Export « Requêtes » + export « Pages » (ou export croisé requête × page) | **Non réalisée**, aucune donnée |
| 10. Page 2 → page 1 sur une requête commerciale vérifiée | Une requête **vérifiée** en position 8–20 (vient de l'étape 9) | **Non réalisée**. Je ne choisirai pas une requête au hasard |
| 11. Améliorer le taux de clic | Impressions, clics, CTR et position par page et par requête | **Non réalisée** |
| 12. Pages indexées | Rapport « Pages » (indexation) ou inspection d'URL | **Non vérifiée** pour toutes les pages (tableau ci-dessous) |

## Étape 12 : état par page de prestation
Toutes les pages ci-dessous sont **techniquement indexables** (contrôle du 26/11, 21 h 30 : 200, `index, follow`, canonical vers elles-mêmes, présentes dans le sitemap Yoast). Leur indexation par Google reste **non vérifiée**.

| Page EN | Page FR | Indexation Google |
|---|---|---|
| /av-hire/ | /fr/location-av/ | non vérifiée |
| /audiovisual/ | /fr/installation-audiovisuelle/ | non vérifiée |
| /sound-hire/ | /fr/location-de-systemes-sonores-et-de-micros/ | non vérifiée |
| /lighting-rental/ | /fr/eclairage-evenementiel/ | non vérifiée |
| /wall-led-screens-rental/ | /fr/location-decrans-led-muraux/ | non vérifiée |
| /stage-rental/ | /fr/location-de-scene/ | non vérifiée |
| /back-line-rental/ | /fr/location-de-backline/ | non vérifiée |
| /electrical-distribution-and-generators-hire-services/ | /fr/services-de-location-de-distribution-electrique-et-de-generateurs/ | non vérifiée |
| /technical-event-production/ | /fr/production-technique/ | non vérifiée |
| /conference-production/ | /fr/conferences/ | non vérifiée |
| /corporate-event/ | /fr/corporate/ | non vérifiée |
| /wedding/ | /fr/mariages/ | non vérifiée |
| /dmc-marrakech/ | /fr/dmc-marrakech-maroc/ | non vérifiée |

Contexte : le site a été lancé le 26/11 et `sitemap_index.xml` a été renvoyé le 26/11 (dernière lecture par Google : 12 pages découvertes, sans doute avant la suppression des anciens fichiers). Les pages nouvelles ou déplacées (AV Hire, Location AV, DMC ×2, services de l'ex-préprod) ont donc de bonnes chances de ne pas encore être indexées. C'est normal à J+0, et cela se vérifie sous 1 à 2 semaines.

## Comment me donner les données (5 minutes)
1. Search Console → propriété `https://www.masterkey.ma/` → **Performances** → Résultats de recherche → période **3 derniers mois** (puis **12 mois**) → **Exporter** → CSV ou Google Sheets. L'export contient les onglets Requêtes, Pages, Pays, Appareils.
2. **Indexation → Pages** → Exporter (liste des pages indexées et non indexées, avec la raison).
3. Déposez les fichiers dans la conversation. Je relance les étapes 9 à 12 avec des chiffres sourcés.

Alternative durable : connecter Search Console à cette session (connecteur ou accès à l'API). Je peux vous indiquer la marche à suivre.

**Attention aux chiffres « avant / après » :** les données des 3 derniers mois portent surtout sur l'**ancien site** (URL différentes pour 17 pages). Les comparaisons devront se faire par URL de destination, en tenant compte des redirections du 26/11.
