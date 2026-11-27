# Brouillons juridiques : politique de confidentialité, conditions d'utilisation, cookies

**Statut (27/11/2026) : PUBLIÉ.** Versions en ligne : `content/legal/publie/` (fr-privacy, en-privacy, fr-terms, en-terms). Ce fichier reste le brouillon d’origine. IF non fourni (omis) ; pas de déclaration CNDP à ce jour (à faire sur cndp.ma, puis ajouter le numéro).
**Constats techniques utilisés :** formulaire Contact Form 7 (nom, téléphone, e-mail, objet, message, case de consentement) ; cookie de langue Polylang `pll_language` ; Google Tag Manager `GTM-54GQG99` (aucune balise GA4 confirmée à ce jour) ; liens sortants WhatsApp, Facebook, Instagram, LinkedIn ; anti-spam WP Armour (champs pièges, sans cookie publicitaire) ; hébergement Genious (Maroc).

---

## 1. Politique de confidentialité (FR) : remplace le modèle WordPress de `/fr/politique-de-confidentialite/`

**Responsable du traitement**
[Raison sociale], exploitant la marque Master Key Audiovisual, [forme juridique], 35, Avenue Mly Abdellah, 40000 Marrakech, Maroc. Contact : contact@masterkey.ma · +212 661 343 689.
Déclaration ou autorisation CNDP : [n° à compléter].

**Données collectées et finalités**
- **Formulaires de contact et de devis :** nom, téléphone, adresse e-mail, objet, message. Finalité : répondre à votre demande et établir un devis. Base : votre consentement (case à cocher) et les mesures précontractuelles prises à votre demande.
- **Mesure d'audience** (si elle est activée) : données de navigation pseudonymisées via Google Tag Manager / Google Analytics, **uniquement après votre accord** dans le bandeau cookies.
- Nous ne vendons pas vos données et ne les utilisons pas pour de la publicité ciblée.

**Destinataires :** l'équipe commerciale de Master Key ; notre hébergeur Genious Communications (Maroc) ; [prestataire de messagerie, si applicable] ; Google (mesure d'audience, uniquement si vous l'acceptez).

**Durée de conservation :** demandes de devis non suivies d'effet : 3 ans à compter du dernier contact. Clients : durée de la relation commerciale, plus les durées légales comptables et fiscales.

**Vos droits :** accès, rectification et opposition (loi 09-08). Pour les résidents de l'UE : également effacement, limitation, portabilité et retrait du consentement à tout moment. Écrivez à contact@masterkey.ma. Vous pouvez saisir la **CNDP** (Maroc) ou l'autorité de votre pays (par exemple la CNIL en France).

**Cookies**

| Cookie | Rôle | Durée | Consentement |
|---|---|---|---|
| `pll_language` | Mémoriser la langue (FR/EN) | 1 an | Non requis (fonctionnel) |
| Cookies Google Analytics (`_ga`, `_ga_*`) | Mesure d'audience | jusqu'à 13 mois | **Oui**, via le bandeau |

**Liens externes :** WhatsApp, Facebook, Instagram et LinkedIn appliquent leurs propres politiques une fois que vous cliquez.

**Mise à jour :** [date].

## 1 bis. Privacy Policy (EN) : replaces `/privacy-policy/`
*Same structure, translated:* data controller [legal name], Master Key Audiovisual, 35, Avenue Mly Abdellah, 40000 Marrakech · contact@masterkey.ma · CNDP filing [no.]. Data: name, phone, email, subject, message, to answer quote requests (consent and pre-contractual steps). Analytics only after consent. Recipients: Master Key team, host Genious Communications (Morocco), Google (analytics, if accepted). Retention: 3 years after last contact. Rights under Moroccan law 09-08 and, for EU residents, the GDPR (access, rectification, objection, erasure, restriction, portability, withdrawal of consent); complaints to the CNDP or your local authority. Cookies: `pll_language` (language, 1 year, functional); Google Analytics (`_ga`, up to 13 months, consent required).

---

## 2. Mentions légales et conditions d'utilisation (FR) : contenu de `/fr/conditions-dutilisation/` (aujourd'hui vide)

**Éditeur :** [Raison sociale], [forme], au capital de 1 000 000 MAD, RC 133045, Patente 45309395, ICE 003223999000021, IF [n°], siège : 35, Avenue Mly Abdellah, 40000 Marrakech. Directeur de la publication : Anass Baybay.
**Hébergeur :** Genious Communications, [adresse figurant sur votre contrat ou facture Genious], Maroc · +212 5 24 29 87 00 · www.genious.net.
**Objet :** le site présente les prestations de location audiovisuelle et de production technique de Master Key Audiovisual. Les informations sont fournies à titre indicatif. Seuls nos devis et conditions de vente signés engagent Master Key.
**Propriété intellectuelle :** textes, photos, logos et vidéos sont la propriété de [raison sociale] ou de leurs auteurs. Toute reproduction sans autorisation écrite est interdite.
**Responsabilité :** nous faisons notre possible pour que le site soit exact et accessible, sans garantie d'absence d'erreur ou d'interruption. Les liens vers des sites tiers n'engagent pas notre responsabilité.
**Données personnelles :** voir la politique de confidentialité.
**Droit applicable :** droit marocain ; tribunaux compétents de Marrakech, sauf disposition impérative contraire.
**Mise à jour :** [date].

## 2 bis. Legal notice & Terms of use (EN) : content for `/terms-of-service/`
*Same content, translated* (publisher details, host, purpose, IP, liability, privacy link, Moroccan law, Marrakech courts).

**Point de vigilance :** ce sont des **conditions d'utilisation du site**, pas des **conditions générales de vente** (location, acompte, annulation, casse, assurance). Si vous voulez des CGV, il faut un texte dédié, fondé sur vos conditions commerciales réelles.

---

## 3. Bannière cookies : plan prêt, installation à faire **au moment d'activer GA4**

**Pourquoi pas tout de suite :** aujourd'hui, seul le cookie de langue (fonctionnel) est déposé. Un bandeau ne devient nécessaire qu'avec la mesure d'audience (GA4 via GTM), que vous prévoyez de configurer après le lancement. L'installer avant afficherait un bandeau sans objet.

**Ce que je propose (environ 30 minutes, le jour où GA4 est prêt) :**
1. Installer **Complianz – GDPR/CCPA Cookie Consent** (gratuit, FR/EN, compatible Polylang).
2. Assistant : région UE + autres ; « statistiques » = Google Analytics via Tag Manager ; **Consent Mode v2** activé.
3. Dans GTM : déclencher GA4 avec le consentement `analytics_storage` (Complianz envoie l'état du consentement à `dataLayer`).
4. Lier la politique de confidentialité depuis le bandeau **et** depuis la case du formulaire (aujourd'hui le texte « J'ai lu et accepté la politique de confidentialité » n'a pas de lien).

**À valider par vous :** le choix de Complianz (alternatives : CookieYes, Cookie Notice) et le moment de l'installation.
