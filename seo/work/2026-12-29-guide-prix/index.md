# Guide « Prix d'une location audiovisuelle à Marrakech » (29/12/2026)

**Statut : accord de mise en ligne reçu le 29/12 (« Tout mettre en ligne »).** Mise en ligne prévue par l'accès de Claude ([seo/work/2026-12-29-acces-claude/](../2026-12-29-acces-claude/index.md)) avec `publier.py`. Solution de secours si l'accès ne marche pas : l'extension ci-dessous.

- Textes FR et EN (source unique) : [content/articles-2026-12-29-prix.js](../../../content/articles-2026-12-29-prix.js)
- Aperçu privé (style réel du site, français et anglais) : lien donné au propriétaire dans la conversation
- Recherche (demande, résultats de Google, doublons) : [keyword-research.md](keyword-research.md)
- Contrôle des faits, liens, questions : [content-review.md](content-review.md)
- Image à la une à envoyer : `guide-prix-regie-video-symposium-entendre-marrakech.webp` (1600 × 900, 164 Ko)

| | Français | Anglais |
|---|---|---|
| Adresse | /fr/prix-location-audiovisuelle-marrakech/ | /av-hire-cost-marrakech/ |
| Titre de la page | Prix d'une location audiovisuelle à Marrakech : 8 facteurs qui font varier votre devis | AV Hire Cost in Marrakech: 8 Factors That Change Your Quote |
| Titre Google | Prix d'une location audiovisuelle à Marrakech : 8 facteurs (58) | AV Hire Cost in Marrakech: 8 Factors Behind Your Quote (54) |
| Description Google | 152 caractères | 150 caractères |
| Longueur | 1 325 mots | 1 273 mots |

Aucun prix n'est affiché : la règle « sur devis uniquement » ne change pas.

## Mise en ligne par l'accès de Claude
`python3 -I publier.py https://www.masterkey.ma <dossier de sauvegarde> <copie locale de WordPress>` : photo, deux articles reliés, titres et descriptions Google, six liens, deux phrases. Les six pages sont sauvegardées avant. Le script peut être relancé, ce qui est fait n'est pas refait. Essayé en entier sur la copie locale.

## Solution de secours : l'extension `masterkey-guide-prix` 1.0.0
Code : [theme/masterkey-guide-prix/](../../../theme/masterkey-guide-prix/). ZIP : `node seo/work/2026-12-29-guide-prix/construire-extension.js <dossier>` (refait aussi `articles.json` depuis la source unique).

À l'activation, une seule fois :
1. photo à la une dans la médiathèque, avec ses textes alternatifs FR et EN ;
2. article EN et article FR : rubrique « Guides », même auteur que les autres guides, titre et description Yoast, reliés dans Polylang ;
3. six liens entrants et deux phrases corrigées (`inc/textes.php`). Une phrase n'est changée que si elle est présente une seule fois et si tout le reste de la page reste identique ;
4. cache LiteSpeed vidé, résultat affiché dans Outils → Guide des prix.

L'extension peut ensuite être supprimée : le guide, les liens et la photo restent.

Essais sur la copie locale (WordPress 7.2, Polylang, Yoast, textes réels des six pages) : 15 cas de remplacement, 12 situations (seconde activation, retour arrière, réinstallation, page modifiée entre-temps, adresse déjà prise, photo refusée), parcours complet dans un navigateur, suppression. Tout est passé.

À contrôler après l'activation : état public `/wp-json/mkgp/v1/etat`, réponse 200, `index`, canonical, hreflang, plan du site, photos, tableau et bouton, 390 et 1440 px, six liens, deux phrases. Ne pas envoyer le formulaire. Donner les liens au propriétaire et lui proposer de demander l'indexation des deux adresses.

## Retour arrière
Outils → Guide des prix → « Retirer le guide et remettre les pages comme avant » (il faut l'extension ; elle reconnaît le guide si elle est réinstallée). Sans elle : passer les deux articles en brouillon et reprendre les révisions des six pages.

## Mesure
4 à 8 semaines après la mise en ligne : impressions et clics des deux adresses, requêtes prix / coût / tarif / devis, arrivées sur le formulaire depuis le guide. Vérifier aussi que /fr/location-av/ et /av-hire/ ne reculent pas.
