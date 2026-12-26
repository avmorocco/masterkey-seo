# Nouvelle page « Our Work » : grille et fiches projet (26/12/2026)

**État (26/12) : accord de mise en ligne donné par le propriétaire (« METTEZ TOUT EN LIGNE »). La version 1.1.0 est prête et testée, le site n'est pas encore modifié.** Reste l'envoi du ZIP dans WordPress, que seul le propriétaire peut faire (voir Installation).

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

## Installation (par le propriétaire)

L'accès WordPress de Claude ne fonctionne pas (erreur 401), et l'envoi d'un ZIP n'est possible que depuis l'administration.

1. Extensions → Ajouter → Téléverser une extension → `masterkey-our-work.zip` → Installer maintenant.
2. « Activer l'extension » : la nouvelle page est en ligne en français et en anglais. Le cache LiteSpeed est vidé automatiquement et les réglages s'ouvrent.
3. Si la version 1.0.0 est déjà installée : « Remplacer l'actuelle par celle téléversée ». Elle passe en ligne à l'ouverture suivante de l'administration.
4. Cocher « Texte relu » pour les fiches à montrer à Google. Sans cette case, une fiche est visible par les visiteurs mais pas par Google.

Refaire le ZIP depuis le dossier `theme/` :

```bash
zip -qrX masterkey-our-work.zip masterkey-our-work
```

## Retour arrière
- Bouton « Remettre l'ancienne page » au même endroit, ou désactiver l'extension. Effet immédiat, l'ancienne page n'a jamais été touchée.
- Les fiches redeviennent alors introuvables (404), comme avant. Si Google en a déjà indexé, elles sortiront de l'index d'elles-mêmes.

## Contrôles (copie locale du site, 26/12)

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

**Limite :** la copie locale utilise ACF gratuit au lieu d'ACF Pro, LiteSpeed Cache 7.9.4 au lieu de 7.9.3, un thème reconstitué à partir des pages publiques, et n'a pas Complianz. Le vrai site doit donc être contrôlé juste après l'activation.

## Défaut du menu trouvé sur le site actuel (corrigé dans la version 1.1.0)
Sur toutes les pages, l'en-tête a deux défauts à certaines largeurs d'écran, mesurés le 26/12 sur /fr/nos-realisations/ :
- de 1200 à 1249 px, le menu français passe sur le logo (59 px) ;
- de 1250 à 1273 px, la page défile de côté (1 à 12 px).

La correction est un petit style ajouté par l'extension quand la nouvelle page est en ligne. Elle disparaît si l'ancienne page est remise.

## À faire après la mise en ligne
- Relire en ligne les 2 grilles et les 46 fiches : `controle-en-ligne.py` (titres, photos, Google, menu) et `controle-navigateur.js` (filtres, photos agrandies, téléphone et ordinateur), puis `migration/verify_launch.py`.
- Mesurer après 4 à 6 semaines : impressions de /our-work/ et des fiches approuvées, et position des pages de services (elles ne doivent pas baisser).
