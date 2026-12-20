<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
require_once dirname(__FILE__) . '/include/constants.php';
class flipflap_maintain extends PluginMaintain {
  function install($plugin_version, &$errors = array()) {
  }
  function activate($plugin_version, &$errors = array()) {
    $this->runPendingMigrations();
    $this->ensureVendorStore();
  }
  function deactivate() {
  }
  function update($old_version, $new_version, &$errors = array()) {
    $this->runPendingMigrations();
    $this->ensureVendorStore();
  }
  function uninstall() {
    $this->requireCommon('jm-config-purge.php');
    if (function_exists('jm_purge_plugin_config')) {
      jm_purge_plugin_config(FLIPFLAP_CONF_PREFIX . '_');
    } elseif (function_exists('conf_delete_param')) {
      conf_delete_param(FLIPFLAP_STATE_KEY);
    }
  }
  private function requireCommon($nom) {
    if (!function_exists('jm_boot_require_one')
        && is_readable(dirname(__FILE__) . '/include/jm-boot.php')) {
      require_once dirname(__FILE__) . '/include/jm-boot.php';
    }
    return function_exists('jm_boot_require_one')
      && jm_boot_require_one($nom, dirname(__FILE__) . '/include');
  }
  private function runPendingMigrations() {
    $this->loadMigrations();
    if (function_exists('jm_migration_run_pending') && function_exists('flipflap_migration_cfg')) {
      jm_migration_run_pending(flipflap_migration_cfg());
    }
  }
  private function loadMigrations() {
    $registry = dirname(__FILE__) . '/include/config-migrations.php';
    if (is_readable($registry)) {
      require_once $registry;
    }
  }
  private function ensureVendorStore() {
    if (!function_exists('jm_boot_require_one')
        && is_readable(dirname(__FILE__) . '/include/jm-boot.php')) {
      require_once dirname(__FILE__) . '/include/jm-boot.php';
    }
    if (!function_exists('jm_boot_require_one')) {
      return;
    }
    $inc = dirname(__FILE__) . '/include';
    if (!jm_boot_require_one('jm-vendor-pins.php', $inc)
        || !jm_boot_require_one('jm-vendor.php', $inc)
        || !function_exists('jm_vendor_ensure')) {
      return;
    }
    jm_vendor_ensure();
  }
}
