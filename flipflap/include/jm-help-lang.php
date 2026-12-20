<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
if (!function_exists('jm_help_lang')) {
  function jm_help_lang($language, $docs_dir) {
    $lang = ((string) $language !== '') ? substr((string) $language, 0, 2) : 'en';
    if (file_exists($docs_dir . '/help-manifest-' . $lang . '.json')) {
      return $lang;
    }
    if (file_exists($docs_dir . '/help-manifest-en.json')) {
      return 'en';
    }
    $dispo = glob($docs_dir . '/help-manifest-*.json');
    return $dispo ? substr(basename($dispo[0], '.json'), strlen('help-manifest-')) : 'en';
  }
}
