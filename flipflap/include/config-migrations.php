<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
require_once dirname(__FILE__) . '/constants.php';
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
      require_once $p; return true;
    }
    return false;
  }
}
jm_boot_require_one('jm-migration-guard.php', dirname(__FILE__));
if (!function_exists('flipflap_migration_registry')) {
  function flipflap_migration_registry() {
    return array();
  }
}
if (!function_exists('flipflap_migration_get_conf')) {
  function flipflap_migration_get_conf($key, $default = null) {
    return conf_get_param($key, $default);
  }
}
if (!function_exists('flipflap_migration_set_conf')) {
  function flipflap_migration_set_conf($key, $value) {
    conf_update_param($key, $value, true);
  }
}
if (!function_exists('flipflap_migration_cfg')) {
  function flipflap_migration_cfg() {
    return array(
      'get_conf'    => 'flipflap_migration_get_conf',
      'set_conf'    => 'flipflap_migration_set_conf',
      'conf_prefix' => defined('FLIPFLAP_CONF_PREFIX') ? FLIPFLAP_CONF_PREFIX : 'flipflap',
      'registry'    => flipflap_migration_registry(),
      'help_url'         => FLIPFLAP_REPO_URL,
      'plugin_label'     => FLIPFLAP_NAME,
      'plugin_menu_path' => 'Extensions → Plugins',
    );
  }
}
