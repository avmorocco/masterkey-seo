/*
 * Devis en étapes (Master Key Audiovisual) : une question à la fois, réponses en un clic,
 * coordonnées seulement à la fin.
 *
 * S'ajoute par-dessus les formulaires Contact Form 7 876 (EN) et 1044 (FR) sans les modifier :
 * les réponses remplissent les champs existants « objet » et « message », puis le formulaire CF7
 * habituel est envoyé (même e-mail, même anti-spam WP Armour, même événement GTM
 * gtm4wp.contactForm7MailSent → generate_lead). Sans JavaScript, le formulaire d'origine reste affiché.
 */
(function () {
  'use strict';

  var TEXT = {
    fr: {
      steps: [
        { key: 'besoin', q: 'De quoi avez-vous besoin ?', opts: [
          ['Sonorisation', "Location d'AV"], ['Écran LED', "Location d'AV"], ['Éclairage', "Location d'AV"],
          ['Scène et structures', "Location d'AV"], ['Traduction simultanée', 'Traduction simultanée'],
          ['Captation et streaming', "Location d'AV"], ['Production technique complète', "Production d'événements"],
          ['Autre / je ne sais pas encore', "Production d'événements"]] },
        { key: 'type', q: "Quel type d'événement ?", opts: [
          ['Conférence ou séminaire'], ['Congrès', 'Congrès'], ['Mariage'], ['Dîner de gala ou soirée'],
          ['Concert ou festival'], ['Autre']] },
        { key: 'quand', q: "C'est pour quand ?", opts: [
          ['Dans moins d’un mois'], ['Dans 1 à 3 mois'], ['Dans plus de 3 mois'], ['Date pas encore fixée']] },
        { key: 'invites', q: "Combien d'invités ?", opts: [
          ['Moins de 100'], ['100 à 300'], ['300 à 1 000'], ['Plus de 1 000'], ['Je ne sais pas encore']] },
        { key: 'lieu', q: 'Où aura lieu l’événement ?', opts: [
          ['Marrakech'], ['Agadir ou Taghazout'], ['Casablanca'], ['Rabat'], ['Autre ville au Maroc']] }
      ],
      labels: { besoin: 'Besoin', type: 'Événement', quand: 'Quand', invites: 'Invités', lieu: 'Lieu' },
      last: 'Dernière étape : où vous envoyer le devis ?',
      lastHint: 'Nous répondons sous un jour ouvré, par téléphone ou WhatsApp.',
      message: 'Votre demande (vous pouvez ajouter la date exacte, le lieu, des précisions)',
      back: '← Retour', step: 'Étape', of: 'sur', restart: 'Recommencer',
      head: 'Demande de devis :', sep: ' : ', wa: 'Envoyer aussi ma demande sur WhatsApp',
      thanks: 'Merci, votre demande est envoyée. Nous vous répondons sous un jour ouvré.'
    },
    en: {
      steps: [
        { key: 'besoin', q: 'What do you need?', opts: [
          ['Sound system', 'AV Hire'], ['LED screen', 'AV Hire'], ['Lighting', 'AV Hire'],
          ['Stage and structures', 'AV Hire'], ['Simultaneous translation', 'Simultaneous Translation'],
          ['Video capture and streaming', 'AV Hire'], ['Full technical production', 'Event Production'],
          ['Other / not sure yet', 'Event Production']] },
        { key: 'type', q: 'What kind of event?', opts: [
          ['Conference or seminar'], ['Congress', 'Congress'], ['Wedding'], ['Gala dinner or party'],
          ['Concert or festival'], ['Other']] },
        { key: 'quand', q: 'When is it?', opts: [
          ['Within a month'], ['In 1 to 3 months'], ['In more than 3 months'], ['Date not set yet']] },
        { key: 'invites', q: 'How many guests?', opts: [
          ['Under 100'], ['100 to 300'], ['300 to 1,000'], ['Over 1,000'], ['Not sure yet']] },
        { key: 'lieu', q: 'Where is the event?', opts: [
          ['Marrakech'], ['Agadir or Taghazout'], ['Casablanca'], ['Rabat'], ['Another city in Morocco']] }
      ],
      labels: { besoin: 'Need', type: 'Event', quand: 'When', invites: 'Guests', lieu: 'Location' },
      last: 'Last step: where should we send your quote?',
      lastHint: 'We reply within one working day, by phone or WhatsApp.',
      message: 'Your request (add the exact date, venue or any detail)',
      back: '← Back', step: 'Step', of: 'of', restart: 'Start again',
      head: 'Quote request:', sep: ': ', wa: 'Also send my request on WhatsApp',
      thanks: 'Thank you, your request has been sent. We reply within one working day.'
    }
  };
  var WHATSAPP = '212661343689';

  function track(step, value) {
    try { (window.dataLayer = window.dataLayer || []).push({ event: 'mk_devis_etape', mk_etape: step, mk_reponse: value || '' }); } catch (e) {}
  }

  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text != null) n.textContent = text;
    return n;
  }

  function enhance(form) {
    if (form.getAttribute('data-mk-etapes')) return;
    var wrap = form.closest('.wpcf7');
    var id = wrap && wrap.getAttribute('data-wpcf7-id');
    if (id !== '876' && id !== '1044') return;
    var objet = form.querySelector('select[name="objet"]');
    var message = form.querySelector('textarea[name="message"]');
    var body = form.querySelector('.content-form-contact');
    if (!objet || !message || !body) return;
    form.setAttribute('data-mk-etapes', '1');

    var T = id === '1044' ? TEXT.fr : TEXT.en;
    var total = T.steps.length + 1;
    var answers = {};
    var objetValue = '';
    var current = 0;

    var box = el('div', 'mk-etapes');
    var progress = el('div', 'mk-etapes__progress');
    var bar = el('span', 'mk-etapes__bar');
    progress.appendChild(bar);
    var count = el('p', 'mk-etapes__count');
    var question = el('p', 'mk-etapes__q');
    question.setAttribute('tabindex', '-1');
    var choices = el('div', 'mk-etapes__choices');
    var nav = el('div', 'mk-etapes__nav');
    var back = el('button', 'mk-etapes__back', T.back);
    back.type = 'button';
    nav.appendChild(back);
    box.appendChild(progress);
    box.appendChild(count);
    box.appendChild(question);
    box.appendChild(choices);
    box.appendChild(nav);
    body.parentNode.insertBefore(box, body);

    // Final step: the original CF7 fields, minus the subject select (filled from the answers).
    var objetGroup = objet.closest('.form-group');
    if (objetGroup) objetGroup.style.display = 'none';
    var lastTitle = el('p', 'mk-etapes__q mk-etapes__last', T.last);
    lastTitle.setAttribute('tabindex', '-1');
    var lastHint = el('p', 'mk-etapes__hint', T.lastHint);
    body.insertBefore(lastHint, body.firstChild);
    body.insertBefore(lastTitle, lastHint);
    var msgLabel = el('label', 'mk-etapes__label', T.message);
    var msgGroup = message.closest('.form-group');
    if (msgGroup) msgGroup.insertBefore(msgLabel, msgGroup.firstChild);
    message.setAttribute('rows', '5');

    function summary() {
      var lines = [T.head];
      T.steps.forEach(function (s) { if (answers[s.key]) lines.push('- ' + T.labels[s.key] + T.sep + answers[s.key]); });
      return lines.join('\n');
    }

    function render() {
      var isLast = current >= T.steps.length;
      box.classList.toggle('mk-etapes--done', isLast);
      body.classList.toggle('mk-etapes--hidden', !isLast);
      bar.style.width = Math.round(((current + (isLast ? 1 : 0)) / total) * 100) + '%';
      count.textContent = T.step + ' ' + (current + 1) + ' ' + T.of + ' ' + total;
      back.style.visibility = current > 0 ? 'visible' : 'hidden';
      choices.innerHTML = '';
      if (isLast) {
        question.textContent = '';
        var picked = el('p', 'mk-etapes__recap', T.steps.map(function (s) { return answers[s.key]; }).filter(Boolean).join(' · '));
        choices.appendChild(picked);
        if (!message.value || message.getAttribute('data-mk-auto') === message.value) {
          message.value = summary() + '\n';
          message.setAttribute('data-mk-auto', message.value);
        }
        objet.value = objetValue;
        lastTitle.focus({ preventScroll: true });
        return;
      }
      var s = T.steps[current];
      question.textContent = s.q;
      s.opts.forEach(function (o) {
        var b = el('button', 'mk-etapes__choice', o[0]);
        b.type = 'button';
        if (answers[s.key] === o[0]) b.classList.add('is-selected');
        b.addEventListener('click', function () {
          answers[s.key] = o[0];
          if (o[1] && s.key === 'besoin') objetValue = o[1];
          track(s.key, o[0]);
          current++;
          render();
        });
        choices.appendChild(b);
      });
      if (current > 0) question.focus({ preventScroll: true });
    }

    back.addEventListener('click', function () {
      if (current > 0) { current--; render(); }
    });

    // Some subject values come from step 2 (Congress); keep the most specific one.
    function resolveObjet() {
      var fromType = T.steps[1].opts.filter(function (o) { return o[0] === answers.type && o[1]; })[0];
      if (fromType) objetValue = fromType[1];
      if (!objetValue) objetValue = objet.options[objet.options.length > 1 ? 1 : 0].value;
      objet.value = objetValue;
    }
    form.addEventListener('submit', resolveObjet, true);
    var submit = form.querySelector('.wpcf7-submit');
    if (submit) submit.addEventListener('click', resolveObjet, true);

    // After a successful send: offer WhatsApp with the same summary, then allow a new request.
    if (wrap) wrap.addEventListener('wpcf7mailsent', function () {
      track('envoye', answers.besoin);
      var text = summary();
      body.classList.add('mk-etapes--hidden');
      box.classList.add('mk-etapes--sent');
      count.textContent = '';
      bar.style.width = '100%';
      back.style.visibility = 'hidden';
      question.textContent = T.thanks;
      choices.innerHTML = '';
      var done = el('div', 'mk-etapes__sent');
      var wa = el('a', 'mk-etapes__wa', T.wa);
      wa.href = 'https://wa.me/' + WHATSAPP + '?text=' + encodeURIComponent(text);
      wa.target = '_blank';
      wa.rel = 'noopener';
      var again = el('button', 'mk-etapes__back', T.restart);
      again.type = 'button';
      again.addEventListener('click', function () {
        answers = {}; objetValue = ''; current = 0;
        message.value = ''; message.removeAttribute('data-mk-auto');
        box.classList.remove('mk-etapes--sent');
        done.remove(); render();
      });
      done.appendChild(wa);
      done.appendChild(again);
      box.appendChild(done);
      question.focus({ preventScroll: true });
    });

    render();
  }

  function init() {
    var forms = document.querySelectorAll('.wpcf7 form.wpcf7-form');
    for (var i = 0; i < forms.length; i++) enhance(forms[i]);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
