# SEO audit — www.masterkey.ma (2026-11-26)

Private work documents. Public delivery and engine outcomes are recorded separately.

- [Multi-lane site audit (full crawl)](site-audit.md): provisional — 33/33 URLs crawled: 11 confirmed defects incl. /fr/ canonicalised to EN home, stale 2020 sitemaps hiding 24 URLs, Article schema on all pages, EN metadata on FR pages; intermittent 200 bot-challenge confirmed (2/36). Owner: Site owner.
- [Markdown discovery coverage](markdown-coverage.md): completed — 0/33 eligible URLs have Markdown equivalents (confirmed by full crawl); llms.txt 404; implementation pending approval after sitemap fix. Owner: Site owner / dev.
- [Action plan: fixes 1–4](action-plan.md): completed — Validated Action Plan 1.2.0 with 4 actions (A1 /fr/ canonical, A4 page schema, A2 static sitemaps, A3 crawler exemption), 3 declined; execution sign-off pending. Owner: Site owner (sign-off), WordPress editor, developer, host.
- [Validated action-plan report (rendered)](action-plan/action-plan-report.md): completed — Suite-rendered report of action-plan.json after validator PASS. Owner: Auditor.
- [Acceptance map: fixes 1–4](acceptance-map.md): provisional — Runs 1–2: A1/A4/A2 FAIL (no change on production); no regressions; A3 pending with host. Owner: Auditor + site owner + host.
- [Verification runs 1–3: A1, A4, A2](verification-2026-11-26.md): completed — Runs 1–3 FAIL: no change on www.masterkey.ma; not cached; no matching edits on masterkeyevent.com or avconnect.ma either; no regressions. Owner: Auditor; site owner to locate the edited install.
- [Pages AV Hire + DMC (EN/FR)](migration/pages-a-creer.md): completed — Créées et publiées dans la préprod le 26/11. Owner: Claude.
- [Plan de migration /preprod/ → racine](migration/plan-migration.md): provisional — Étapes A4 (pages) et vérification GSC faites dans la préprod le 26/11 ; reste GTM puis le déploiement B1–B11. Owner: Propriétaire (GTM, déploiement) + développeur/hébergeur.
- [Journal des modifications de la préprod](migration/journal-modifications-preprod.md): completed — 4 pages + Yoast + hreflang ; vérification GSC ; GTM4WP avec GTM-54GQG99 ; AV Hire et DMC dans les menus EN/FR ; pré-contrôle 0 échec. Owner: Claude (exécution) ; propriétaire (contenu GTM après lancement, mots de passe).
- [Pré-contrôle préprod (verify_launch.py)](migration/preprod-precheck.md): completed — 26/11 ~17:25 UTC : 0 échec — préprod prête pour le lancement côté contenu et suivi. Owner: Auditeur.
- [Lancement du nouveau site (26/11/2026)](migration/lancement-2026-11-26.md): provisional — Préprod migrée à la racine via WPvivid ; indexable ; 58 pages OK ; 16 redirections 301 OK ; reste : supprimer 3 vieux sitemaps, renommer /preprod, http single hop. Owner: Claude (exécution) ; propriétaire (fichiers Webuzo, GSC, GTM, sécurité).
- [Couverture Markdown après lancement](post-launch/markdown-coverage.md): completed — 0/58 ; llms.txt et sitemap.md en 404 ; mise en œuvre en attente après D1. Owner: Propriétaire / dev.
- [Revue éditoriale du nouveau site](content/content-review.md): completed — 58 URL revues ; critiques : 3 articles 2020 (EN/FR) repris de tiers (Travel Design, Enjoy Travel), affirmations non prouvées (Crestron, témoignages) ; importants : aucune preuve (Our Work 29 mots), contact mince, guides sans maillage, H1 d'un mot. Owner: Propriétaire (validation des faits).
- [Décisions éditoriales et textes prêts](content/content-decisions.md): draft — C1–C9 : retrait/301 des articles de tiers, corrections d'affirmations, 8 liens guides→services, briefs Réalisations et Contact, 7 titres + 4 descriptions + 6 H1 rédigés. Owner: Propriétaire (validation) ; Claude (application possible).
- [Audit SEO après lancement (26/11 soir)](post-launch/site-audit.md): provisional — D1 et D2 corrigés, ancien addl-sitemap supprimé, GSC renvoyé ; reste D3 (redirection HTTPS serveur vers le domaine sans www), S1 sécurité, contenus. Owner: Propriétaire (S1, D3 dans Webuzo) ; éditeur (D4–D6, O1–O2).
- [Contrôle live (verify_launch.py)](migration/launch-verification.md): provisional — 19:45 UTC : 2 échecs (double saut http, réglage serveur) ; tout le reste OK. Owner: Auditeur.
- [Journal des modifications de contenu](content/journal-modifications-contenu.md): completed — C2, C3, C5–C9 + correction 11 ans appliqués et vérifiés en ligne ; C1/C4 en attente ; adresse contact ≠ pied de page. Owner: Claude (exécution) ; propriétaire (C1, C4, adresse).
- [seo-autopilot — structure du site (Setup étape 1)](seo/site-structure.md): completed — Exemple seo-autopilot en lecture seule : où sont gérés pages, titres, descriptions, canonicals, sitemap, robots, schéma, redirections sur masterkey.ma. Owner: Claude.
- [Concurrents (étape 3)](seo/competitors/list.md): completed — 8 concurrents (recherche hors Google). Owner: Claude.
- [Relevé sitemaps concurrents (étape 14)](seo/competitors/README.md): completed — 6 relevés, 2 injoignables ; 4 sujets retenus. Owner: Claude.
- [Backlog priorisé (étape 5)](seo/backlog.md): completed — Top 3 + lien tel ajouté en #0. Owner: Claude.
- [Audit technique quotidien (étape 6)](seo/audit-technique-2026-11-26.md): completed — P1 lien tel cassé (corrigé), P2 catégories, P3 pages vides, P4 CGU vides, P5 http 2 sauts. Owner: Claude.
- [Contrôle des faits (étape 7)](seo/fact-check-2026-11-26.md): completed — 0 ancienne info sur les faits corrigés ; adresse/zones à confirmer. Owner: Claude.
- [Étapes 9–12 (Search Console)](seo/search-console-etapes-9-12.md): completed — Bloquées faute de données ; indexation non vérifiée. Owner: Claude.
- [Questions IA (étape 13)](seo/ai-prompts.md): completed — 25 questions ; aucun test réel possible ici ; GigHeaven inexact. Owner: Claude.
- [Rapport hebdo (étape 15)](seo/reports/2026-11-26.md): completed — Premier rapport, sans données de trafic. Owner: Claude.
- [Stratégie mensuelle (étape 16)](seo/keyword-strategy-monthly.md): completed — Premier passage, prochain ~26/12. Owner: Claude.
- [Brief article écran LED (étape 17)](seo/articles/ecran-led-conference-marrakech-brief.md): draft — Brief + analyse top 5 ; transformer l'article existant ; exemples terrain demandés. Owner: Propriétaire (validation).
- [Brouillons LinkedIn/X (étape 17)](seo/social/ecran-led-conference-marrakech.md): draft — À publier après l'article. Owner: Propriétaire (validation).
- [Page comparative LED vs projecteur (étape 18)](seo/pages/ecran-led-ou-videoprojecteur.md): draft — Brouillon ; specs et prix entre crochets à confirmer. Owner: Propriétaire (validation).
- [Prises de contact (étape 21)](seo/outreach/2026-11-26.md): draft — 5 opportunités ENVOYER, 2 écartées ; messages à relire. Owner: Propriétaire (validation).
- [Checklist de lancement 19 points](seo/checklist-19-points.md): completed — 12 conformes, 5 corrigés (anti-spam, nom admin, catégories noindex, image partage, suivi formulaire), 3 brouillons juridiques à valider. Owner: Claude ; propriétaire (juridique, GA4, sécurité).
- [Brouillons juridiques (confidentialité, CGU, cookies)](content/legal/brouillons-juridiques.md): draft — FR/EN, non publiés ; champs à compléter. Owner: Propriétaire + juriste.
- [seo-autopilot — fiche de référence](seo/context.md): provisional — Réponses du propriétaire intégrées (adresse, zones, 2016, pas de DMC…). Owner: Claude.
- [Journal des livraisons](seo/log.md): completed — + adresse unique, retrait DMC. Owner: Claude.
- [Annuaires (étape 20)](seo/directories.md): completed — Descriptions mises à jour (adresse, depuis 2016, zones). Owner: Claude.
