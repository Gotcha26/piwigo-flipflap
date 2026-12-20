<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!defined('JM_SELFUPDATE_SPINNER_MIN_MS')) define('JM_SELFUPDATE_SPINNER_MIN_MS', 4000);
if (!defined('JM_UPGRADE_CACHE_TTL'))         define('JM_UPGRADE_CACHE_TTL',         6 * 3600);
if (!defined('JM_PURCHASE_PENDING_THROTTLE')) define('JM_PURCHASE_PENDING_THROTTLE', 3600);
if (!defined('JM_PURCHASE_PENDING_GRACE'))    define('JM_PURCHASE_PENDING_GRACE',    7200);
if (!function_exists('jm_plugin_version')) {
  function jm_plugin_version($id, $main_file, $fallback = '?') {
    if (isset($GLOBALS['pwg_loaded_plugins'][$id]['version'])) {
      return $GLOBALS['pwg_loaded_plugins'][$id]['version'];
    }
    $fh = is_readable($main_file) ? @fopen($main_file, 'r') : false;
    if ($fh === false) {
      return $fallback;
    }
    $version = null;
    for ($i = 0; $i < 11 && ($line = fgets($fh)) !== false; $i++) {
      if ($i >= 2 && preg_match('/Version:\s*([\w.-]+)/', $line, $m)) {
        $version = $m[1];
        break;
      }
    }
    fclose($fh);
    return $version !== null ? $version : $fallback;
  }
}
