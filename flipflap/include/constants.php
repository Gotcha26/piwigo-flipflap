<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('jm_boot_require_one')) {
  $_jm_boot = dirname(__FILE__) . '/jm-boot.php';
  if (is_readable($_jm_boot)) {
    require_once $_jm_boot;
  }
  unset($_jm_boot);
}
if (!function_exists('jm_boot_require_one')) {
  function jm_boot_require_one($n, $d, $c = array()) {
    $p = rtrim($d, '/\\') . '/' . $n;
    if (is_readable($p)) {
      require_once $p;
      return true;
    }
    return false;
  }
}
jm_boot_require_one('jm-constants.php', dirname(__FILE__));
if (!defined('FLIPFLAP_ID')) {
  define('FLIPFLAP_ID', basename(dirname(__DIR__)));
}
if (!defined('FLIPFLAP_NAME')) {
  define('FLIPFLAP_NAME', 'flipflap');
}
if (!defined('FLIPFLAP_PATH')) {
  define('FLIPFLAP_PATH', PHPWG_PLUGINS_PATH . basename(dirname(__DIR__)) . '/');
}
if (!defined('FLIPFLAP_PLUGIN_URL')) {
  define('FLIPFLAP_PLUGIN_URL', get_root_url() . 'plugins/' . basename(dirname(__DIR__)) . '/');
}
if (!defined('FLIPFLAP_VERSION')) {
  $_ff_id = basename(dirname(__DIR__));
  define('FLIPFLAP_VERSION',
    function_exists('jm_plugin_version')
      ? jm_plugin_version($_ff_id, dirname(__DIR__) . '/main.inc.php', '0')
      : (isset($GLOBALS['pwg_loaded_plugins'][$_ff_id]['version']) ? $GLOBALS['pwg_loaded_plugins'][$_ff_id]['version'] : '0'));
  unset($_ff_id);
}
if (!defined('FLIPFLAP_CONF_PREFIX')) {
  define('FLIPFLAP_CONF_PREFIX', 'flipflap');
}
if (!defined('FLIPFLAP_SHORT_PREFIX')) {
  define('FLIPFLAP_SHORT_PREFIX', 'ff');
}
if (!defined('FLIPFLAP_STATE_KEY')) {
  define('FLIPFLAP_STATE_KEY', FLIPFLAP_CONF_PREFIX . '_state');
}
if (!defined('FLIPFLAP_REPO_URL')) {
  define('FLIPFLAP_REPO_URL', 'https://github.com/Gotcha26/piwigo-flipflap');
}
if (!defined('FLIPFLAP_PRODUCT_SLUG')) {
  define('FLIPFLAP_PRODUCT_SLUG', 'flipflap');
}
