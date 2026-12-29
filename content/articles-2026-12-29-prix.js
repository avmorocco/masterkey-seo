// Guide « prix d'une location audiovisuelle » (29/12/2026), anglais et français.
// Statut : BROUILLON, rien n'est en ligne. Publication seulement après accord écrit du propriétaire.
// Faits : seo/context.md et pages déjà publiées. Aucun prix, aucune règle de facturation (voir seo/work/2026-12-29-guide-prix/).
// Rubrique : celle des autres guides (« Guides », rubrique par défaut du site). Auteur et date : ceux de la publication.
// Photos : médias déjà en ligne, sauf l'image à la une (recadrage 16:9 de la photo 2614, logo entier), à envoyer lors de la publication.
const B='https://www.masterkey.ma', U=B+'/wp-content/uploads/2026/12/';
const a=(p,t)=>`<a href="${B}${p}">${t}</a>`;
// Une photo pleine largeur, avec légende.
const photo=(id,file,w,h,alt,cap)=>`<figure class="figure w-100 my-4"><img class="figure-img img-fluid wp-image-${id}" src="${U}${file}" width="${w}" height="${h}" loading="lazy" alt="${alt}"><figcaption class="figure-caption">${cap}</figcaption></figure>`;
// Deux photos verticales côte à côte, avec une seule légende.
const duo=(l,cap)=>`<figure class="figure w-100 my-4"><div class="row g-3">${l.map(([id,file,w,h,alt])=>`<div class="col-6"><img class="img-fluid wp-image-${id}" src="${U}${file}" width="${w}" height="${h}" loading="lazy" alt="${alt}"></div>`).join('')}</div><figcaption class="figure-caption mt-2">${cap}</figcaption></figure>`;
const table=(h,rows)=>`<table class="table"><thead><tr><th scope="col">${h[0]}</th><th scope="col">${h[1]}</th></tr></thead><tbody>${rows.map(r=>`<tr><th scope="row">${r[0]}</th><td>${r[1]}</td></tr>`).join('')}</tbody></table>`;
const ul=l=>`<ul>${l.map(x=>`<li>${x}</li>`).join('')}</ul>`;
// Bouton WordPress habituel, aux couleurs du bouton « Contactez-nous » du site.
const button=(p,t)=>`<div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="${B}${p}" style="display:inline-block;border-radius:0;color:#fff;background-color:#2d2e33">${t}</a></div></div>`;
// Espaces insécables du français : avant : ; ? ! », après «, et entre un nombre et son unité.
const fr=s=>s.replace(/ ([:;?!»])/g,'\u00a0$1').replace(/« /g,'«\u00a0').replace(/(\d) (000|h\b|heures|jours|octobre|personnes|points|facteurs)/g,'$1\u00a0$2');

// Pour la publication : une ligne = un bloc WordPress (photos, tableau et bouton en bloc HTML, pour garder l'aspect de l'aperçu).
const blocks=html=>html.trim().split('\n').map(l=>{
 const w=(n,x,t='')=>`<!-- wp:${n}${t} -->\n${x}\n<!-- /wp:${n} -->`;
 if(l.startsWith('<p>'))return w('paragraph',l);
 if(l.startsWith('<h2>'))return w('heading',l.replace('<h2>','<h2 class="wp-block-heading">'));
 if(l.startsWith('<h3>'))return w('heading',l.replace('<h3>','<h3 class="wp-block-heading">'),' {"level":3}');
 if(l.startsWith('<ul>'))return w('list',l.replace('<ul>','<ul class="wp-block-list">').replace(/<li>.*?<\/li>/g,x=>w('list-item',x)));
 return w('html',l);
}).join('\n\n');

const P={
 led:   [2674,'dell-senal-partner-summit-es-saadi-marrakech-03.webp',1600,1067],
 garden:[2643,'mariage-h-d-palais-namaskar-marrakech-02.webp',1600,1198],
 build: [2624,'symposium-entendre-kenzi-menara-marrakech-16-mk2325.webp',1067,1600],
 desk:  [2617,'symposium-entendre-kenzi-menara-marrakech-09-mk2318.webp',1067,1600],
};

