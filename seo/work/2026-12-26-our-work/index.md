# Nouvelle page « Our Work » : grille et fiches projet (26/12/2026)

**État : prêt et testé hors ligne. Rien n'est en ligne.** Le site n'a pas été modifié. La mise en ligne attend l'accord écrit du propriétaire.

**Demande :** « Tout préparer ensemble » (grille et fiches projet), sans rien mettre en ligne, à partir de la maquette validée.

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

## Installation (par le propriétaire)

L'accès WordPress de Claude ne fonctionne pas (erreur 401), et l'envoi d'un ZIP n'est possible que depuis l'administration.

1. Extensions → Ajouter → Téléverser une extension → `masterkey-our-work.zip` → Installer → Activer.
2. L'extension démarre en **mode essai** : les visiteurs voient toujours l'ancienne page, l'administrateur connecté voit la nouvelle.
3. Regarder la page dans Réalisations → Nouvelle page.
4. Bouton « Mettre la nouvelle page en ligne ». Le cache LiteSpeed est vidé automatiquement.
5. Cocher « Texte relu » pour les fiches à montrer à Google.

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
| Installation du ZIP, activation, remplacement, désactivation | 0 échec |
| Visiteurs en mode essai, comparés au site sans l'extension | Toutes les vraies pages sont identiques. Sur 17 adresses, trois adresses techniques diffèrent : `/?realisation=…` (404 au lieu de l'accueil), `/our-work/embed/` et une page de flux déjà en 404 |
| Google : grilles indexables, fiches en noindex et hors sitemap tant que « Texte relu » n'est pas coché | conforme |
| Accessibilité (axe), 5 pages types à 390 et 1440 px | 0 problème |
| Texte blanc sur photo : 280 textes mesurés, FR et EN | tous au-dessus du seuil |
| Stabilité de la mise en page (CLS) | 0,0008 au plus |
| 28 pages de services liées, sur le site en ligne | toutes en 200 |

Poids des photos : 1 174 Ko au premier écran sur téléphone, 1 908 Ko pour toute la grille. L'ancienne page n'en charge que 463 Ko au premier écran : la nouvelle page **n'est pas plus légère** au départ. Son code HTML l'est (70 Ko contre 366 Ko).

**Limite :** la copie locale utilise ACF gratuit au lieu d'ACF Pro, un thème reconstitué à partir des pages publiques, et n'a ni LiteSpeed Cache ni Complianz. C'est la raison du mode essai : regarder la page sur le vrai site avant de la montrer.

## Défaut trouvé sur le site actuel (sans rapport avec la nouvelle page)
Sur toutes les pages, l'en-tête a deux défauts à certaines largeurs d'écran, mesurés le 26/12 sur /fr/nos-realisations/ :
- de 1200 à 1249 px, le menu français passe sur le logo (59 px) ;
- de 1250 à 1273 px, la page défile de côté (1 à 12 px).

Non corrigé : à proposer au propriétaire.

## À faire après la mise en ligne
- Relire en ligne les 2 grilles et les 46 fiches, puis lancer `migration/verify_launch.py`.
- Mesurer après 4 à 6 semaines : impressions de /our-work/ et des fiches approuvées, et position des pages de services (elles ne doivent pas baisser).
