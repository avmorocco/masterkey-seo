# Journal des modifications de contenu : www.masterkey.ma (26/11/2026, 20 h 15–20 h 50 UTC)

**Statut :** appliqué et vérifié en ligne. Décisions validées par le propriétaire : lieux citables, **11 ans** d'expérience, **pas** de certification Crestron, réponse **sous 1 jour**.
**Fait par :** Claude, en tant que `adminer@MasterKey`, via l'API REST de WordPress et l'éditeur. **Retour arrière :** contenus d'origine dans `raw/content-edits-2026-11-26/` (`*.raw.html`) et valeurs Yoast d'origine dans `yoast-before.json`. Les révisions WordPress sont aussi disponibles.

| Décision | Pages | Changement | Vérifié |
|---|---|---|---|
| C2 | Article « Why Master Key… » (1824) et sa version FR (1825) | Phrase « certified Crestron integrator » supprimée. Phrase sur les « témoignages » inexistants remplacée par « …the events we deliver for hotels, event agencies, DMCs and wedding planners across Morocco ». « MasterKey Solutions » retiré | ✅ plus de Crestron, de témoignages ni de MasterKey Solutions |
| Faits | DMC EN (1841) / FR (1845) | « over 20 years » → **11 years** (×2 par langue) | ✅ |
| C3 | 6 guides EN/FR (1734–1739) | Paragraphe final avec un lien vers la page de service correspondante | ✅ liens présents |
| C3 | `/audiovisual/` (1254), `/fr/installation-audiovisuelle/` (1334) | Bloc « Only need equipment? » → `/av-hire/`, et « Besoin seulement du matériel ? » → `/fr/location-av/` | ✅ |
| C5 | `/contact-us/` (865), `/fr/contact/` (1045) | Bloc « How to get a quote quickly » / « Obtenir un devis rapidement » (infos à envoyer, zone d'intervention, **réponse sous un jour**). L'adresse n'est pas modifiée (voir ci-dessous) | ✅ |
| C6 | 7 titres SEO + 4 descriptions (1737, 1803, 1823, 1824, 1825, 1838, 1841, 1843, 1845) | Textes de content-decisions.md, avec les lieux confirmés | ✅ titres de 43 à 59 car., descriptions de 155 à 165 car. |
| C7 | H1 de 1803, 1543, 1539, 1535, 1531, 1525 | « Conferences » → « Conference Technical Production in Marrakech », etc. (titres SEO Yoast inchangés) | ✅ |
| C8 | Yoast → Représentation du site | Nom « Master Key Audiovisual » + Facebook, Instagram, LinkedIn (logo conservé). Slogan inchangé | ✅ schéma Organization mis à jour |
| C9 | `/terms-of-service/` (1033), `/fr/conditions-dutilisation/` (1036) | `noindex, follow` (pages vides) | ✅ |

## Non fait (en attente)
- **C1** (6 articles de 2020 qui reprennent d'autres sociétés) : retrait et redirection vers DMC, à valider par le propriétaire (vérifier d'abord le trafic dans Search Console).
- **C4** (Réalisations) : en attente des projets et des autorisations du propriétaire.
- **Adresse incohérente :** la page Contact (EN/FR) indique « 2 arset bata, imm kerni Marrakech », alors que le pied de page de toutes les pages indique « 35, Avenue Mly Abdellah, 40000 Marrakech ». À trancher par le propriétaire.
- **Redirection `http://` en 2 sauts** (re-test à 20 h 47 UTC) : réglage du serveur LiteSpeed/Webuzo qui redirige vers le domaine sans `www`. Faible impact.