module.exports=[
{key:'cost-en',lang:'en',slug:'av-hire-cost-marrakech',featured:'guide-prix-regie-video-symposium-entendre-marrakech.webp',
 featured_alt:'Video control desk with several cameras at the Entendre Symposium 2026 in Marrakech',
 title:'AV Hire Cost in Marrakech: 8 Factors That Change Your Quote',
 seo_title:'AV Hire Cost in Marrakech: 8 Factors Behind Your Quote',
 meta_description:'LED screen, guests, duration, crew, distance: 8 factors that set the cost of AV hire in Marrakech, explained with real events. Quotes on request only.',
 html:`
<p>The cost of ${a('/av-hire/','AV equipment hire in Marrakech')} depends on eight factors: the equipment, the size of the LED screen, the guests and venue, the duration, the crew, access and power, the distance, and languages or filming. Master Key does not publish a price list: every quote is prepared for your event.</p>
<p>This guide explains each factor with an event we have equipped. You will know what to tell us to get an accurate quote, how to keep your budget under control and how to compare two offers.</p>
<h2>The 8 factors at a glance</h2>
${table(['Factor','What to tell us'],[
 ['1. Equipment','What your guests need to hear and see: speeches, videos, DJ, live band'],
 ['2. LED screen','What it will show, and how far away the last row is'],
 ['3. Guests and venue','How many guests, indoors or outdoors, and how many spaces to equip'],
 ['4. Duration','The dates, the times and any rehearsals'],
 ['5. Crew','The programme, even as a draft'],
 ['6. Access and power','When we can enter the venue, and the power available'],
 ['7. Distance','The city and the exact venue'],
 ['8. Languages and filming','The languages, and whether the event is filmed or streamed']])}
<h2>What changes the price, factor by factor</h2>
<h3>1. The equipment you need</h3>
<p>Each service adds equipment to deliver, install and run: ${a('/sound-hire/','sound')}, ${a('/lighting-rental/','lighting')}, LED screen, ${a('/stage-rental/','staging')}, interpretation, filming.</p>
<p>For the ${a('/our-work/dell-innovate-with-data-casablanca-2026/','Dell Technologies Innovate with Data')} conference at the Hyatt Regency Casablanca in 2026, we supplied giant LED screens, sound, lighting, staging, simultaneous interpretation, filming and live streaming. For a wedding party at ${a('/our-work/beldi-country-club-wedding-h-e/','Beldi Country Club')}, the list was different: sound, lighting, DJ booth, stage and power distribution.</p>
<h3>2. The size of the LED screen</h3>
<p>An LED screen is built panel by panel, to the size you need. The larger it is, the more panels, structure, power and set-up time it takes.</p>
${photo(...P.led,'Wide LED wall, stage and lectern during rehearsals at the Dell Technologies SENAL Executive Partner Summit, Es Saadi Palace Marrakech','Rehearsals for the Dell Technologies SENAL Executive Partner Summit, Es Saadi Palace, 2026.')}
<p>The right size depends on what the screen shows and how far away the last row sits. At the ${a('/our-work/paradigms-beldi-country-club-2025/','Paradigms 2025')} conference, at Beldi Country Club, the screen was as wide as the stage. A small meeting does not need a screen that size. To decide, read our guide: ${a('/led-screen-rental-marrakech/','how to choose an LED screen')}.</p>
<h3>3. The guests and the venue</h3>
<p>More guests mean a larger area for the sound to cover. Outdoors, no wall reflects the sound, so you often need more speakers.</p>
<p>The number of spaces matters too. For the ${a('/our-work/beldi-country-club-wedding-r-h/','R &amp; H wedding at Beldi Country Club')}, the ceremony had its own speakers and microphones, the cocktail its own lighting and DJ mixer, and the dinner and party their own sound system with stage and ambient lighting.</p>
${photo(...P.garden,'Aerial view of the Palais Namaskar gardens at dusk, with the dinner, the dance floor and the DJ booth of the H &amp; D wedding','H &amp; D wedding, Palais Namaskar, 2026: dinner, dance floor and DJ booth in the gardens.')}
<h3>4. The duration</h3>
<p>Duration is more than the event itself. Allow for set-up, testing, rehearsals and dismantling. Over several days, the equipment and the crew are needed for longer.</p>
<p>The ${a('/our-work/morocco-oil-gas-summit-2023/','3rd Morocco Oil &amp; Gas Summit')} ran for two days at the Four Seasons Marrakech, in October 2023. The ${a('/our-work/dell-senal-partner-summit-marrakech-2026/','Dell Technologies SENAL Executive Partner Summit')} ran for four, from 11 to 14 October 2026, at Es Saadi Palace.</p>
<h3>5. The technical crew</h3>
<p>At Master Key, every hire includes delivery, installation and technicians on site. The number of technicians depends on what has to run at the same time.</p>
<p>At the ${a('/our-work/entendre-symposium-marrakech-2026/','Entendre Symposium 2026')}, at Kenzi Menara Palace, we ran the sound, the lighting, the LED screen, the video control with several cameras, the live streaming and the simultaneous interpretation. A meeting with two microphones and a screen needs a smaller crew.</p>
${duo([[...P.build,'Two Master Key technicians building the LED screen of the Entendre Symposium in Marrakech'],[...P.desk,'Sound technician at the mixing desk before the opening of the Entendre Symposium']],'Entendre Symposium 2026: building the LED screen, then the sound desk before the opening.')}
<h3>6. Access and power</h3>
<p>The time we can enter the venue changes the plan: a set-up the day before and a set-up in a few hours do not need the same crew. Tell us about stairs, long paths and delivery times set by the venue too.</p>
<p>Villas, gardens and desert camps often need a ${a('/electrical-distribution-and-generators-hire-services/','generator or power distribution')}. For a ${a('/our-work/private-villa-wedding-marrakech/','wedding in a private villa')} in Marrakech in 2026, we supplied generators for the whole event. At ${a('/our-work/scarabeo-camp-after-party-agafay/','Scarabeo Camp')}, in the Agafay desert, we supplied the power distribution.</p>
<h3>7. The distance</h3>
<p>We are based in Marrakech. Elsewhere in Morocco, we travel with our own equipment and crew. That journey is part of the planning, so tell us the city in your first message. In ${a('/av-hire-casablanca/','Casablanca')}, we set up within 24 hours. In ${a('/av-hire-agadir-taghazout/','Taghazout')}, near Agadir, we equipped the Balderton CEO Retreat in 2026, at Fairmont Taghazout Bay.</p>
<h3>8. Languages, filming and live streaming</h3>
<p>${a('/simultaneous-translation-equipment/','Simultaneous interpretation')} adds booths, receivers and headphones, and interpreters if you do not have your own. The quantities depend on the number of languages and participants.</p>
<p>${a('/video-capture-live-streaming/','Filming and live streaming')} add cameras, video control and a connection to prepare with the venue. The ${a('/our-work/international-biotech-days-marrakech-2025/','International Biotech Days 2025')} had simultaneous interpretation. ${a('/our-work/big-dogs-emea-marrakech-2026/','Big Dogs EMEA 2026')}, at Mövenpick Marrakech, was streamed live.</p>
<h2>How to keep your budget under control</h2>
${ul([
 '<strong>Set your priorities.</strong> A speech everyone can hear comes before a lighting effect.',
 '<strong>Use the same equipment twice.</strong> A stage and a screen set up for the plenary can also serve the dinner, if the room allows it.',
 '<strong>Group your needs.</strong> With one supplier for sound, light, image and interpretation, there is one brief, one set-up schedule and one contact.',
 '<strong>Ask for early access.</strong> Find out from the venue when set-up can start.',
 '<strong>Share your budget if you have one.</strong> We start from the venue, the programme and that amount to propose a set-up.'])}
<h2>How to compare two quotes</h2>
<p>Send the same request to each supplier, then check that every quote states:</p>
${ul([
 'the quantities and sizes: microphones, speakers, screen, stage;',
 'delivery, set-up and dismantling;',
 'the technicians present during the event, not only at installation;',
 'tests and rehearsals;',
 'the generator or power distribution, if the venue needs it.'])}
<p>If a line is missing, ask about it before you compare totals. To choose the supplier, read our ${a('/how-to-choose-av-company-marrakech/','10 things to check')}.</p>
<h2>Frequently asked questions</h2>
<h3>How much does AV hire cost in Marrakech?</h3>
<p>We do not publish prices, because the number of guests is not enough to set one. A conference for 300 people with two microphones and a screen needs little equipment. The same conference with interpretation, filming and live streaming needs much more. We prepare the quote from your programme.</p>
<h3>What does an AV rental from Master Key include?</h3>
<p>Every hire includes delivery, installation and technicians on site. The technicians who install your equipment run it during the event and take it down afterwards. For larger projects, we manage the whole ${a('/technical-event-production/','technical event production')}, from design to show calling.</p>
<h3>Do I need to know the equipment before asking for a quote?</h3>
<p>No. Tell us what will happen: who speaks, what the screen shows, whether there is a DJ or a band. In the form, you can answer “Other / not sure yet” for the need and “Not sure yet” for the number of guests. We then propose a set-up.</p>
<h3>When should I ask for a quote?</h3>
<p>As soon as you have a date and a venue, even provisional ones. We reply within one working day, by phone or WhatsApp: Monday to Friday from 9 am to 5 pm, Saturday from 9 am to noon. An early request leaves more time to plan access, power and set-up.</p>
<h2>Get your quote</h2>
<p>Our form asks one question at a time: what you need, the type of event, the date, the number of guests, the place, then your contact details. We reply within one working day.</p>
${button('/contact-us/','Request a quote')}`},

{key:'cost-fr',lang:'fr',from:'cost-en',slug:'prix-location-audiovisuelle-marrakech',featured:'guide-prix-regie-video-symposium-entendre-marrakech.webp',
 featured_alt:'Régie vidéo avec plusieurs caméras au Symposium Entendre 2026 à Marrakech',
 title:fr('Prix d’une location audiovisuelle à Marrakech : 8 facteurs qui font varier votre devis'),
 seo_title:'Prix d’une location audiovisuelle à Marrakech : 8 facteurs',
 meta_description:'Écran LED, invités, durée, équipe, distance : 8 facteurs qui font varier le prix d’une location à Marrakech, avec de vrais événements. Tarifs sur devis.',
 html:fr(`
<p>Le prix d’une ${a('/fr/location-av/','location audiovisuelle à Marrakech')} dépend de huit facteurs : le matériel, la taille de l’écran LED, les invités et le lieu, la durée, l’équipe technique, l’accès et l’électricité, la distance, puis les langues et la captation. Master Key ne publie pas de grille de prix : chaque devis est établi pour votre événement.</p>
<p>Ce guide explique chaque facteur avec un événement que nous avons équipé. Vous saurez quoi nous dire pour recevoir un devis précis, comment maîtriser votre budget et comment comparer deux offres.</p>
<h2>Les 8 facteurs en un coup d’œil</h2>
${table(['Facteur','Ce qu’il faut nous dire'],[
 ['1. Le matériel','Ce que vos invités doivent entendre et voir : discours, vidéos, DJ, groupe live'],
 ['2. L’écran LED','Ce qu’il affichera, et la distance du dernier rang'],
 ['3. Les invités et le lieu','Le nombre d’invités, en salle ou en plein air, et le nombre d’espaces à équiper'],
 ['4. La durée','Les dates, les horaires et les répétitions éventuelles'],
 ['5. L’équipe technique','Le programme, même provisoire'],
 ['6. L’accès et l’électricité','L’heure à laquelle nous pouvons entrer, et le courant disponible'],
 ['7. La distance','La ville et le lieu exact'],
 ['8. Les langues et la captation','Les langues, et si l’événement est filmé ou diffusé en direct']])}
<h2>Ce qui fait varier le prix, facteur par facteur</h2>
<h3>1. Le matériel demandé</h3>
<p>Chaque service ajoute du matériel à livrer, à installer et à piloter : ${a('/fr/location-de-systemes-sonores-et-de-micros/','sonorisation')}, ${a('/fr/eclairage-evenementiel/','éclairage')}, écran LED, ${a('/fr/location-de-scene/','scène')}, traduction, captation.</p>
<p>Pour la conférence ${a('/fr/nos-realisations/dell-innovate-with-data-casablanca-2026/','Dell Technologies Innovate with Data')}, au Hyatt Regency Casablanca en 2026, nous avons fourni les écrans LED géants, le son, la lumière, la scène, la traduction simultanée, la captation et le streaming. Pour une soirée de mariage au ${a('/fr/nos-realisations/mariage-beldi-country-club-h-e/','Beldi Country Club')}, la liste était différente : son, lumière, régie DJ, scène et distribution électrique.</p>
<h3>2. La taille de l’écran LED</h3>
<p>Un écran LED se monte dalle par dalle, à la taille voulue. Plus il est grand, plus il faut de dalles, de structure, d’électricité et de temps de montage.</p>
${photo(...P.led,'Grand mur LED, scène et pupitre pendant les répétitions du Dell Technologies SENAL Executive Partner Summit, Es Saadi Palace Marrakech','Répétitions du Dell Technologies SENAL Executive Partner Summit, Es Saadi Palace, 2026.')}
<p>La bonne taille dépend de ce que l’écran affiche et de la distance du dernier rang. À la conférence ${a('/fr/nos-realisations/paradigms-beldi-country-club-2025/','Paradigms 2025')}, au Beldi Country Club, l’écran était aussi large que la scène. Une petite réunion n’a pas besoin d’un écran de cette taille. Pour choisir, lisez notre guide : ${a('/fr/location-ecran-led-marrakech/','quel écran LED choisir')}.</p>
<h3>3. Les invités et le lieu</h3>
<p>Plus il y a d’invités, plus le son doit couvrir une grande surface. En plein air, aucun mur ne renvoie le son : il faut souvent davantage d’enceintes.</p>
<p>Le nombre d’espaces compte aussi. Pour le ${a('/fr/nos-realisations/mariage-beldi-country-club-r-h/','mariage R &amp; H au Beldi Country Club')}, la cérémonie avait ses enceintes et ses micros, le cocktail ses lumières et sa table de mixage DJ, le dîner et la soirée leur propre sonorisation avec un éclairage de scène et d’ambiance.</p>
${photo(...P.garden,'Vue aérienne des jardins du Palais Namaskar au crépuscule : dîner, piste de danse et régie DJ du mariage H &amp; D','Mariage H &amp; D, Palais Namaskar, 2026 : dîner, piste de danse et régie DJ dans les jardins.')}
<h3>4. La durée</h3>
<p>La durée ne s’arrête pas à l’événement. Il faut compter le montage, les essais, les répétitions et le démontage. Sur plusieurs jours, le matériel et l’équipe sont mobilisés plus longtemps.</p>
<p>Le ${a('/fr/nos-realisations/morocco-oil-gas-summit-2023/','3rd Morocco Oil &amp; Gas Summit')} a duré deux jours au Four Seasons Marrakech, en octobre 2023. Le ${a('/fr/nos-realisations/dell-senal-partner-summit-marrakech-2026/','Dell Technologies SENAL Executive Partner Summit')} en a duré quatre, du 11 au 14 octobre 2026, à l’Es Saadi Palace.</p>
<h3>5. L’équipe technique</h3>
<p>Chez Master Key, chaque location comprend la livraison, l’installation et des techniciens sur place. Leur nombre dépend de ce qui doit fonctionner en même temps.</p>
<p>Au ${a('/fr/nos-realisations/symposium-entendre-marrakech-2026/','Symposium Entendre 2026')}, au Kenzi Menara Palace, nous avons géré le son, l’éclairage, l’écran LED, la régie vidéo avec plusieurs caméras, le streaming et la traduction simultanée. Une réunion avec deux micros et un écran demande une équipe plus petite.</p>
${duo([[...P.build,'Deux techniciens Master Key montent l’écran LED du Symposium Entendre à Marrakech'],[...P.desk,'Technicien son à la console avant l’ouverture du Symposium Entendre']],'Symposium Entendre 2026 : montage de l’écran LED, puis console son avant l’ouverture.')}
<h3>6. L’accès et l’électricité</h3>
<p>L’heure à laquelle nous pouvons entrer change l’organisation : un montage la veille et un montage en quelques heures ne demandent pas la même équipe. Signalez aussi les escaliers, les longues allées et les horaires de livraison fixés par le lieu.</p>
<p>Les villas, les jardins et les camps du désert demandent souvent un ${a('/fr/services-de-location-de-distribution-electrique-et-de-generateurs/','groupe électrogène ou une distribution électrique')}. Pour un ${a('/fr/nos-realisations/mariage-villa-privee-marrakech/','mariage dans une villa privée')} à Marrakech, en 2026, nous avons fourni les groupes électrogènes pour toute la soirée. Au ${a('/fr/nos-realisations/after-party-scarabeo-camp-agafay/','Scarabeo Camp')}, dans le désert d’Agafay, nous avons fourni la distribution électrique.</p>
<h3>7. La distance</h3>
<p>Nous sommes basés à Marrakech. Ailleurs au Maroc, nous venons avec notre matériel et notre équipe. Ce trajet compte dans l’organisation : indiquez la ville dès votre premier message. À ${a('/fr/location-materiel-audiovisuel-casablanca/','Casablanca')}, nous installons en 24 heures. À ${a('/fr/location-materiel-audiovisuel-agadir-taghazout/','Taghazout')}, près d’Agadir, nous avons équipé le Balderton CEO Retreat en 2026, au Fairmont Taghazout Bay.</p>
<h3>8. Les langues, la captation et le streaming</h3>
<p>La ${a('/fr/traduction-simultanee/','traduction simultanée')} ajoute des cabines, des récepteurs et des casques, et des interprètes si vous n’avez pas les vôtres. Les quantités dépendent du nombre de langues et de participants.</p>
<p>La ${a('/fr/captation-video-streaming/','captation et le streaming')} ajoutent des caméras, une régie vidéo et une connexion à préparer avec le lieu. Les ${a('/fr/nos-realisations/international-biotech-days-marrakech-2025/','International Biotech Days 2025')} étaient traduits en simultané. ${a('/fr/nos-realisations/big-dogs-emea-marrakech-2026/','Big Dogs EMEA 2026')}, au Mövenpick Marrakech, était diffusé en direct.</p>
<h2>Comment maîtriser votre budget</h2>
${ul([
 '<strong>Fixez vos priorités.</strong> Un discours bien entendu passe avant un effet de lumière.',
 '<strong>Utilisez le même matériel deux fois.</strong> Une scène et un écran montés pour la plénière peuvent servir au dîner, si la salle le permet.',
 '<strong>Regroupez vos besoins.</strong> Avec un seul prestataire pour le son, la lumière, l’image et la traduction, il y a un brief, un planning de montage et un interlocuteur.',
 '<strong>Demandez un accès tôt.</strong> Vérifiez avec le lieu à partir de quelle heure le montage peut commencer.',
 '<strong>Donnez votre budget si vous en avez un.</strong> Nous partons du lieu, du programme et de ce montant pour proposer un dispositif.'])}
<h2>Comment comparer deux devis</h2>
<p>Envoyez la même demande à chaque prestataire, puis vérifiez que chaque devis précise :</p>
${ul([
 'les quantités et les dimensions : micros, enceintes, écran, scène ;',
 'la livraison, le montage et le démontage ;',
 'les techniciens présents pendant l’événement, pas seulement à l’installation ;',
 'les essais et les répétitions ;',
 'le groupe électrogène ou la distribution électrique, si le lieu en a besoin.'])}
<p>Si une ligne manque, posez la question avant de comparer les totaux. Pour choisir le prestataire, lisez nos ${a('/fr/choisir-prestataire-audiovisuel-marrakech/','10 points à vérifier')}.</p>
<h2>Questions fréquentes</h2>
<h3>Combien coûte une location audiovisuelle à Marrakech ?</h3>
<p>Nous ne publions pas de prix, car le nombre d’invités ne suffit pas pour en fixer un. Une conférence de 300 personnes avec deux micros et un écran demande peu de matériel. La même conférence traduite, filmée et diffusée en direct en demande beaucoup plus. Nous établissons le devis à partir de votre programme.</p>
<h3>Que comprend une location chez Master Key ?</h3>
<p>Chaque location comprend la livraison, l’installation et des techniciens sur place. Les techniciens qui installent votre matériel le pilotent pendant l’événement, puis le démontent. Pour un projet plus important, nous prenons en charge toute la ${a('/fr/production-technique/','production technique')}, de la conception à la régie.</p>
<h3>Faut-il connaître le matériel avant de demander un devis ?</h3>
<p>Non. Dites-nous ce qui doit se passer : qui parle, ce que l’écran affiche, s’il y a un DJ ou un groupe. Dans le formulaire, vous pouvez répondre « Autre / je ne sais pas encore » pour le besoin et « Je ne sais pas encore » pour les invités. Nous vous proposons ensuite un dispositif.</p>
<h3>Quand faut-il demander le devis ?</h3>
<p>Dès que vous avez une date et un lieu, même provisoires. Nous répondons sous un jour ouvré, par téléphone ou WhatsApp : du lundi au vendredi de 9 h à 17 h, le samedi de 9 h à 12 h. Une demande faite tôt laisse plus de temps pour préparer l’accès, l’électricité et le montage.</p>
<h2>Recevoir votre devis</h2>
<p>Notre formulaire pose une question à la fois : le besoin, le type d’événement, la date, le nombre d’invités, le lieu, puis vos coordonnées. Nous répondons sous un jour ouvré.</p>
${button('/fr/contact/','Demander un devis')}`)}];
module.exports.blocks=blocks;
