# Contrôle des faits (seo-autopilot, Daily étape 2) : 26/11/2026

**Méthode :** il n'y a pas de dépôt, donc pas de commits à lire. Je compare les **faits modifiés ou confirmés aujourd'hui** (sources : `seo/context.md`, confirmations du propriétaire du 26/11) avec le contenu publié de **toutes** les pages et de tous les articles FR/EN, récupérés par l'API REST publique (`/wp/v2/pages` et `/wp/v2/posts`). Pages modifiées aujourd'hui : 24, toutes dans les journaux `content/journal-modifications-contenu.md` et `migration/journal-modifications-preprod.md`.

| Fait (source de la nouvelle information) | Ancienne information encore présente ? | Pages | Correction préparée |
|---|---|---|---|
| **11 ans d'expérience** (propriétaire, 26/11) | « 20 ans » : **0** occurrence | — | ✅ déjà corrigé |
| **Pas de certification Crestron** (propriétaire, 26/11) | **0** | — | ✅ |
| **Pas de témoignages publiés** | **0** | — | ✅ |
| Marque « Master Key Audiovisual » | « MasterKey Solutions » : **0** | — | ✅ |
| **Réponse sous un jour** (propriétaire, 26/11) | Aucune autre durée affichée | — | ✅ |
| Services réellement proposés (context §2) | « Enjoy Travel », location de voiture | `/gala-dinner-venue-marrakech/`, `/fr/lieu-pour-un-diner-de-gala-a-marrakech/` | Décision **C1** (retrait + 301 vers DMC) : **attend votre accord** |
| Adresse unique (**à confirmer**, context §8 Q1) | « 2 arset bata, imm kerni » sur les pages contact ; « 35, Avenue Mly Abdellah » dans le pied de page | `/contact-us/`, `/fr/contact/` + pied de page | Prête dès votre réponse : remplacer l'adresse perdante dans le bloc « Address » des pages contact, ou dans Site Options |
| Zones couvertes (**à confirmer**, context §8 Q2) | Casablanca (14 pages), Rabat (16), Tanger (12), Fès (9) | Pages de services corporate, conférences, mariages, production technique, éclairage, installation, accueil | Si vous ne couvrez **que** Marrakech et Agadir régulièrement : remplacer par « Marrakech, Agadir et partout au Maroc sur demande ». Liste exacte des pages dans `raw/audit-2026-11-26/` |
| Capacité (**à confirmer**, context §8 Q4) | « 100 à 10 000 participants » | `/about-us/`, `/fr/a-propos/` | À garder, à ajuster ou à retirer selon votre réponse |
| Couverture « monde entier » | « monde entier » sur l'article gala FR ; profil externe GigHeaven « Travels worldwide » | `/fr/lieu-pour-un-diner-de-gala-a-marrakech/` (disparaît avec C1) ; https://www.gigheaven.com/members/masterkey.html | Profil GigHeaven à aligner par vous (positionnement « mariages et événements privés », délai de réponse « 15 h ») |
