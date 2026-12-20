<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('jm_conf_key_valid')) {
  function jm_conf_key_valid($key) {
    return is_string($key) && preg_match('/^[a-z0-9_]+$/', $key) === 1;
  }
}
if (!function_exists('jm_conf_get')) {
  function jm_conf_get($key, $default = null) {
    if (!jm_conf_key_valid($key)) {
      error_log('[jm-conf] clé param invalide (get) : ' . print_r($key, true));
      return $default;
    }
    $result = pwg_query('SELECT value FROM ' . CONFIG_TABLE . ' WHERE param="' . $key . '" LIMIT 1');
    $row    = pwg_db_fetch_assoc($result);
    return $row ? $row['value'] : $default;
  }
}
if (!function_exists('jm_conf_set')) {
  function jm_conf_set($key, $value) {
    if (!jm_conf_key_valid($key)) {
      error_log('[jm-conf] clé param invalide (set) : ' . print_r($key, true));
      return;
    }
    $escaped = pwg_db_real_escape_string($value);
    pwg_query(
      'INSERT INTO ' . CONFIG_TABLE . ' (param,value) VALUES("' . $key . '","' . $escaped . '")'
      . ' ON DUPLICATE KEY UPDATE value="' . $escaped . '"'
    );
  }
}
if (!function_exists('jm_conf_del')) {
  function jm_conf_del($key) {
    if (!jm_conf_key_valid($key)) {
      error_log('[jm-conf] clé param invalide (del) : ' . print_r($key, true));
      return;
    }
    pwg_query('DELETE FROM ' . CONFIG_TABLE . ' WHERE param="' . $key . '"');
  }
}
if (!function_exists('jm_conf_bulk_load')) {
  function jm_conf_bulk_load($raw, array $defaults = array()) {
    $cfg = safe_unserialize($raw);
    if (!is_array($cfg)) {
      $cfg = array();
    }
    return array_replace_recursive($defaults, $cfg);
  }
}
if (!function_exists('jm_conf_merge')) {
  function jm_conf_merge(array $base, array $patch, array $list_keys = array()) {
    $merged = array_replace_recursive($base, $patch);
    foreach ($list_keys as $path) {
      $parts  = explode('.', (string) $path);
      $last   = array_pop($parts);
      $src    = $patch;
      $found  = true;
      foreach ($parts as $p) {
        if (!is_array($src) || !array_key_exists($p, $src)) {
          $found = false;
          break;
        }
        $src = $src[$p];
      }
      if (!$found || !is_array($src) || !array_key_exists($last, $src)) {
        continue;                       
      }
      $value = is_array($src[$last]) ? $src[$last] : array();
      $dst = &$merged;
      foreach ($parts as $p) {
        $dst = &$dst[$p];               
      }
      $dst[$last] = $value;
      unset($dst);
    }
    return $merged;
  }
}
if (!function_exists('jm_conf_pilot')) {
  function jm_conf_pilot($key, $value, $owner) {
    global $conf;
    if (!isset($GLOBALS['jm_conf_piloted']) || !is_array($GLOBALS['jm_conf_piloted'])) {
      $GLOBALS['jm_conf_piloted'] = array();
    }
    if (isset($GLOBALS['jm_conf_piloted'][$key])) {
      $current = $GLOBALS['jm_conf_piloted'][$key]['owner'];
      if ($current !== $owner) {
        error_log('[jm-conf] clé « ' . $key . ' » déjà pilotée par ' . $current . ', pilote ' . $owner . ' refusé');
        return false;
      }
    }
    else {
      $had = is_array($conf) && array_key_exists($key, $conf);
      $GLOBALS['jm_conf_piloted'][$key] = array(
        'raw'   => $had ? $conf[$key] : null,
        'had'   => $had,
        'owner' => $owner,
      );
    }
    $conf[$key] = $value;
    return true;
  }
}
if (!function_exists('jm_conf_raw')) {
  function jm_conf_raw($key, $default = null) {
    global $conf;
    if (isset($GLOBALS['jm_conf_piloted'][$key])) {
      $entry = $GLOBALS['jm_conf_piloted'][$key];
      return $entry['had'] ? $entry['raw'] : $default;
    }
    return (is_array($conf) && array_key_exists($key, $conf)) ? $conf[$key] : $default;
  }
}
if (!function_exists('jm_conf_pilot_owner')) {
  function jm_conf_pilot_owner($key) {
    return isset($GLOBALS['jm_conf_piloted'][$key]) ? $GLOBALS['jm_conf_piloted'][$key]['owner'] : null;
  }
}
if (!function_exists('jm_conf_unpiloted')) {
  function jm_conf_unpiloted(array $conf) {
    if (empty($GLOBALS['jm_conf_piloted']) || !is_array($GLOBALS['jm_conf_piloted'])) {
      return $conf;
    }
    foreach ($GLOBALS['jm_conf_piloted'] as $key => $entry) {
      if ($entry['had']) {
        $conf[$key] = $entry['raw'];
      }
      else {
        unset($conf[$key]);
      }
    }
    return $conf;
  }
}
