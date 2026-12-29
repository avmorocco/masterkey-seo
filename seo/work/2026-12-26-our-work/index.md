# Nouvelle page « Our Work » : grille et fiches projet (26/12/2026)

**État : EN LIGNE depuis le 26/12/2026 (vers 13 h 50 UTC), version 1.1.0.** Version 1.2.0 prête le 29/12, à installer par le propriétaire. Accord du propriétaire : « METTEZ TOUT EN LIGNE », puis « réglez les défauts ». Les fiches restent cachées de Google tant que le propriétaire n'a pas approuvé leur texte.

**Demande :** « Tout préparer ensemble » (grille et fiches projet) à partir de la maquette validée, puis « METTEZ TOUT EN LIGNE ».

**Autres documents :** [recherche et décisions](keyword-research.md) · [textes contrôlés](content-review.md)

## Ce qui est prêt

| Élément | Contenu |
|---|---|
| Grille `/our-work/` (1302) et `/fr/nos-realisations/` (1495) | Grande photo d'ouverture, filtres (tout, conférences, mariages, soirées privées), 23 projets en rangées de même hauteur, bandeau Vogue India, liens vers les services, appel au devis |
| 23 projets, soit 46 fiches FR et EN | Titre, lieu et année, une phrase, prestations liées aux pages de services, toutes les photos (264), vidéo quand elle existe, projet suivant |
| Extension WordPress `theme/masterkey-our-work/` | Tout le code, écrit avec les recommandations « Modern Web Guidance ». Aucune page, photo ni ligne du thème n'est modifiée |
| Réglages : Réalisations → Nouvelle page | Mode essai ou en ligne, ligne des noms de clients, case « Texte relu » par fiche |

Conservés : titres H1, titres et descriptions Google des deux grilles, adresses, et les six ancres déjà utilisées par des liens (`#mice`, `#weddings`, `#private-parties`, `#mice-fr`, `#mariages`, `#soirees-privees`).

Adresses des fiches : `/our-work/<projet>/` et `/fr/nos-realisations/<projet>/`.

### Différences avec la maquette
- Chaque fiche montre toutes ses photos, au lieu de 8.
- Les photos s'agrandissent dans la visionneuse actuelle du site.
- Les prestations mènent aux pages de services, et une ligne de services est ajoutée sous la grille.
- Couverture de Paradigms changée : le texte de l'écran était coupé sur téléphone.
- Réponse annoncée « sous un jour ouvré », comme sur le reste du site.

### Version 1.1.0 (26/12, après l'accord)
- **L'activation met tout en ligne** : les deux grilles et les 46 fiches. L'extension vérifie d'abord que les deux pages, les 23 projets par langue et la grande photo sont là. S'il manque quelque chose, elle reste en mode essai et dit ce qui manque.
- Ligne des noms de clients affichée : neuf noms déjà publics sur le site. Un bouton la masque.
- Menu du haut corrigé entre 1200 et 1299 px de large, sur toutes les pages (voir plus bas).
- Arrivée par un ancien lien (`/our-work/#weddings`) : la grille reste juste sous l'en-tête, même si sa hauteur change pendant le chargement.

### Version 1.2.0 (29/12, « Oui » à « Voulez-vous que je prépare la mise à jour qui allège ces 66 pages ? »)
- **Photo chargée pour rien retirée** : le thème demande la photo de bandeau (`mk-bg`) en priorité sur toute page qui a une photo mise en avant. Les 20 guides et les 46 fiches projet ne l'affichent pas : la demande y est retirée. Les pages de services l'affichent et la gardent.
- **Photo de partage durable** pour l'accueil, Nos réalisations et Actualités (FR et EN) : rangée une seule fois dans le champ de Yoast, sauf si une photo y est déjà choisie. Elle résiste aux modifications de la page et reste modifiable : Yoast SEO → Apparence sur les réseaux sociaux.
- Champ `mk_partage` (pages et guides) pour changer cette photo à la demande du propriétaire, sans nouvelle version. Invisible du public, réservé aux comptes qui peuvent modifier la page.
- **Menu du haut** : il passait sous le logo pour une fenêtre de 1200 à 1203 px avec la barre de défilement visible.

Code : `inc/site.php`, une ligne dans `inc/data.php`, une règle dans `masterkey-our-work.php`.

