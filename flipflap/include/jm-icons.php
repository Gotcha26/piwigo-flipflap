<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!isset($GLOBALS['JM_ICONS_TABLE'])) {
  $GLOBALS['JM_ICONS_TABLE'] = array(
    'success' => '&#10003;',
    'warning' => '&#9888;',
    'error'   => '&#10007;',
    'info'    => '&#8505;',
    'pending' => '&#8776;',
  );
}
if (!function_exists('jm_icon')) {
  function jm_icon($key) {
    if (!isset($GLOBALS['JM_ICONS_TABLE'][$key])) {
      trigger_error('jm_icon(): unknown status key "' . $key . '", falling back to "info"', E_USER_WARNING);
      $key = 'info';
    }
    return $GLOBALS['JM_ICONS_TABLE'][$key];
  }
}
if (!function_exists('jm_icons_register_modifier')) {
  function jm_icons_register_modifier($template) {
    static $registered_on = array();
    if (is_object($template) && isset($template->smarty) && is_object($template->smarty)) {
      $hash = spl_object_hash($template->smarty);
      if (isset($registered_on[$hash])) {
        return;
      }
      $template->smarty->registerPlugin('modifier', 'jm_icon', 'jm_icon');
      $registered_on[$hash] = true;
    }
  }
}
if (!function_exists('jm_icons_table')) {
  function jm_icons_table() {
    return $GLOBALS['JM_ICONS_TABLE'];
  }
}
if (!function_exists('jm_icons_json')) {
  function jm_icons_json() {
    return json_encode($GLOBALS['JM_ICONS_TABLE']);
  }
}
