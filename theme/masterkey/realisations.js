/**
 * Bloc Réalisations — cross-fading photos per card, category filters (fade), lightbox.
 * No dependency (uses GSAP for the filter fade when available).
 */
(function () {
    'use strict';

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function init(bloc) {
        if (bloc.dataset.mkInit) return;
        bloc.dataset.mkInit = '1';
        var cards = Array.prototype.slice.call(bloc.querySelectorAll('.mk-real-card'));

        /* ---------- 1. Photos cross-fade (only while the card is on screen) ---------- */
        var DELAY = 3200;
        cards.forEach(function (card, i) {
            var slides = card.querySelectorAll('.mk-real-slide');
            if (slides.length < 2 || reduce) return;
            var idx = 0, timer = null, visible = false;

            function next() {
                slides[idx].classList.remove('is-active');
                idx = (idx + 1) % slides.length;
                slides[idx].classList.add('is-active');
            }
            function start() {
                if (timer || !visible || card.hidden) return;
                // offset each card so they don't all change at the same moment
                timer = setTimeout(function tick() { next(); timer = setTimeout(tick, DELAY); }, DELAY / 2 + (i % 3) * 700);
            }
            function stop() { clearTimeout(timer); timer = null; }

            card._mkStart = start; card._mkStop = stop;
            if ('IntersectionObserver' in window) {
                new IntersectionObserver(function (entries) {
                    visible = entries[0].isIntersecting;
                    if (visible) start(); else stop();
                }, { threshold: 0.25 }).observe(card);
            } else { visible = true; start(); }
            document.addEventListener('visibilitychange', function () { if (document.hidden) stop(); else start(); });
        });

        /* ---------- 2. Filters ---------- */
        var buttons = Array.prototype.slice.call(bloc.querySelectorAll('.mk-real-filter'));
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var f = btn.dataset.filter;
                buttons.forEach(function (b) { var on = b === btn; b.classList.toggle('is-active', on); b.setAttribute('aria-pressed', on ? 'true' : 'false'); });

                var show = cards.filter(function (c) { return f === '*' || (' ' + c.dataset.cat + ' ').indexOf(' ' + f + ' ') > -1; });
                var hide = cards.filter(function (c) { return show.indexOf(c) === -1; });
                var gsap = window.gsap;

                function swap() {
                    hide.forEach(function (c) { c.hidden = true; if (c._mkStop) c._mkStop(); });
                    show.forEach(function (c) { c.hidden = false; if (c._mkStart) c._mkStart(); });
                    if (window.ScrollTrigger) window.ScrollTrigger.refresh();
                    if (gsap && !reduce) gsap.fromTo(show, { autoAlpha: 0 }, { autoAlpha: 1, duration: 0.6, stagger: 0.06, ease: 'power2.out', clearProps: 'opacity,visibility' });
                }
                var visibleNow = cards.filter(function (c) { return !c.hidden; });
                if (gsap && !reduce && visibleNow.length) gsap.to(visibleNow, { autoAlpha: 0, duration: 0.25, ease: 'power1.in', onComplete: swap, overwrite: true });
                else swap();
            });
        });

        /* ---------- 2b. Folders (MICE / Weddings / Private parties) ---------- */
        var folderBtns = Array.prototype.slice.call(bloc.querySelectorAll('.mk-real-folder'));
        if (folderBtns.length) {
            var fWrap = bloc.querySelector('.mk-real-folders'), fBar = bloc.querySelector('.mk-real-folderbar'),
                fGrid = bloc.querySelector('.mk-real-grid'), fTitle = bloc.querySelector('.mk-real-folder-title'),
                fEmpty = bloc.querySelector('.mk-real-empty'), fBack = bloc.querySelector('.mk-real-back');
            var toBloc = function () {
                var top = bloc.getBoundingClientRect().top + window.pageYOffset - 120;
                window.scrollTo({ top: top, behavior: reduce ? 'auto' : 'smooth' });
            };
            var openFolder = function (slug, name, scroll) {
                var show = cards.filter(function (c) { return (' ' + c.dataset.cat + ' ').indexOf(' ' + slug + ' ') > -1; });
                cards.forEach(function (c) { var on = show.indexOf(c) > -1; c.hidden = !on; if (!on && c._mkStop) c._mkStop(); });
                fWrap.hidden = true; fBar.hidden = false; fTitle.textContent = name;
                fGrid.hidden = !show.length; fEmpty.hidden = !!show.length;
                if (window.gsap) window.gsap.set(show, { autoAlpha: 1 });
                show.forEach(function (c) { if (c._mkStart) c._mkStart(); });
                if (window.ScrollTrigger) window.ScrollTrigger.refresh();
                if (history.replaceState) history.replaceState(null, '', '#' + slug);
                if (scroll) toBloc();
            };
            var closeFolder = function () {
                fWrap.hidden = false; fBar.hidden = true; fGrid.hidden = true; fEmpty.hidden = true;
                cards.forEach(function (c) { if (c._mkStop) c._mkStop(); });
                if (history.replaceState) history.replaceState(null, '', location.pathname + location.search);
                if (window.ScrollTrigger) window.ScrollTrigger.refresh();
                toBloc();
            };
            folderBtns.forEach(function (b) { b.addEventListener('click', function () { openFolder(b.dataset.folder, b.dataset.name, true); }); });
            fBack.addEventListener('click', closeFolder);
            var hash = location.hash.slice(1);
            folderBtns.forEach(function (b) { if (b.dataset.folder === hash) openFolder(hash, b.dataset.name, false); });
        }

        /* ---------- 3. Lightbox: one gallery per project ---------- */
        if (window.Fancybox && !bloc.dataset.mkFancy) {
            bloc.dataset.mkFancy = '1';
            window.Fancybox.bind('#' + bloc.id + ' [data-fancybox]', { Thumbs: false, groupAttr: 'data-fancybox' });
        }

        /* ---------- 4. Cards fade in on scroll ---------- */
        if (window.gsap && window.ScrollTrigger && !reduce) {
            window.gsap.set(cards, { autoAlpha: 0 });
            window.ScrollTrigger.batch(cards, {
                start: 'top 92%', once: true,
                onEnter: function (b) { window.gsap.to(b, { autoAlpha: 1, duration: 0.9, stagger: 0.12, ease: 'power2.out', clearProps: 'opacity,visibility' }); }
            });
        }
    }

    function boot() { Array.prototype.forEach.call(document.querySelectorAll('.bloc-realisations'), init); }
    // deferred scripts run before DOMContentLoaded: wait for it so GSAP / Fancybox are loaded
    if (document.readyState === 'complete') boot();
    else { document.addEventListener('DOMContentLoaded', boot); window.addEventListener('load', boot); }
})();
