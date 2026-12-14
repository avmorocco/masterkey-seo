# Devis en étapes (14/12/2026) : **prêt, pas encore en ligne**

Idée : reel Instagram de Clic Droit (13/12/2026), « Supprime ta page contact : une question à la fois ». Remplacer le formulaire long par des questions courtes à réponse en un clic, et ne demander les coordonnées qu'à la fin. On réduit ainsi les abandons en cours de saisie.

## Parcours (FR ; EN équivalent)
1. De quoi avez-vous besoin ? Sonorisation · Écran LED · Éclairage · Scène et structures · Traduction simultanée · Captation et streaming · Production technique complète · Autre
2. Quel type d'événement ? Conférence ou séminaire · Congrès · Mariage · Dîner de gala ou soirée · Concert ou festival · Autre
3. C'est pour quand ? Moins d'un mois · 1 à 3 mois · Plus de 3 mois · Date pas encore fixée
4. Combien d'invités ? Moins de 100 · 100 à 300 · 300 à 1 000 · Plus de 1 000 · Je ne sais pas encore
5. Où ? Marrakech · Agadir ou Taghazout · Casablanca · Rabat · Autre ville
6. Dernière étape : nom, téléphone, e-mail, demande pré-remplie (modifiable), case de consentement → Envoyer.
Après l'envoi : message de remerciement + bouton « Envoyer aussi ma demande sur WhatsApp » (même récapitulatif, +212 661 343 689).

Toutes les options correspondent à des prestations, zones et tailles confirmées dans `seo/context.md`.

## Fonctionnement technique
- `theme/masterkey/mk-devis-etapes.js` + `.css` se placent **par-dessus** les formulaires CF7 **876 (EN)** et **1044 (FR)**, sans les modifier. Les réponses remplissent les champs existants « objet » (valeur autorisée par CF7 : Location d'AV, Production d'événements, Traduction simultanée, Congrès) et « message » (récapitulatif).
- Rien ne change pour l'e-mail reçu, l'anti-spam WP Armour, ni l'événement GTM `gtm4wp.contactForm7MailSent` → GA4 `generate_lead`. Le script envoie en plus `mk_devis_etape` dans le dataLayer (étape et réponse), pour mesurer à quelle étape les visiteurs abandonnent si on crée un déclencheur dans GTM.
- Sans JavaScript, ou sur un autre formulaire, l'ancien formulaire reste affiché.
- Couleurs basées sur `currentColor` : le formulaire s'adapte au fond foncé de la section.

## Test (14/12, copie locale de /fr/contact/ et /contact-us/, envoi intercepté : aucun e-mail envoyé)
Ordinateur et mobile (390 px), FR et EN : les 5 questions, le bouton Retour, la dernière étape, l'envoi (objet et message bien transmis) et l'écran après l'envoi. Aucune erreur JavaScript. Captures : `etape-1-desktop.png`, `derniere-etape-mobile.png`, `apres-envoi-mobile.png`.

## Mise en ligne (accès à l'administration WordPress requis)
1. Thème masterkey : `assets/js/mk-devis-etapes.js`, `assets/css/mk-devis-etapes.css`, `inc/inc-devis-etapes.php`.
2. `functions.php` : `require get_template_directory() . '/inc/inc-devis-etapes.php';`
3. Vider le cache LiteSpeed, puis tester sur /fr/contact/ avec un vrai envoi (e-mail reçu + `generate_lead` dans GA4 en temps réel).
Retour arrière : retirer la ligne de `functions.php`.

## Option à décider
Le reel ne demande que le téléphone à la fin. Aujourd'hui l'e-mail est **obligatoire** dans CF7. Pour le rendre facultatif : CF7 876/1044, `[email* email]` → `[email email]`, et vérifier l'en-tête Reply-To de l'e-mail de notification.
