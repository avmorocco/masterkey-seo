# Accès de Claude à WordPress (demande du propriétaire, 29/12/2026)

**Statut : ouvert et vérifié le 29/12/2026.** Installé par le propriétaire, code enregistré dans l'environnement « masterkey-seo » : une autre session doit utiliser cet environnement pour avoir l'accès. L'extension doit rester active. Demande : « donne-moi les instructions pour faire une session Claude dans WordPress pour que tu puisses avoir accès ».

## Ce que c'est
Extension [theme/masterkey-acces-claude/](../../../theme/masterkey-acces-claude/) 1.0.0. Un bouton (Comptes → Accès Claude) crée un compte séparé, rôle **Éditeur**, et un code d'accès (mot de passe d'application de WordPress). Le propriétaire colle ce code dans le formulaire sécurisé de la session : il n'est jamais écrit dans la discussion ni dans ce dépôt.

| Le compte peut | Le compte ne peut pas |
|---|---|
| Lire et modifier pages, articles, réalisations, photos | Installer ou activer une extension |
| Titre et description Google (fonction de Yoast) | Toucher au thème et aux réglages |
| Relier une page à sa traduction (champ `mk_langue`, ajouté par l'extension) | Créer ou modifier un compte, ouvrir l'administration |

Règle inchangée : **rien n'est modifié en ligne sans accord écrit du propriétaire.**

## Utiliser l'accès
- Aucune clé à fournir : le réseau de la session l'ajoute aux demandes vers `https://www.masterkey.ma/wp-json/`. Une demande toutes les 2 à 3 secondes.
- Lire le texte exact d'une page : `GET /wp/v2/pages/<id>?context=edit`, champ `content.raw`. Le sauvegarder avant toute modification.
- Les pages de services rangent leurs textes dans les données des blocs ACF (JSON) : `<` s'y écrit `\u003c`. Voir `mkgp_replace` dans `theme/masterkey-guide-prix/inc/publier.php`.
- Titre et description Google, tous contenus : `POST /wp-abilities/v1/abilities/yoast-seo/update-post-seo-data/run`.
- Exemple complet : `seo/work/2026-12-29-guide-prix/publier.py`.
- Lectures protégées contrôlées le 29/12 : réponse `no-store, private`, jamais gardée en cache. **À recontrôler si l'hébergeur active LSCache** (LiteSpeed Cache → Cache → « Cache REST API »).

## Couper l'accès
Comptes → Accès Claude → « Fermer l'accès », ou désactiver l'extension. La supprimer enlève aussi le compte ; les contenus restent.

## Contrôle à distance
`/wp-json/mkac/v1/etat` répond : code créé, code reçu, code accepté. Le code voyage dans l'en-tête `X-Claude-Key`.

## Correction d'une explication précédente
Le refus `rest_not_logged_in` était attribué à l'hébergeur (migration/plan-migration.md, section 7). Vérifié sur la copie locale (WordPress 7.2) : un code faux ou d'un autre type donne exactement la même réponse. La cause n'est donc pas établie. L'en-tête à part règle les deux cas.

## Essais (copie locale)
Installation, création, copie du code, nouveau code (l'ancien ne marche plus), fermeture, désactivation, suppression ; 10 actions interdites refusées ; publication complète du guide des prix avec ce seul accès. Puis publication réelle du guide sur www.masterkey.ma le même jour.
