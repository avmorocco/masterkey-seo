# Audit en 10 points : masterkey.ma (27/11/2026)

État des lieux fait avant chaque action (pour éviter les doublons). Données réelles uniquement ; ce qui n'est pas confirmé reste une question.

## 2. robots.txt : trois familles de robots
Fichier actuel (Yoast) : `User-agent: *` / `Disallow:` (rien n'est bloqué) + `Sitemap: https://www.masterkey.ma/sitemap_index.xml`. Pages publiques, CSS, JS et images accessibles.

| Famille | Exemples | Rôle | Conséquence si on les bloque |
|---|---|---|---|
| Moteurs de recherche | Googlebot, Bingbot | Indexer le site dans Google et Bing | Le site disparaît des résultats : à ne jamais bloquer |
| Recherche IA (réponses en direct) | OAI-SearchBot et ChatGPT-User (ChatGPT), PerplexityBot, Claude-SearchBot, Claude-User | Lire une page au moment où un utilisateur pose une question, puis la citer | Master Key n'est plus cité quand un organisateur demande à ChatGPT ou Perplexity « prestataire audiovisuel Marrakech » |
| Entraînement IA | GPTBot, ClaudeBot, CCBot, Google-Extended (jeton de contrôle), Applebot-Extended, meta-externalagent, Bytespider | Collecter des textes pour entraîner de futurs modèles | Aucun effet sur Google ni sur Bing ; les futurs modèles connaîtront moins bien la marque |

**Recommandation : ne rien changer.** Pour un prestataire local qui cherche des contacts, être cité par les assistants IA est un canal d'acquisition, et le contenu du site n'a rien de confidentiel. Bloquer l'entraînement n'apporterait qu'une protection symbolique. Si vous préférez bloquer l'entraînement tout en gardant la recherche IA, il suffit d'ajouter des blocs `User-agent: GPTBot` / `Disallow: /` (idem pour ClaudeBot, CCBot, Google-Extended, Applebot-Extended, meta-externalagent, Bytespider). **Ce changement attend votre décision.**

**Point de vigilance :** la protection anti-robots de l'hébergeur (« One moment, please… ») s'est déclenchée plusieurs fois le 27/11 sur des requêtes rapprochées. Googlebot n'est pas bloqué (testé), mais il faut demander à Genious de mettre en liste blanche les robots de recherche vérifiés (Googlebot, Bingbot) et les robots de recherche IA.

## 3. Sitemap
Sitemap Yoast `sitemap_index.xml` (pages + articles) : 51 URL, toutes canoniques, en 200 et indexables (contrôle de 110 points le 27/11, 12 h 32 UTC). Les URL retirées (articles de 2020 et de tourisme, DMC) n'y figurent plus ; les nouvelles pages (traduction simultanée, captation et streaming, pages légales) y sont. Pas de second sitemap à créer.

## 4. Microsoft Clarity
Non installé (aucune balise `clarity.ms` dans le code). L'installation demande votre compte Microsoft : voir le guide plus bas. Elle se fera dans votre conteneur GTM-KH28W392, déclenchée après consentement (`cmplz_event_statistics`), pour rester conforme à la bannière.

## 6. Fiche Google Business Profile : améliorations préparées
Fiche existante (pas de doublon à créer), reliée au site le 27/11. Lecture de la fiche impossible depuis la session (Google bloqué) : vérification à faire par vous avec ce tableau.

| Champ | Valeur réelle à mettre |
|---|---|
| Nom | Master Key Audiovisual |
| Catégorie principale | Service de location de matériel audiovisuel (ou la plus proche proposée) |
| Catégories secondaires | Service de sonorisation · Société de production d'événements · Service de location d'éclairage pour événements · Service d'interprétation (si proposé par Google) |
| Adresse | 35, Avenue Mly Abdellah, 40000 Marrakech |
| Téléphone | +212 661 343 689 |
| Site web | https://www.masterkey.ma/ |
| Zone desservie | Marrakech, Casablanca, Rabat, Tanger, Agadir, Taghazout |
| Services | Sonorisation · Éclairage · Écrans LED · Scène et structures · Régie technique · Traduction simultanée · Captation vidéo et streaming · Groupes électrogènes · Backline · Pupitres, podiums et fauteuils de conférence |
| Lien d'avis | https://g.page/r/CU0ZYOIt_WW0EAE/review |

**Description (FR, 697 caractères, limite Google : 750) :**
> Master Key Audiovisual est un prestataire technique événementiel basé à Marrakech depuis 2016. Nous louons, installons et pilotons tout le matériel de vos événements : sonorisation, éclairage, écrans LED, scène et structures, régie technique, traduction simultanée, captation vidéo et streaming. Nous travaillons pour les entreprises, les agences événementielles, les organisateurs de conférences, les DMC et agences MICE, ainsi que les wedding planners et organisateurs de mariages haut de gamme. Interventions à Marrakech, Casablanca, Rabat, Tanger, Agadir, Taghazout et partout au Maroc, jusqu'à 10 000 invités. Nos techniciens sont présents sur place pendant tout l'événement. Devis sous 24 h.

**Photos :** 10 photos ou plus d'événements réels (scène, écrans LED, régie, équipe), le logo et une photo de couverture. Pas de photos de banque d'images.

## 8. Référencement local
- **Marrakech (priorité) :** chaque page de service porte déjà « service + Marrakech » dans son titre, son H1 et son texte (par exemple « Location Écran LED et Mur d'Images Marrakech | Master Key »).
- **Autres villes : pas de page créée.** Sans projet réel, ni lieu, ni contrainte locale propre à Casablanca, Rabat, Tanger, Agadir ou Taghazout, une page par ville ne serait qu'une copie où seul le nom change : c'est ce que Google traite comme des pages satellites. Les villes sont citées dans les pages de service, dans les données `LocalBusiness` (areaServed, Taghazout ajouté le 27/11) et sur la fiche Google.
- **Quand créer une page de ville :** dès que vous avez au moins 2 ou 3 événements réels dans la ville (lieu, type d'événement, photos, contraintes, par exemple les événements en plein air à Taghazout). Envoyez-moi ces éléments et je rédige une page distincte.
- **FR/EN :** chaque page existe dans les deux langues, reliée par hreflang (vérifié sur les nouvelles pages).

## 10. Avis et présence locale
| Plateforme | Pertinence | État vérifié le 27/11 | Action |
|---|---|---|---|
| Google Business Profile | Très forte (Google Maps, recherches locales) | Fiche existante, reliée au site, lien d'avis sur les pages Contact | Demander des avis aux clients récents |
| Facebook (masterkeyevent) | Moyenne (avis et recommandations) | Non consultable depuis la session | Vérifier l'adresse et le téléphone ; activer les avis |
| LinkedIn (master-key-audiovisual) | Forte en B2B (agences, entreprises) | Non consultable depuis la session | Adresse, site, services ; demander des recommandations aux clients agences |
| GigHeaven (fiche existante) | Moyenne (événements, mariages) | « Travel up to 12 500 miles », pas d'adresse ni de lien vers le site | Corriger la zone (Maroc), ajouter le site et le délai de devis |
| Kerix, Telecontact, Annuaire Gratuit Maroc | Faible à moyenne (annuaires marocains) | Lecture bloquée (protection des sites) | Créer ou corriger les fiches avec l'adresse unique |
| Procurement.ma | Moyenne (marchés d'entreprise) | Non inscrit | Profil fournisseur avec l'ICE |

**Message de demande d'avis (à envoyer vous-même, par WhatsApp ou e-mail, le lendemain de l'événement) :**

> FR : Bonjour [prénom], merci encore pour votre confiance pour [événement]. Si vous êtes satisfait de notre prestation, un avis Google nous aiderait beaucoup : https://g.page/r/CU0ZYOIt_WW0EAE/review — L'équipe Master Key

> EN: Hello [first name], thank you again for trusting us with [event]. If you were happy with our work, a short Google review would mean a lot to us: https://g.page/r/CU0ZYOIt_WW0EAE/review — The Master Key team

Règles : uniquement des clients réels, aucune contrepartie, pas d'avis rédigé à leur place, et une réponse à chaque avis.

## Guides pour les étapes qui demandent votre compte
### Google Search Console (points 1 et 3)
1. https://search.google.com/search-console → propriété `https://www.masterkey.ma/` (vérifiée par la balise Yoast, présente sur le site).
2. **Indexation → Pages** : notez les pages « Explorée, actuellement non indexée » ou en erreur et exportez la liste (Exporter).
3. **Sitemaps** : `sitemap_index.xml` doit être « Opération effectuée » ; sinon, soumettez-le à nouveau.
4. **Inspection d'URL** puis **Demander une indexation** pour : /fr/captation-video-streaming/, /video-capture-live-streaming/, /fr/traduction-simultanee/, /simultaneous-translation-equipment/, /fr/location-av/.
5. Déposez-moi l'export Indexation : je traite les erreurs signalées.

### Bing Webmaster Tools (point 5)
1. https://www.bing.com/webmasters → connexion avec votre compte Google.
2. Choisissez **Importer depuis Google Search Console** : le site est vérifié et le sitemap importé automatiquement.
3. Sinon : **Ajouter un site** → méthode « Balise HTML » → copiez le contenu `msvalidate.01` et envoyez-le-moi (ce n'est pas un mot de passe) ; je l'ajoute dans Yoast.
4. **Sitemaps** : vérifiez que `https://www.masterkey.ma/sitemap_index.xml` est soumis.

### Microsoft Clarity (point 4)
1. https://clarity.microsoft.com → connexion → **Nouveau projet** : nom « masterkey.ma », URL `https://www.masterkey.ma`.
2. Choisissez l'installation **Google Tag Manager** et connectez votre conteneur **GTM-KH28W392** ; ou copiez l'ID du projet (10 caractères) et envoyez-le-moi pour la procédure manuelle dans GTM.
3. Dans GTM, le déclencheur de la balise Clarity doit être l'événement `cmplz_event_statistics` (comme la balise GA4), puis **Envoyer → Publier**.
4. Je vérifie ensuite que Clarity ne se charge qu'après « Accepter », et qu'il n'est présent qu'une seule fois.
