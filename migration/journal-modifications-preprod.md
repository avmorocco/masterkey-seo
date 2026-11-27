# Journal des modifications : préprod www.masterkey.ma/preprod/

**Date :** 26/11/2026, 16 h 00–17 h 30 UTC
**Fait par :** Claude, connecté en tant que `adminer@MasterKey` (administrateur de la préprod) à la demande du propriétaire.
**Site actuel (racine) :** non touché. **Indexation :** non touchée (le `noindex` de préprod reste actif jusqu'au lancement). **Thème :** non touché. **Extensions :** une seule ajoutée, GTM4WP, à la demande du propriétaire (#10).

## Modifications

| # | Quoi | Détail | Vérification | Annulation |
|---|---|---|---|---|
| 1 | Page créée **AV Equipment Hire in Marrakech** | id 1838, `/preprod/av-hire/`, langue EN, modèle Service, image mise en avant reprise de « Wall LED screens rental », formulaire de contact 876 | 200, H1, 6 sections, formulaire affiché | Pages → Corbeille |
| 2 | Page créée **Location de matériel audiovisuel à Marrakech** | id 1843, `/preprod/fr/location-av/`, langue FR, traduction de 1838, formulaire 1044 | hreflang en↔fr OK | Pages → Corbeille |
| 3 | Page créée **DMC Marrakech** | id 1841, `/preprod/dmc-marrakech/`, EN, image reprise de « Corporate Event », formulaire 876 | 200, hreflang OK | Pages → Corbeille |
| 4 | Page créée **DMC Marrakech Maroc** | id 1845, `/preprod/fr/dmc-marrakech-maroc/`, FR, traduction de 1841, formulaire 1044 | 200, hreflang OK | Pages → Corbeille |
| 5 | Yoast : titre SEO + méta-description des 4 pages | via l'éditeur en masse de Yoast (textes de [pages-a-creer.md](pages-a-creer.md)) | `<title>` et description présents | Yoast → Éditeur en masse, ou la page |
| 6 | Yoast : **vérification Google Search Console** | Réglages → Connexions au site → Google = `lVsgz9DKXoCSMMv72Alcd9z8BJ7wsXNr9gN5iC20VTU` (même code que sur le site actuel) | balise `google-site-verification` présente dans le code de la préprod | vider le champ |
| 7 | Menu **Menu header** (EN) | ajout « AV equipment hire » en 1re position sous « AV Rentals » (élément 1850). Les éléments suivants sont décalés d'un rang, dans le même ordre | lien présent dans le menu | Apparence → Menus → retirer l'élément |
| 8 | Menu **Menu header FR** | ajout « Location de matériel AV » en 1re position sous « Location AV » (élément 1851) | idem | idem |
| 9 | Contenu des pages 1838 et 1843 | ajout d'une phrase avec un lien vers la page DMC (EN/FR) | lien présent, formulaire et Yoast conservés | Révisions de la page |
| 10 | **Extension GTM4WP 2.1.1** installée et activée, conteneur **`GTM-54GQG99`** | Réglages → Google Tag Manager : une ligne de conteneur. Placement du `<noscript>` laissé par défaut (pied de page) | `gtm.js` dans le `<head>` + `ns.html` présents sur la préprod | Extensions → désactiver puis supprimer GTM4WP |
| 11 | Menus : **DMC** au même niveau que « Event Production » | EN : élément 1854 → `/dmc-marrakech/` ; FR : élément 1855 → `/fr/dmc-marrakech-maroc/`, juste après « Production ». Les éléments suivants sont décalés d'un rang, dans le même ordre | visible dans l'en-tête EN et FR | Apparence → Menus → retirer l'élément |

Les liens internes des nouvelles pages pointent vers `https://www.masterkey.ma/preprod/...`, comme le reste de la préprod. Le remplacement d'URL de l'étape B3 les convertit au lancement.

## Reste à faire par le propriétaire
- **Contenu du conteneur GTM** (GA4, Hotjar, etc.) : à configurer dans Tag Manager après la mise en ligne (choix du propriétaire). L'ancien tag `UA-210764015-1` ne collecte plus rien depuis 2024.

## Pré-contrôle après ces modifications
`verify_launch.py --mode preprod` (26/11, environ 17 h 25 UTC) : **0 échec**. 58 pages en 200 avec hreflang, les 4 pages recréées présentes, vérification Search Console et GTM présentes. Rapport : [preprod-precheck.md](preprod-precheck.md).

## Sécurité
- Les mots de passe de `adminer@MasterKey` (identique au nom d'utilisateur, donc très faible) et de `Master@MG` ont été donnés dans la conversation. **Changez les deux**, et utilisez des mots de passe uniques.
- Un « mot de passe d'application » « Claude SEO » a été créé plus tôt. S'il n'est plus utile, révoquez-le (Utilisateurs → Profil).
