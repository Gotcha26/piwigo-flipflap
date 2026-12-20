<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
global $lang, $user;
$jm_maint_loc = (isset($user['language']) && substr($user['language'], 0, 2) === 'fr') ? 'fr' : 'en';
$jm_maint_cat = array(
  'fr' => array(
    'jm_maint_section_label'     => 'Maintenance & options avancées',
    'jm_maint_group_maintenance' => 'Maintenance',
    'jm_maint_group_advanced'    => 'Options avancées',
    'jm_maint_accordion_mode_label'      => 'Comportement des accordéons',
    'jm_maint_desc_accordion_mode'       => "Choisissez comment les sections se comportent à l'ouverture.",
    'jm_maint_tp_accordion_mode'         => "Accordéon unique : ouvrir une section referme automatiquement les autres.\n"
                                          . "Conserver ouvert : chaque section garde son état indépendamment.\n"
                                          . "Tout ouvrir : force toutes les sections ouvertes (utile pour les captures d'écran).\n"
                                          . "Ce réglage est stocké dans votre navigateur (localStorage).",
    'jm_maint_accordion_mode_single'     => 'Accordéon unique',
    'jm_maint_accordion_mode_keep_open'  => 'Conserver ouvert',
    'jm_maint_accordion_mode_expand_all' => 'Tout ouvrir',
    'jm_maint_reset_label'               => 'Réinitialiser les réglages',
    'jm_maint_reset_desc'                => 'Remet tous les réglages de cette extension à leurs valeurs par défaut.',
    'jm_maint_reset_tip'                 => "Restaure l'intégralité des réglages à leur valeur d'origine. "
                                          . 'Le contenu que vous avez saisi vous-même (ex. CSS personnalisé) est conservé.',
    'jm_maint_reset_unavailable_tip'     => "Cette extension n'a pas encore de réglages à réinitialiser.",
    'jm_maint_reset_cancel'              => 'Annuler',
    'jm_maint_export_import_label'       => 'Export / Import de la configuration',
    'jm_maint_export_import_desc'        => 'Sauvegarde et restauration des réglages, dans un fichier JSON.',
    'jm_maint_export_import_tip'         => "Exporte les réglages dans un fichier JSON téléchargeable, à réimporter plus tard ou sur un autre site.",
    'jm_maint_export_btn'                => 'Exporter',
    'jm_maint_import_btn'                => 'Importer',
  ),
  'en' => array(
    'jm_maint_section_label'     => 'Maintenance & advanced options',
    'jm_maint_group_maintenance' => 'Maintenance',
    'jm_maint_group_advanced'    => 'Advanced options',
    'jm_maint_accordion_mode_label'      => 'Accordion behaviour',
    'jm_maint_desc_accordion_mode'       => 'Choose how sections behave when opened.',
    'jm_maint_tp_accordion_mode'         => "Single accordion: opening a section automatically closes the others.\n"
                                          . "Keep open: each section keeps its own state independently.\n"
                                          . "Expand all: forces every section open (useful for screenshots).\n"
                                          . "This setting is stored in your browser (localStorage).",
    'jm_maint_accordion_mode_single'     => 'Single accordion',
    'jm_maint_accordion_mode_keep_open'  => 'Keep open',
    'jm_maint_accordion_mode_expand_all' => 'Expand all',
    'jm_maint_reset_label'               => 'Reset settings',
    'jm_maint_reset_desc'                => "Restores this extension's settings to their default values.",
    'jm_maint_reset_tip'                 => 'Restores every setting to its original value. '
                                          . 'Content you typed yourself (e.g. custom CSS) is kept.',
    'jm_maint_reset_unavailable_tip'     => "This extension doesn't have any resettable settings yet.",
    'jm_maint_reset_cancel'              => 'Cancel',
    'jm_maint_export_import_label'       => 'Export / Import configuration',
    'jm_maint_export_import_desc'        => 'Back up and restore settings, as a JSON file.',
    'jm_maint_export_import_tip'         => 'Exports settings to a downloadable JSON file, to re-import later or on another site.',
    'jm_maint_export_btn'                => 'Export',
    'jm_maint_import_btn'                => 'Import',
  ),
);
foreach ($jm_maint_cat['fr'] as $jm_k => $jm_fr) {
  $lang[$jm_k] = (isset($jm_maint_cat[$jm_maint_loc][$jm_k]) && $jm_maint_cat[$jm_maint_loc][$jm_k] !== '')
    ? $jm_maint_cat[$jm_maint_loc][$jm_k]
    : $jm_fr;
}
