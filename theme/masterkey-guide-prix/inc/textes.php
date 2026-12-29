<?php
/**
 * Ce que l'extension écrit : les deux articles (articles.json, fait depuis content/articles-2026-12-29-prix.js)
 * et les phrases à changer dans six pages existantes.
 */

defined('ABSPATH') || exit;

/** Les deux articles : titre, adresse, titre et description Google, contenu en blocs. */
function mkgp_articles() {
    static $articles = null;
    if ($articles === null) $articles = json_decode((string) file_get_contents(MKGP_DIR . 'articles.json'), true) ?: [];
    return $articles;
}

/** Guides déjà en ligne : le nouveau prend le même auteur et la même rubrique. */
function mkgp_models() {
    return ['en' => 2208, 'fr' => 2210]; // « How to choose an AV company », « Choisir son prestataire audiovisuel »
}

/** Lien vers le guide, dans la langue de la page. */
function mkgp_link($lang, $text) {
    $base = $lang === 'fr' ? 'https://www.masterkey.ma/fr/' : 'https://www.masterkey.ma/';
    return '<a href="' . $base . mkgp_articles()[$lang]['slug'] . '/">' . $text . '</a>';
}

/** Les phrases à changer : page => [adresse, nom affiché, liste de [ce qu'on voit dans le tableau, phrase actuelle, nouvelle phrase]]. */
function mkgp_changes() {
    $nb = "\u{00A0}"; // espace insécable devant « : » en français
    return [
        1843 => ['location-av', 'Location AV (français)', [
            ['Lien vers le guide', 'Les tarifs sont établis sur devis, selon le matériel, la durée et le lieu.',
                'Les tarifs sont établis sur devis, selon le matériel, la durée et le lieu. ' . mkgp_link('fr', 'Voir les 8 facteurs qui font varier le prix') . '.'],
            ['Phrase corrigée', 'Depuis 2016, nous équipons 30 à 40 événements par an',
                'À Marrakech depuis 2016, Master Key équipe aujourd’hui 30 à 40 événements par an'],
        ]],
        1838 => ['av-hire', 'AV hire (anglais)', [
            ['Lien vers le guide', 'Prices are quoted on request, depending on the equipment, duration and venue.',
                'Prices are quoted on request, depending on the equipment, duration and venue. ' . mkgp_link('en', 'See the 8 factors that change your quote') . '.'],
            ['Phrase corrigée', 'Since 2016 we have equipped 30 to 40 events a year',
                'In Marrakech since 2016, Master Key now equips 30 to 40 events a year'],
        ]],
        1045 => ['contact', 'Contact (français)', [
            ['Lien vers le guide', 'Les tarifs sont établis sur devis.',
                "Les tarifs sont établis sur devis{$nb}: voir " . mkgp_link('fr', 'ce qui fait varier le prix d’une location') . '.'],
        ]],
        865 => ['contact-us', 'Contact (anglais)', [
            ['Lien vers le guide', 'Prices are quoted on request.',
                'Prices are quoted on request: see ' . mkgp_link('en', 'what changes the cost of AV hire') . '.'],
        ]],
        2210 => ['choisir-prestataire-audiovisuel-marrakech', 'Guide « Choisir son prestataire »', [
            ['Lien vers le guide', 'Comparez ce qui est compris, pas seulement le prix.',
                "Comparez ce qui est compris, pas seulement le prix{$nb}: voir " . mkgp_link('fr', 'ce qui fait varier le prix') . '.'],
        ]],
        2208 => ['how-to-choose-av-company-marrakech', 'Guide « How to choose » (anglais)', [
            ['Lien vers le guide', 'Compare what is included, not only the price.',
                'Compare what is included, not only the price: see ' . mkgp_link('en', 'what changes the price') . '.'],
        ]],
    ];
}
