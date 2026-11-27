# Pages à créer dans la préprod : AV Hire + DMC (EN/FR)

**Statut :** ✅ **créées et publiées dans la préprod le 26/11/2026** (ids 1838, 1843, 1841, 1845). Voir le [journal des modifications](journal-modifications-preprod.md). Le contenu ci-dessous sert de référence. La version en ligne ajoute un lien AV Hire → DMC et utilise la mise en page du modèle Service.
**But :** garder **les mêmes URL** que le site actuel (`/av-hire/`, `/fr/location-av/`, `/dmc-marrakech/`, `/fr/dmc-marrakech-maroc/`), sans redirection. Ces pages conservent ainsi leur historique dans Google.
**Source du contenu :** vos pages actuelles (captures du 26/11/2026 dans `raw/pages/`), resserrées et reliées aux nouvelles pages de services. Je n'ai ajouté aucun fait nouveau.

## Comment créer chaque page (dans la préprod, avant le lancement)

1. **Pages → Ajouter.** Titre = « Titre de la page » ci-dessous.
2. Panneau de droite → **Modèle : Service** (le même que `/sound-hire/`).
3. **Slug** (Permalien) : exactement celui indiqué. Si WordPress ajoute `-2`, une page ou un élément de la corbeille utilise déjà ce slug : videz la corbeille.
4. Menu ⋮ → **Éditeur de code** → coller le bloc HTML → revenir à l'éditeur visuel.
5. **Polylang :** langue EN ou FR, puis relier la traduction (EN ↔ FR) avec le « + » du panneau Langues.
6. **Yoast :** coller le titre SEO et la méta-description.
7. Publier. Ajouter la page au menu Services et au pied de page, comme les autres services.
8. Image mise en avant : reprendre une photo d'événement existante, avec un texte alternatif descriptif.

À relire : j'ai retiré des anciennes pages des éléments qui ne correspondent plus au site (citation « Anass Bay », « bureaux dans le monde entier », « cargo and rail tours », « Discounted rates »). Remettez-les si elles sont toujours vraies.

---

## 1. EN : AV Hire

- **Page title:** AV Equipment Hire in Marrakech
- **Slug:** `av-hire`
- **Yoast SEO title:** `AV Equipment Hire Marrakech | Sound, LED & Lighting | Master Key`
- **Meta description:** `Professional AV equipment hire in Marrakech. Sound systems, LED screens, stage lighting and full crews, delivered and operated at Fairmont, Oberoi, Es Saadi and all major venues.`

```html
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">AV Equipment Hire for Events in Marrakech</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Master Key hires out professional audiovisual equipment in Marrakech and across Morocco: sound, LED screens, lighting, staging, cameras and streaming. Every hire includes delivery, installation and technicians on site, so your meeting, conference, gala dinner or wedding runs without a hitch.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>We work in Marrakech's leading venues, including Fairmont, Oberoi and Es Saadi, and adapt each setup to your room, audience and budget.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">What You Can Hire</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul>
<li><a href="/sound-hire/">Sound systems and microphones</a>: PA, speakers, wireless microphones, DJ equipment</li>
<li><a href="/wall-led-screens-rental/">LED screens and video walls</a>, TVs, LCD projectors, scalers and switchers</li>
<li><a href="/lighting-rental/">Event lighting</a>: stage lighting, lasers, smoke and haze machines</li>
<li><a href="/stage-rental/">Stages</a> and <a href="/back-line-rental/">backline</a> for concerts and shows</li>
<li><a href="/electrical-distribution-and-generators-hire-services/">Generators and power distribution</a> for outdoor events</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Why Hire Your AV Equipment from Master Key?</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul>
<li><strong>Full service:</strong> transport, technical set-up, operation during the event and dismantling.</li>
<li><strong>Qualified crew:</strong> engineers and technicians who know Marrakech venues.</li>
<li><strong>Up-to-date equipment</strong> selected for reliability and performance.</li>
<li><strong>Advice on the right setup</strong> for your expectations and your budget, with competitive prices.</li>
<li><strong>Responsive support</strong> before and throughout your event.</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">From Simple Hire to Full Production</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Need a few microphones and a screen, or a complete technical package? We handle both. For larger projects, our team manages the whole <a href="/technical-event-production/">technical event production</a>, from design to show calling, for <a href="/conference-production/">conferences</a>, <a href="/corporate-event/">corporate events</a> and <a href="/wedding/">weddings</a>.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">How to Book</h3>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true} -->
<ol>
<li>Send us your event details: date, venue, number of guests and the equipment you have in mind.</li>
<li>Receive a tailored quote covering hire, installation and technical support.</li>
<li>Confirm, and our team delivers, installs and runs the equipment on the day.</li>
</ol>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>📍 Marrakech, Agadir and across Morocco. 📞 <a href="/contact-us/">Request your AV hire quote</a>.</p>
<!-- /wp:paragraph -->
```

