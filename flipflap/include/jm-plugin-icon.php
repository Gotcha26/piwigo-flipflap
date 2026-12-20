<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('jm_plugin_icon_classes')) {
  function jm_plugin_icon_classes(array $header) {
    static $signales = array();
    $slug = isset($header['icon']) ? $header['icon'] : null;
    if (is_string($slug) && preg_match('/^[a-z][a-z0-9]*$/', $slug) === 1) {
      return 'jm-plugin-icon jm-plugin-icon--' . $slug;
    }
    $vu = is_string($slug) ? "'" . $slug . "'" : gettype($slug);
    if (!isset($signales[$vu])) {
      $signales[$vu] = true;
      error_log('[jm-plugin-icon] slug d\'icône absent ou invalide dans header.icon (' . $vu
        . ') : entrée de menubar sans icône');
    }
    return '';
  }
}
