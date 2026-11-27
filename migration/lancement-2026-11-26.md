# Lancement du nouveau site : www.masterkey.ma (26/11/2026)

**Statut :** ✅ nouveau site en ligne et indexable. **3 actions de fichiers restent à faire dans Webuzo** (§4).
**Exécuté par :** Claude, avec l'accord explicite du propriétaire (« sauvegarde Webuzo faite, j'accepte, lance »).
**Méthode :** WPvivid Backup 0.9.140, migration automatique préprod → racine (base de données + fichiers WordPress, cœur 7.1.5 inclus).

## 1. Déroulé (heures UTC)

| Heure | Étape | Résultat |
|---|---|---|
| — | Sauvegarde complète du compte dans Webuzo | faite par le propriétaire |
| 16:32 | Export des abonnés newsletter (Email Subscribers) | 15 contacts « Main » + 2 « Test », dans `private/` (données personnelles, à garder privé) |
| 16:32–17:00 | Sauvegarde UpdraftPlus complète de l'ancien site | OK : base, extensions, thèmes, médias, autres |
| 17:00 | WPvivid installé sur les deux sites, clé de migration générée sur la racine | connexion vérifiée (« The connection is ok ») |
| 17:02 | Désactivés avant transfert : pare-feu AIOS et redirect-redirection (racine), LiteSpeed Cache (préprod) | conformément aux consignes de WPvivid |
| 17:04–17:59 | Transfert préprod → racine | 2 archives (230,6 Mo), une relance automatique, terminé |
| 18:08–18:25 | Restauration sur la racine | « Restore completed successfully » |
| 18:26 | Contrôle : pages en 200, aucune adresse `/preprod` restante, URL du site = `https://www.masterkey.ma` | OK |
| 18:28 | Réglages → Lecture : **« Demander aux moteurs de ne pas indexer » décoché**. Permaliens réenregistrés (`/%postname%/`). LiteSpeed Cache réactivé | `index, follow` + canonical vers la page elle-même |
| 18:31 | Extension Redirection activée : **16 redirections 301** ajoutées (groupe « Redirections »), plus une règle `^/preprod/(.*)$` → `/$1` | testées : un seul 301 vers la bonne cible |
| 18:33 | Groupe « Migration ancien site » du développeur (15 règles en `/preprod/…`) **désactivé**, sans être supprimé | évite des redirections vers d'anciennes adresses de préprod |
| 18:40 | Contrôle complet `verify_launch.py --mode live` | voir §2 |

## 2. Résultat du contrôle

| Bloc | Résultat |
|---|---|
| 58 pages (REST) | ✅ toutes en 200, `index, follow`, canonical vers elles-mêmes, hreflang, aucune trace de `/preprod` |
| 4 pages recréées (`/av-hire/`, `/fr/location-av/`, `/dmc-marrakech/`, `/fr/dmc-marrakech-maroc/`) | ✅ en ligne aux mêmes URL qu'avant (sans redirection) |
| 16 anciennes URL | ✅ un seul 301 vers la bonne page. Le rapport brut les marquait en échec parce que la redirection renvoie une adresse relative, ce qui est valide. Script corrigé |
| Search Console (balise de vérification) et GTM `GTM-54GQG99` | ✅ présents |
| robots.txt | ✅ généré par Yoast, aucun blocage, `Sitemap: …/sitemap_index.xml` |
| **Sitemaps** | ❌ `/sitemap.xml`, `/page-sitemap.xml`, `/post-sitemap.xml` sont **encore les fichiers AIOSEO de 2020**. Ils masquent les sitemaps Yoast (49 URL absentes) → §4.1 |
| `/preprod/` | ❌ le dossier existe encore et répond en 200 (`noindex`) → §4.2 |
| `http://` → `https://www.` | ❌ deux redirections au lieu d'une (règle serveur héritée) → §4.3 |

Rapport brut : [launch-verification.md](launch-verification.md).

## 3. Ce qui a changé pour vous
- **Connexion à l'administration :** `https://www.masterkey.ma/wp-login.php`, avec les comptes de l'ancienne préprod (`adminer@MasterKey`). `Master@MG` et l'adresse `/key-admin` n'existent plus.
- L'ancien site (Rank Math, journal d'activité, liste newsletter…) est remplacé. Les abonnés sont exportés dans `private/`.
- Extensions de migration encore actives : WPvivid. Vous pourrez la supprimer une fois le site validé (voir §5).

## 4. À faire dans Webuzo (gestionnaire de fichiers, dossier `public_html`)
1. **Supprimer** `sitemap.xml`, `page-sitemap.xml` et `post-sitemap.xml` (les fichiers AIOSEO de 2020), après une copie de sauvegarde si vous le souhaitez. **C'est le plus important** : sans ça, Google ne voit pas les nouvelles pages dans les sitemaps.
2. **Renommer** le dossier `preprod`, par exemple en `preprod-old-2026-11`. La règle déjà en place redirigera alors `/preprod/…` vers la racine. Vous le supprimerez définitivement plus tard.
3. *(facultatif)* En haut du `.htaccess` racine, ajouter la redirection directe en un seul saut vers `https://www.` (bloc « Single hop » de [htaccess-redirects.txt](htaccess-redirects.txt), les 3 lignes `RewriteCond`/`RewriteRule` du début uniquement).

Ensuite, je relance le contrôle complet.

## 5. Après
- **Search Console :** soumettre `https://www.masterkey.ma/sitemap_index.xml` (après le point 4.1). Inspecter et demander l'indexation de `/`, `/fr/`, `/av-hire/`, `/dmc-marrakech/`.
- **Tag Manager :** configurer GA4 (et Hotjar si besoin) dans le conteneur `GTM-54GQG99`.
- **Sécurité :**
  - changer le mot de passe de `adminer@MasterKey` : il est identique au nom d'utilisateur et visible dans la conversation ;
  - ajouter une protection de la connexion (2FA, limitation des tentatives), car le pare-feu AIOS de l'ancien site n'est plus là ;
  - révoquer le mot de passe d'application « Claude SEO » s'il existe.
- **Ménage (après quelques jours sans problème) :**
  - supprimer WPvivid et sa sauvegarde reçue (230 Mo dans `wp-content/wpvividbackups`) ;
  - garder la sauvegarde Webuzo au moins 3 mois.
- **Suivi :** 4 à 8 semaines dans Search Console (pages indexées, performances par page).

## Retour en arrière
Restaurer la sauvegarde Webuzo du 26/11, qui remet l'ancien site complet. La sauvegarde UpdraftPlus de l'ancien site du 26/11 16:32 peut avoir été écrasée par la migration, puisqu'elle était stockée dans `wp-content`.
