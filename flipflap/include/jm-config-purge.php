<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('jm_purge_plugin_config_resolve_keys')) {
  function jm_purge_plugin_config_resolve_keys(array $all_params, $prefix, array $extra_keys = array(), array $exceptions = array()) {
    if (!is_string($prefix) || $prefix === '') {
      error_log('[jm-config-purge] préfixe vide ou invalide — purge annulée : ' . print_r($prefix, true));
      return array();
    }
    $matched = array();
    foreach ($all_params as $param) {
      if (is_string($param) && strpos($param, $prefix) === 0) {
        $matched[] = $param;
      }
    }
    $matched = array_values(array_unique(array_merge($matched, $extra_keys)));
    return array_values(array_diff($matched, $exceptions));
  }
}
if (!function_exists('jm_purge_plugin_config')) {
  function jm_purge_plugin_config($prefix, array $extra_keys = array(), array $exceptions = array()) {
    if (!is_string($prefix) || $prefix === '') {
      error_log('[jm-config-purge] préfixe vide ou invalide — purge annulée : ' . print_r($prefix, true));
      return 0;
    }
    $all_params = array();
    $result = pwg_query('SELECT param FROM ' . CONFIG_TABLE);
    while ($row = pwg_db_fetch_assoc($result)) {
      $all_params[] = $row['param'];
    }
    $keys = jm_purge_plugin_config_resolve_keys($all_params, $prefix, $extra_keys, $exceptions);
    if (empty($keys)) {
      return 0;
    }
    $escaped = array();
    foreach ($keys as $key) {
      if (!is_string($key) || preg_match('/^[A-Za-z0-9_]+$/', $key) !== 1) {
        error_log('[jm-config-purge] clé param invalide ignorée : ' . print_r($key, true));
        continue;
      }
      $escaped[] = '"' . pwg_db_real_escape_string($key) . '"';
    }
    if (empty($escaped)) {
      return 0;
    }
    pwg_query('DELETE FROM ' . CONFIG_TABLE . ' WHERE param IN (' . implode(',', $escaped) . ')');
    return count($escaped);
  }
}
