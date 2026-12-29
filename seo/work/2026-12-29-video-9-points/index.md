# Vidéo « 10 éléments SEO que l'IA oublie » : contrôle du site (29/12/2026)

Question du propriétaire : ce que montre cette vidéo est-il déjà sur le site ? La vidéo annonce 10 éléments et n'en montre que 9.

**Réponse : oui, les 9 sont en place.** Lecture seule, rien n'a été modifié. 114 pages publiques lues le 29/12/2026 : 68 ouvertes à Google et 46 fiches projet fermées (case « Texte relu »).

| # | Élément | Résultat |
|---|---|---|
| 1 | Open Graph (image du lien) | Titre, texte et image sur les 114 pages. 54 images, toutes lues avec l'agent WhatsApp : 200, 384 Ko au plus, 640 px de large au moins. **À améliorer sur 6 pages, voir ci-dessous** |
| 2 | Favicon | Logo MK, 32 et 192 px, sur toutes les pages (`/favicon.ico` répond 404, sans effet : les pages déclarent l'icône) |
| 3 | Title | 114 titres différents, aucun vide, 65 signes au plus sur les pages ouvertes |
| 4 | Meta description | 114 textes différents, aucun vide (un seul à 161 signes : /fr/captation-video-streaming/) |
| 5 | Alt | 961 images : aucune sans attribut. 46 vides, exprès : vignette du lien « Projet suivant » |
| 6 | Sitemap | Les 68 pages ouvertes à Google y sont, aucune en trop, plan déclaré dans robots.txt |
| 7 | Canonical | Présente et égale à l'adresse sur les 68 pages. Absente des 46 fiches fermées : normal, Yoast la retire avec `noindex` |
| 8 | Redirection 301 | 28 anciennes adresses testées, 28 correctes |
| 9 | SSR (page déjà écrite) | WordPress envoie le texte complet. Avec les agents ChatGPT-User et OAI-SearchBot : 200, 1 411 mots sur /fr/. robots.txt n'interdit rien |

Limites d'image de WhatsApp (moins de 600 Ko, 300 px de large au moins, rapport 4:1 au plus) : [documentation Meta](https://developers.facebook.com/documentation/business-messaging/whatsapp/link-previews/), lue dans un extrait de recherche. Le format WebP n'y est pas cité, les sources se contredisent pour LinkedIn : les nouvelles images sont donc en JPEG.

## Proposition : image de partage de 6 pages (accord à obtenir)
Aujourd'hui :
- **/ et /fr/** : photo en hauteur (1470 × 1800), prise par défaut dans le contenu. Au format large, elle est coupée sur les logos des partenaires du client, sans le logo Master Key.
- **/our-work/, /fr/nos-realisations/, /blog/, /fr/actualites/** : photo de partage par défaut du site, en hauteur et floue. Les 6 pages légales l'utilisent aussi, sans importance.

Images prêtes (1200 × 630, JPEG, 136 à 143 Ko, logo en bas à gauche), tirées de photos déjà en ligne :

| Pages | Numéros | Image |
|---|---|---|
| / et /fr/ | 541, 923 | [accueil](images/master-key-audiovisual-partage-accueil.jpg) (M&I Global Fest 2024) |
| /our-work/ et /fr/nos-realisations/ | 1302, 1495 | [réalisations](images/master-key-audiovisual-partage-realisations.jpg) (Dell Innovate with Data) |
| /blog/ et /fr/actualites/ | 861, 1052 | [actualités](images/master-key-audiovisual-partage-actualites.jpg) (régie vidéo, Symposium Entendre) |

Après accord, avec l'accès de Claude : envoyer les trois images avec leurs textes alternatifs FR et EN, puis remplir `featured_media` des six pages (vaut 0 aujourd'hui). Yoast prend cette photo pour le partage. Le thème ne l'affiche pas dans les pages déjà réglées ainsi (/about-us/, /av-hire/, /contact-us/). Comparer le HTML avant et après : seules les balises de partage et les données Yoast doivent changer. Retour arrière : `featured_media` à 0.
