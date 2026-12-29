# Vidéo « 10 éléments SEO que l'IA oublie » : contrôle du site (29/12/2026)

Question du propriétaire : ce que montre cette vidéo est-il déjà sur le site ? La vidéo annonce 10 éléments et n'en montre que 9.

**Réponse : oui, les 9 sont en place.** Contrôle en lecture seule. 114 pages publiques lues le 29/12/2026 : 68 ouvertes à Google et 46 fiches projet fermées (case « Texte relu »).

| # | Élément | Résultat |
|---|---|---|
| 1 | Open Graph (image du lien) | Titre, texte et image sur les 114 pages. 54 images, toutes lues avec l'agent WhatsApp : 200, 384 Ko au plus, 640 px de large au moins. **Améliorée sur 6 pages le même jour, voir ci-dessous** |
| 2 | Favicon | Logo MK, 32 et 192 px, sur toutes les pages (`/favicon.ico` répond 404, sans effet : les pages déclarent l'icône) |
| 3 | Title | 114 titres différents, aucun vide, 65 signes au plus sur les pages ouvertes |
| 4 | Meta description | 114 textes différents, aucun vide (un seul à 161 signes : /fr/captation-video-streaming/) |
| 5 | Alt | 961 images : aucune sans attribut. 46 vides, exprès : vignette du lien « Projet suivant » |
| 6 | Sitemap | Les 68 pages ouvertes à Google y sont, aucune en trop, plan déclaré dans robots.txt |
| 7 | Canonical | Présente et égale à l'adresse sur les 68 pages. Absente des 46 fiches fermées : normal, Yoast la retire avec `noindex` |
| 8 | Redirection 301 | 28 anciennes adresses testées, 28 correctes |
| 9 | SSR (page déjà écrite) | WordPress envoie le texte complet. Avec les agents ChatGPT-User et OAI-SearchBot : 200, 1 411 mots sur /fr/. robots.txt n'interdit rien |

Limites d'image de WhatsApp (moins de 600 Ko, 300 px de large au moins, rapport 4:1 au plus) : [documentation Meta](https://developers.facebook.com/documentation/business-messaging/whatsapp/link-previews/), lue dans un extrait de recherche. Le format WebP n'y est pas cité, les sources se contredisent pour LinkedIn : les nouvelles images sont donc en JPEG.

## Image de partage de 6 pages (en ligne depuis le 29/12/2026, 19 h 10 UTC)
Accord : « Oui », à la question « Voulez-vous que je mette ces trois nouvelles photos de partage en ligne ? ».

Avant : / et /fr/ partageaient une photo en hauteur, coupée sur les logos des partenaires du client. Les quatre autres pages partageaient la photo par défaut du site, floue.

| Pages | Numéros | Nouvelle image (1200 × 630, JPEG, logo en bas à gauche) |
|---|---|---|
| / et /fr/ | 541, 923 | n° 2833, [accueil](images/master-key-audiovisual-partage-accueil.jpg) (M&I Global Fest 2024), 136 Ko |
| /our-work/ et /fr/nos-realisations/ | 1302, 1495 | n° 2832, [réalisations](images/master-key-audiovisual-partage-realisations.jpg) (Dell Innovate with Data), 141 Ko |
| /blog/ et /fr/actualites/ | 861, 1052 | n° 2831, [actualités](images/master-key-audiovisual-partage-actualites.jpg) (régie vidéo, Symposium Entendre), 144 Ko |

**Contrôles :** pages relues avec l'agent WhatsApp, 200 et bonne image avec ses dimensions. HTML comparé avant et après : seules les balises `og:image` et la date de modification changent. Textes et réglages des pages identiques.

**Méthode :** `python3 -I partage.py <dossier de sauvegarde> <numéros de page>`. La photo ne doit pas rester en photo mise en avant : le thème la précharge alors à chaque visite (`mk-bg/<numéro>-<largeur>.webp`) et l'affiche en bandeau sur les pages qui en ont un (/about-us/, /av-hire/, /contact-us/). Le script la pose, fait relire la page par Yoast, puis la retire, dans une seule demande.

**Limite :** toute modification ultérieure d'une de ces six pages remet l'ancienne image. Relancer alors le script. Retour arrière : `--retirer`.

## Trouvé au passage : une photo chargée pour rien sur 66 pages
Le thème précharge la photo de bandeau `mk-bg` en priorité haute sur toutes les pages qui ont une photo mise en avant. Sur 36 pages elle est affichée. Sur les 20 guides et les 46 fiches projet, elle est téléchargée sans être affichée : 39 à 114 Ko sur téléphone (74 Ko en médiane sur 6 photos mesurées), 144 Ko sur ordinateur pour le guide des prix. Ce code n'est pas dans ce dépôt.

**Mise à jour prête le 29/12 :** extension `masterkey-our-work` 1.2.0, à installer par le propriétaire. Essais et gain mesuré : [notes de l'extension](../2026-12-26-our-work/index.md). Contenu :
1. ne plus précharger cette photo quand la page ne l'affiche pas ;
2. enregistrer l'image de partage de façon durable, sans relancer le script ;
3. `flex-wrap:nowrap` sur `mkow-entete` (déjà prévu).
