# Guide « Prix d'une location audiovisuelle à Marrakech » (29/12/2026)

**Statut : en ligne depuis le 29/12/2026, en français et en anglais.**

- Textes FR et EN (source unique) : [content/articles-2026-12-29-prix.js](../../../content/articles-2026-12-29-prix.js)
- Aperçu privé (style réel du site, français et anglais) : lien donné au propriétaire dans la conversation
- Recherche (demande, résultats de Google, doublons) : [keyword-research.md](keyword-research.md)
- Contrôle des faits, liens, questions : [content-review.md](content-review.md)
- Image à la une : `guide-prix-regie-video-symposium-entendre-marrakech.webp` (1600 × 900, 164 Ko)

| | Français | Anglais |
|---|---|---|
| Adresse | /fr/prix-location-audiovisuelle-marrakech/ | /av-hire-cost-marrakech/ |
| Titre de la page | Prix d'une location audiovisuelle à Marrakech : 8 facteurs qui font varier votre devis | AV Hire Cost in Marrakech: 8 Factors That Change Your Quote |
| Titre Google | Prix d'une location audiovisuelle à Marrakech : 8 facteurs (58) | AV Hire Cost in Marrakech: 8 Factors Behind Your Quote (54) |
| Description Google | 152 caractères | 150 caractères |
| Longueur | 1 325 mots | 1 273 mots |

Aucun prix n'est affiché : la règle « sur devis uniquement » ne change pas.

## Mise en ligne (29/12/2026, 12 h 45 UTC)
Accord : « Tout mettre en ligne ». Faite avec l'accès de Claude ([seo/work/2026-12-29-acces-claude/](../2026-12-29-acces-claude/index.md)) :
`python3 -I publier.py https://www.masterkey.ma <dossier de sauvegarde> <copie locale de WordPress>`. Le script peut être relancé, ce qui est fait n'est pas refait.

| Élément | Résultat |
|---|---|
| Article français | n° 2822, https://www.masterkey.ma/fr/prix-location-audiovisuelle-marrakech/ |
| Article anglais | n° 2821, https://www.masterkey.ma/av-hire-cost-marrakech/ |
| Photo à la une | n° 2820, textes alternatifs FR et EN |
| Liens entrants | 6 sur 6 |
| Phrases « Depuis 2016… » | corrigées sur /fr/location-av/ et /av-hire/ |

**Contrôles sur le vrai site :** 200, `index, follow`, canonical, hreflang FR/EN, titre et description Google, un seul H1, plan du site, première place dans /fr/actualites/ et /blog/, 4 photos et tableau affichés, bouton vers le devis, 390 et 1440 px sans débordement ni erreur. Les six pages comparées à leur version du matin : aucune autre différence. Devis en étapes intact en français et en anglais, sur ordinateur et téléphone. Aucun formulaire envoyé.

L'extension `theme/masterkey-guide-prix/` était la solution de secours : **jamais installée sur le site**. Son code sert au script (`remplacer.php`) et au retour arrière.

## Retour arrière
Passer les articles 2821 et 2822 en brouillon, puis remettre les huit phrases : `mkgp_replace($contenu, $ancienne, $nouvelle, true)` avec les phrases de `theme/masterkey-guide-prix/inc/textes.php`, ou les révisions WordPress des six pages.

## Mesure
Du 26/01 au 23/02/2027 (4 à 8 semaines après la mise en ligne) : impressions et clics des deux adresses, requêtes prix / coût / tarif / devis, arrivées sur le formulaire depuis le guide. Vérifier aussi que /fr/location-av/ et /av-hire/ ne reculent pas.