| Essai sur la copie locale | Résultat |
|---|---|
| Remplacement de la 1.1.0 par l'écran de WordPress | mode en ligne, noms de clients et cases « Texte relu » conservés, aucune erreur PHP |
| 71 pages comparées avant et après, ligne par ligne | photo en trop retirée des 5 guides et 46 fiches ; règle du menu ajoutée ; rien d'autre ne change |
| Photo de partage après modification du texte, du titre, ou à la main dans l'éditeur | toujours la bonne, sur les 6 pages |
| Photo déjà choisie dans Yoast, désactivation, installation neuve, Yoast désactivé | conforme |
| Champ `mk_partage` sans code, ou avec un mauvais numéro | refusé (401, 400) |
| Menu de 1185 à 1330 px, barre visible ou non, sur /fr/ et /fr/contact/ (vrai site, règle ajoutée dans le navigateur) | 4 largeurs en défaut avant, 0 après |
| Filtres, photos agrandies, anciens liens, ordinateur et téléphone | 40 contrôles, 0 échec |

Gain mesuré sur le vrai site, téléphone en 4G lente, 3 lectures par cas (valeur du milieu) :

| Page | Photo en trop | Photo principale affichée, avant | après |
|---|---|---|---|
| Fiche MLA Convention (FR) | 32 Ko | 1,57 s | 1,39 s |
| Guide des prix (EN) | 67 Ko | 2,74 s | 1,91 s |
| Guide conférence (FR) | 58 Ko | 3,60 s | 3,24 s |

**Après l'installation :** `python3 -I controle-1-2.py` (1 minute), puis `controle-1-2.py complet` (6 minutes). Le 29/12, avant l'installation, le contrôle court trouve bien 10 pages en trop sur 10 guides et fiches lus. Mettre ensuite à jour la ligne « Image de partage » de CLAUDE.md : relancer `partage.py` ne sera plus nécessaire.

**Retour arrière :** réinstaller la 1.1.0 (`git archive 837638f theme/masterkey-our-work`). Les photos de partage restent dans Yoast.

## Installation

Faite le 26/12 depuis l'administration WordPress. Pour installer une prochaine version :

1. Extensions → Ajouter → Téléverser une extension → `masterkey-our-work.zip` → Installer maintenant.
2. « Activer l'extension » : la nouvelle page est en ligne en français et en anglais. Le cache LiteSpeed est vidé automatiquement et les réglages s'ouvrent.
3. Si une version est déjà installée : cliquer sur le bouton « Remplacer… ». Ne pas désactiver ni supprimer l'ancienne : la désactivation remet l'ancienne page.
4. Cocher « Texte relu » pour les fiches à montrer à Google. Sans cette case, une fiche est visible par les visiteurs mais pas par Google.

Refaire le ZIP depuis le dossier `theme/` :

```bash
zip -qrX masterkey-our-work.zip masterkey-our-work
```

## Retour arrière
- Bouton « Remettre l'ancienne page » au même endroit, ou désactiver l'extension. Effet immédiat, l'ancienne page n'a jamais été touchée.
- Les fiches redeviennent alors introuvables (404), comme avant. Si Google en a déjà indexé, elles sortiront de l'index d'elles-mêmes.

## Contrôles en ligne (26/12, après l'activation)

| Contrôle | Résultat |
|---|---|
| 2 grilles et 46 fiches : ouverture, photos (528), un seul H1, langue, liens FR-EN, fiches en noindex et hors sitemap | 0 problème |
| Titres, descriptions Google et H1 des deux grilles | inchangés |
| Navigateur, ordinateur 1440 px et téléphone 390 px, FR et EN : filtres, photos, photo agrandie, anciens liens, erreurs de script, fichiers manquants | 40 contrôles, 0 échec |
| Menu du haut sur /, /fr/ et /fr/contact/, 8 largeurs de 1200 à 1440 px | jamais sur le logo |
| Bouton vidéo de deux fiches (MLA, Dell Innovate), ordinateur et téléphone : le bon lecteur s'ouvre, rien n'est chargé depuis YouTube avant le clic | conforme |
| Stabilité de la mise en page (CLS) sur le vrai site, page défilée en entier | 0 sur téléphone, 0,0008 sur ordinateur |
| Contrôle général du site (`migration/verify_launch.py`, rapport `seo/reports/verif-2026-12-26.md`) | 0 échec |
| Devis en étapes, WhatsApp, téléphone et bannière cookies | présents |
| 66 pages du site, 7 largeurs de 320 à 1440 px : défilement de côté, scripts, fichiers manquants | un défaut sur / et /fr/, corrigé (voir plus bas) |

## Contrôles avant la mise en ligne (copie locale)

