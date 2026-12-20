<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
global $lang, $user;
$jm_help_loc = (isset($user['language']) && substr($user['language'], 0, 2) === 'fr') ? 'fr' : 'en';
$jm_help_str = array(
  'fr' => array(
    'jm_help_title'              => 'Aide',
    'jm_help_open_guide'        => "\u{1F4D6} Ouvrir le guide complet",
    'jm_help_overview'          => "\u{1F5FA} Vue d'ensemble",
    'jm_help_tracking'          => "\u{1F4CD} Position actuelle",
    'jm_help_toc'                => 'Table des matières',
    'jm_help_close'              => 'Fermer',
    'jm_help_print'              => 'Imprimer',
    'jm_help_print_section'      => 'Imprimer cette section',
    'jm_help_cover_subtitle'     => "Guide d'utilisation",
    'jm_help_book_toc'           => 'Sommaire',
    'jm_help_book_loading'       => 'Mise en page du livret…',
    'jm_help_book_loading_hint'  => "La mise en page d'un livret recto-verso peut prendre jusqu'à une minute.",
    'jm_help_book_slow_engine'   => "Firefox et les navigateurs du même moteur mettent en page bien plus lentement (plusieurs minutes pour un long guide)\u{202F}: Chrome ou Edge produisent le même livret en quelques secondes.",
    'jm_help_book_benefits_title' => 'Ce que vous obtenez :',
    'jm_help_book_benefit_recto'  => 'un livret prêt pour le recto-verso : chaque chapitre commence sur une page de droite, avec des pages blanches intercalées ;',
    'jm_help_book_benefit_toc'    => 'un sommaire avec le numéro de page de chaque chapitre et de chaque section ;',
    'jm_help_book_benefit_headers' => 'des en-têtes et des numéros de page uniformes, côté extérieur pour la reliure.',
    'jm_help_book_quick_tip'      => 'Pour une impression immédiate, plus simple et moins ordonnée : Ctrl+P (⌘+P sur Mac).',
    'jm_help_book_print'         => 'Imprimer le guide en livret',
    'jm_help_unavailable'        => 'Documentation non disponible.',
    'jm_help_loading'            => 'Chargement…',
    'jm_help_fetch_error'        => 'Impossible de charger la documentation.',
    'jm_help_error_title'        => 'Erreur',
    'jm_help_section_not_found'  => 'Section introuvable',
    'jm_help_drawer_suffix'      => 'aide',
  ),
  'en' => array(
    'jm_help_title'              => 'Help',
    'jm_help_open_guide'        => "\u{1F4D6} Open full guide",
    'jm_help_overview'          => "\u{1F5FA} Overview",
    'jm_help_tracking'          => "\u{1F4CD} Current position",
    'jm_help_toc'                => 'Table of contents',
    'jm_help_close'              => 'Close',
    'jm_help_print'              => 'Print',
    'jm_help_print_section'      => 'Print this section',
    'jm_help_cover_subtitle'     => 'User guide',
    'jm_help_book_toc'           => 'Contents',
    'jm_help_book_loading'       => 'Laying out the booklet…',
    'jm_help_book_loading_hint'  => 'Laying out a double-sided booklet can take up to a minute.',
    'jm_help_book_slow_engine'   => 'Firefox and browsers built on the same engine lay out much more slowly (several minutes for a long guide): Chrome or Edge produce the same booklet in a few seconds.',
    'jm_help_book_benefits_title' => 'What you get:',
    'jm_help_book_benefit_recto'  => 'a booklet ready for double-sided printing: each chapter starts on a right-hand page, with blank pages inserted;',
    'jm_help_book_benefit_toc'    => 'a table of contents with the page number of every chapter and section;',
    'jm_help_book_benefit_headers' => 'consistent running headers and page numbers, on the outer edge for binding.',
    'jm_help_book_quick_tip'      => 'For an immediate, simpler and less structured printout: Ctrl+P (⌘+P on Mac).',
    'jm_help_book_print'         => 'Print the guide as a booklet',
    'jm_help_unavailable'        => 'Documentation not available.',
    'jm_help_loading'            => 'Loading…',
    'jm_help_fetch_error'        => 'Unable to load documentation.',
    'jm_help_error_title'        => 'Error',
    'jm_help_section_not_found'  => 'Section not found',
    'jm_help_drawer_suffix'      => 'help',
  ),
);
foreach ($jm_help_str[$jm_help_loc] as $jm_help_k => $jm_help_v) {
  $lang[$jm_help_k] = $jm_help_v;
}
unset($jm_help_str, $jm_help_loc, $jm_help_k, $jm_help_v);