---

## 2. FR : Location AV

- **Titre de la page :** Location de matériel audiovisuel à Marrakech
- **Slug :** `location-av` (langue FR, donc l'URL sera `/fr/location-av/`)
- **Titre SEO Yoast :** `Location Matériel Audiovisuel Marrakech | Son, LED, Lumière | Master Key`
- **Méta-description :** `Location de matériel audiovisuel à Marrakech : sonorisation, écrans LED, éclairage et techniciens. Livraison, installation et régie au Fairmont, Oberoi, Es Saadi et dans tous les grands lieux.`

```html
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Location de matériel audiovisuel pour vos événements à Marrakech</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Master Key loue du matériel audiovisuel professionnel à Marrakech et partout au Maroc : sonorisation, écrans LED, éclairage, scène, caméras et streaming. Chaque location comprend la livraison, l'installation et des techniciens sur place, pour que votre réunion, conférence, dîner de gala ou mariage se déroule sans accroc.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Nous intervenons dans les grands lieux de Marrakech, dont le Fairmont, l'Oberoi et l'Es Saadi, et adaptons chaque dispositif à votre salle, à votre public et à votre budget.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Le matériel disponible à la location</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul>
<li><a href="/fr/location-de-systemes-sonores-et-de-micros/">Sonorisation et micros</a> : systèmes de diffusion, enceintes, micros sans fil, équipement DJ</li>
<li><a href="/fr/location-decrans-led-muraux/">Écrans LED et murs d'images</a>, téléviseurs, vidéoprojecteurs, scalers et commutateurs</li>
<li><a href="/fr/eclairage-evenementiel/">Éclairage événementiel</a> : lumière de scène, lasers, machines à fumée et hazer</li>
<li><a href="/fr/location-de-scene/">Scènes</a> et <a href="/fr/location-de-backline/">backline</a> pour concerts et spectacles</li>
<li><a href="/fr/services-de-location-de-distribution-electrique-et-de-generateurs/">Groupes électrogènes et distribution électrique</a> pour l'extérieur</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Pourquoi louer votre matériel AV chez Master Key ?</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul>
<li><strong>Service complet :</strong> transport, installation technique, régie pendant l'événement et démontage.</li>
<li><strong>Équipe qualifiée :</strong> ingénieurs et techniciens qui connaissent les lieux de Marrakech.</li>
<li><strong>Matériel récent</strong>, sélectionné pour sa fiabilité et ses performances.</li>
<li><strong>Conseil sur le bon dispositif</strong> selon vos attentes et votre budget, à prix compétitifs.</li>
<li><strong>Assistance réactive</strong> avant et pendant votre événement.</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">De la simple location à la production complète</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Quelques micros et un écran, ou un dispositif technique complet : nous gérons les deux. Pour les projets plus importants, notre équipe prend en charge toute la <a href="/fr/production-technique/">production technique</a>, de la conception à la régie, pour vos <a href="/fr/conferences/">conférences</a>, <a href="/fr/corporate/">événements d'entreprise</a> et <a href="/fr/mariages/">mariages</a>.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Comment réserver</h3>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true} -->
<ol>
<li>Envoyez-nous les détails : date, lieu, nombre d'invités et matériel souhaité.</li>
<li>Recevez un devis sur mesure : location, installation et assistance technique.</li>
<li>Validez : notre équipe livre, installe et pilote le matériel le jour J.</li>
</ol>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>📍 Marrakech, Agadir et tout le Maroc. 📞 <a href="/fr/contact/">Demandez votre devis de location AV</a>.</p>
<!-- /wp:paragraph -->
```

---

## 3. EN : DMC Marrakech

- **Page title:** DMC Marrakech
- **Slug:** `dmc-marrakech`
- **Yoast SEO title:** `DMC Marrakech | MICE & Incentive Events | Master Key`
- **Meta description:** `Destination management company in Marrakech for corporate groups. Full technical production, venue sourcing, incentive travel and logistics for European MICE agencies.`

```html
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">DMC Marrakech: Destination Management for Groups and Events</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Based in Marrakech, Master Key is a destination management company (DMC) that plans and delivers events, meetings and incentive programmes in Morocco. We take care of the whole project: venues, transport, accommodation, tours, entertainment, on-site supervision and the full technical production.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>With over 20 years of experience in Marrakech, we work with corporate clients and MICE agencies, as well as private clients, to build tailor-made programmes that meet your objectives, budget and timing.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Our DMC Services in Morocco</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul>
<li><strong>Destination management:</strong> advice on venues and locations, and a custom programme built around your goals.</li>
<li><strong>Meetings and incentives:</strong> hotel selection, transport management, team-building activities and <a href="/incentive-programs-in-marrakech/">incentive programmes in Marrakech</a>.</li>
<li><strong>Events and conferences:</strong> from small corporate meetings to large <a href="/conference-production/">conferences</a> and <a href="/gala-dinner-venue-marrakech/">gala dinners</a>.</li>
<li><strong>Entertainment and activities</strong> that make your programme memorable.</li>
<li><strong>Technical and audiovisual production</strong> in-house: <a href="/av-hire/">AV hire</a>, sound, LED, lighting and crews (see <a href="/technical-event-production/">technical event production</a>).</li>
<li><strong>Responsive on-site staff</strong> throughout your stay.</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Why Choose Master Key as Your DMC in Marrakech?</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul>
<li><strong>Experience:</strong> more than 20 years organising events in Marrakech and Morocco.</li>
<li><strong>One partner for everything:</strong> logistics, entertainment and technical production under one roof.</li>
<li><strong>Collaborative approach:</strong> we work closely with you to understand your needs and objectives.</li>
<li><strong>Flexible services:</strong> full-service DMC, or only the parts you need.</li>
<li><strong>Creative concepts</strong> tailored to each group.</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Plan Your Event in Marrakech</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tell us about your group, dates and objectives, and we will propose a tailored programme and quote. Read more about our <a href="/marrakech-incoming-travel-agency/">incoming travel services</a>, or <a href="/contact-us/">contact our DMC team</a>.</p>
<!-- /wp:paragraph -->
```

---

## 4. FR : DMC Marrakech Maroc

- **Titre de la page :** DMC Marrakech Maroc
- **Slug :** `dmc-marrakech-maroc` (langue FR, donc l'URL sera `/fr/dmc-marrakech-maroc/`)
- **Titre SEO Yoast :** `DMC Marrakech Maroc : séminaires, incentives et événements | Master Key`
- **Méta-description :** `Agence DMC basée à Marrakech : séminaires, incentives, conférences et événements au Maroc. Lieux, transport, hébergement, activités et production technique, de A à Z.`

```html
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">DMC Marrakech Maroc : votre agence de gestion de destination</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Basée à Marrakech, Master Key est une agence de gestion de destination (DMC) qui organise événements, réunions et programmes d'incentive au Maroc. Nous prenons en charge l'ensemble du projet : lieux, transport, hébergement, visites, animations, supervision sur place et toute la production technique.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Avec plus de 20 ans d'expérience à Marrakech, nous accompagnons les entreprises et les agences MICE, ainsi que les clients privés, avec des programmes sur mesure adaptés à vos objectifs, à votre budget et à vos délais.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Nos services DMC au Maroc</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul>
<li><strong>Gestion de destination :</strong> conseil sur les lieux et un programme sur mesure construit autour de vos objectifs.</li>
<li><strong>Réunions et incentives :</strong> sélection d'hôtels, gestion des transports, team-building et <a href="/fr/programmes-dincitation-a-marrakech/">programmes d'incitation à Marrakech</a>.</li>
<li><strong>Événements et congrès :</strong> des petites réunions d'entreprise aux grandes <a href="/fr/conferences/">conférences</a> et <a href="/fr/lieu-pour-un-diner-de-gala-a-marrakech/">dîners de gala</a>.</li>
<li><strong>Animations et activités</strong> pour un programme mémorable.</li>
<li><strong>Production technique et audiovisuelle</strong> intégrée : <a href="/fr/location-av/">location AV</a>, son, LED, éclairage et techniciens (voir <a href="/fr/production-technique/">production technique</a>).</li>
<li><strong>Équipe réactive sur place</strong> pendant tout votre séjour.</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Pourquoi choisir Master Key comme DMC à Marrakech ?</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul>
<li><strong>Expérience :</strong> plus de 20 ans d'organisation d'événements à Marrakech et au Maroc.</li>
<li><strong>Un seul interlocuteur :</strong> logistique, animations et production technique réunies.</li>
<li><strong>Approche collaborative :</strong> nous travaillons avec vous pour comprendre vos besoins et vos objectifs.</li>
<li><strong>Services flexibles :</strong> DMC complète, ou seulement les prestations dont vous avez besoin.</li>
<li><strong>Concepts créatifs</strong> adaptés à chaque groupe.</li>
</ul>
<!-- /wp:list -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Organisez votre événement à Marrakech</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Présentez-nous votre groupe, vos dates et vos objectifs : nous vous proposerons un programme et un devis sur mesure. Découvrez aussi notre <a href="/fr/agence-receptive-a-marrakech/">agence réceptive</a>, ou <a href="/fr/contact/">contactez notre équipe DMC</a>.</p>
<!-- /wp:paragraph -->
```

---

### Note sur les liens
Les liens sont **relatifs** (`/sound-hire/`…). Dans la préprod, ils pointeront vers la racine, donc vers l'ancien site, jusqu'au lancement. Après le lancement, ils mèneront aux bonnes pages. C'est voulu : le remplacement d'URL de l'étape B3 n'a ainsi rien à corriger dans ces pages.