| Contrôle | Résultat |
|---|---|
| 46 fiches et 2 grilles : ouverture, photos, titres, descriptions, un seul H1, liens FR-EN | 0 problème |
| Comportement : filtres, ancres, bouton Retour, photos agrandies, vidéo, 8 largeurs d'écran, sans JavaScript | 40 contrôles, 0 échec |
| Avec LiteSpeed Cache réglé comme sur le site (styles fusionnés, scripts compressés et différés, photos différées) | mêmes 40 contrôles, 0 échec ; place, taille et style des éléments identiques à 4 largeurs (seule l'écriture d'une couleur transparente du menu change) |
| ZIP 1.1.0 : première installation, remplacement de la 1.0.0, page manquante, retour à l'ancienne page, désactivation | 19 contrôles, 0 échec |
| Menu du haut, 14 largeurs de 1185 à 1440 px, FR et EN | jamais sur le logo, aucun défilement de côté |
| Visiteurs en mode essai, comparés au site sans l'extension | Toutes les vraies pages sont identiques. Sur 17 adresses, trois adresses techniques diffèrent : `/?realisation=…` (404 au lieu de l'accueil), `/our-work/embed/` et une page de flux déjà en 404 |
| Google : grilles indexables, fiches en noindex et hors sitemap tant que « Texte relu » n'est pas coché | conforme |
| Accessibilité (axe), 5 pages types à 390 et 1440 px | 0 problème |
| Texte blanc sur photo : 280 textes mesurés, FR et EN | tous au-dessus du seuil |
| Stabilité de la mise en page (CLS) | 0,0023 au plus (bon jusqu'à 0,1) |
| 28 pages de services liées, sur le site en ligne | toutes en 200 |

Poids des photos : 1 174 Ko au premier écran sur téléphone, 1 908 Ko pour toute la grille. L'ancienne page n'en charge que 463 Ko au premier écran : la nouvelle page **n'est pas plus légère** au départ. Son code HTML l'est (70 Ko contre 366 Ko).

**Limite :** la copie locale utilise ACF gratuit au lieu d'ACF Pro, LiteSpeed Cache 7.9.4 au lieu de 7.9.3, un thème reconstitué à partir des pages publiques, et n'a pas Complianz. Le vrai site a donc été contrôlé juste après l'activation.

## Défaut du menu trouvé sur le site actuel (corrigé dans la version 1.1.0)
Sur toutes les pages, l'en-tête a deux défauts à certaines largeurs d'écran, mesurés le 26/12 sur /fr/nos-realisations/ :
- de 1200 à 1249 px, le menu français passe sur le logo (59 px) ;
- de 1250 à 1273 px, la page défile de côté (1 à 12 px).

La correction est un petit style ajouté par l'extension quand la nouvelle page est en ligne. Elle disparaît si l'ancienne page est remise.

## Autres défauts corrigés le 26/12 (« réglez les défauts »)
| Page | Défaut | Correction | Retour arrière |
|---|---|---|---|
| / et /fr/ | De 994 à 1200 px de large, le carrousel d'articles dépassait de 5 à 20 px et la page défilait de côté | Règle ajoutée à la fin de `assets/css/main.min.css` du thème, entre les repères MK-CARROUSEL-ARTICLES (source : `theme/masterkey/mk-carrousel-articles.css`) | Supprimer le bloc, vider le cache LiteSpeed |
| /corporate-event/ (1531) | « the “The Golden Globe Awards” gala dinner » (article en double) | « “The Golden Globe Awards”, the gala dinner » | Remettre l'ancienne phrase |

## Contrôle trois jours après (29/12)
Le propriétaire garde la page comme elle est (« Garder comme ça »). 14 pages relues (2 grilles, 10 fiches, /fr/, /corporate-event/) : toutes en 200, 23 projets par grille. Menu mesuré au navigateur sur /, /fr/ et /fr/contact/, 8 largeurs : jamais sur le logo, aucun défilement de côté. Réponse du serveur : 1,0 à 1,6 s sur 10 mesures, après une première réponse isolée à 10,8 s qui ne s'est pas reproduite. Les 10 fiches relues sont encore en noindex : « Texte relu » n'est pas coché.

## À faire ensuite
- Ouvrir à Google les fiches dont le propriétaire a approuvé le texte (case « Texte relu »). À proposer d'abord : Dell Innovate with Data, MLA Convention, Big Dogs, Oil & Gas Summit, Rhea & Guntash.
- Pour refaire les contrôles : `controle-en-ligne.py` (titres, photos, Google, menu) et `controle-navigateur.js` (filtres, photos agrandies, téléphone et ordinateur).
- Mesurer après 4 à 6 semaines : impressions de /our-work/ et des fiches approuvées, et position des pages de services (elles ne doivent pas baisser).
