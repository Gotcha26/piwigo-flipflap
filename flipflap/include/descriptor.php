<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
require_once dirname(__FILE__) . '/constants.php';
if (!function_exists('flipflap_asset_path')) {
  function flipflap_asset_path($rel) {
    static $opts = array('css_family' => true);
    if (function_exists('jm_asset_path')) {
      return 'plugins/' . FLIPFLAP_ID . '/' . jm_asset_path(dirname(__DIR__), $rel, $opts);
    }
    return 'plugins/' . FLIPFLAP_ID . '/' . $rel;
  }
}
if (!function_exists('flipflap_asset')) {
  function flipflap_asset($rel) {
    static $opts = array('css_family' => true, 'with_version' => true);
    if (function_exists('jm_asset_url')) {
      return jm_asset_url(FLIPFLAP_PLUGIN_URL, dirname(__DIR__), $rel, $opts);
    }
    return FLIPFLAP_PLUGIN_URL . $rel;
  }
}
if (!function_exists('flipflap_descriptor')) {
  function flipflap_descriptor() {
    return array(
      'conf_prefix' => FLIPFLAP_CONF_PREFIX,
      'slug' => FLIPFLAP_PRODUCT_SLUG,
      'header' => array(
        'partial'  => dirname(__DIR__) . '/template/jm-header.tpl',
        'icon'     => 'ff',
        'title'    => FLIPFLAP_NAME,
        'version'  => FLIPFLAP_VERSION,
        'subtitle' => l10n('flipflap_subtitle'),
      ),
      'support' => array(
        'repo'            => FLIPFLAP_REPO_URL,
        'wiki_url'        => FLIPFLAP_REPO_URL . '/wiki',
        'diag_id'         => FLIPFLAP_ID,
        'diag_name'       => FLIPFLAP_NAME,
        'accordion_group' => 'flipflap-global',
      ),
      'update' => array(
        'slug' => FLIPFLAP_PRODUCT_SLUG,
        'dir'  => dirname(__DIR__),
        'type' => 'plugin',
        'eid'  => 1108,
      ),
      'credits' => array(
        'since'        => 2026,
        'plugin_url'   => FLIPFLAP_PLUGIN_URL,
        'technologies' => array('php', 'js', 'scss', 'smarty', 'node', 'git', 'vscode', 'anthropic'),
        'components'   => array(
          'simple-icons',
          'outfit',
          'source-sans-3',
          'pagedjs',
          'mermaid',
          'marked-js',
        ),
      ),
      'diag_snapshot' => 'flipflap_diag_snapshot',
    );
  }
}
if (!function_exists('flipflap_diag_snapshot')) {
  function flipflap_diag_snapshot() {
    require_once dirname(__FILE__) . '/repository.php';
    $state = flipflap_state_load();
    if ($state === null) {
      return array('state' => 'aucun');
    }
    $frozen = flipflap_state_frozen_ids($state);
    return array(
      'created_on' => date('c', $state['created_on']),
      'updated_on' => date('c', $state['updated_on']),
      'plugins'    => implode(', ', flipflap_state_ids($state)),
      'ne_pas_reveiller' => $frozen ? implode(', ', $frozen) : 'aucun',
    );
  }
}
if (!function_exists('flipflap_js_strings')) {
  function flipflap_js_strings() {
    $keys = array(
      'flipflap_progress',
      'flipflap_toast_off_start', 'flipflap_toast_on_start',
      'flipflap_report_off_done_one', 'flipflap_report_off_done_many',
      'flipflap_report_on_done_one', 'flipflap_report_on_done_many',
      'flipflap_report_failures_one', 'flipflap_report_failures_many',
      'flipflap_report_failed', 'flipflap_report_missing', 'flipflap_report_new', 'flipflap_report_frozen',
      'flipflap_freeze_gone', 'flipflap_freeze_failed',
      'flipflap_report_kept_one', 'flipflap_report_kept_many', 'flipflap_report_skipped',
      'flipflap_error_fatal', 'flipflap_error_unclear',
      'flipflap_error_action', 'flipflap_error_render', 'flipflap_dash_error_transport',
      'flipflap_confirm_all_title', 'flipflap_confirm_all_body_one', 'flipflap_confirm_all_body_many',
      'flipflap_confirm_all_lock_note', 'flipflap_report_gallery_locked', 'flipflap_report_lock_failed',
      'flipflap_dash_nothing_off',
      'flipflap_nothing_selected',
      'flipflap_deactivate_all',
      'flipflap_diff_title', 'flipflap_diff_body', 'flipflap_diff_restore', 'flipflap_diff_missing',
      'flipflap_diff_already', 'flipflap_diff_new', 'flipflap_diff_confirm',
      'flipflap_forget_title', 'flipflap_forget_body_one', 'flipflap_forget_body_many', 'flipflap_forget_confirm',
      'flipflap_cancel',
      'flipflap_lock_state_on', 'flipflap_lock_state_off',
      'flipflap_lock_confirm_title', 'flipflap_lock_confirm_body', 'flipflap_lock_confirm',
      'flipflap_lock_error',
      'flipflap_error_write',
      'flipflap_safe_mode_state_on', 'flipflap_safe_mode_state_off',
      'flipflap_safe_mode_confirm_title', 'flipflap_safe_mode_confirm_body', 'flipflap_safe_mode_confirm',
      'flipflap_safe_mode_confirm_step1', 'flipflap_safe_mode_confirm_step2', 'flipflap_safe_mode_confirm_step3', 'flipflap_safe_mode_confirm_step_lock',
      'flipflap_safe_mode_error',
      'flipflap_err_webmaster', 'flipflap_err_safe_mode_unsupported', 'flipflap_err_refused',
    );
    $out = array();
    foreach ($keys as $k) {
      $out[$k] = l10n($k);
    }
    return $out;
  }
}
if (!function_exists('flipflap_help_labels')) {
  function flipflap_help_labels() {
    jm_boot_require_one('jm-help.lang.php', dirname(__FILE__));
    global $lang;
    $out = array();
    $map = array(
      'title'            => 'jm_help_title',
      'openGuide'        => 'jm_help_open_guide',
      'overview'         => 'jm_help_overview',
      'tracking'         => 'jm_help_tracking',
      'toc'              => 'jm_help_toc',
      'close'            => 'jm_help_close',
      'unavailable'      => 'jm_help_unavailable',
      'loading'          => 'jm_help_loading',
      'fetchError'       => 'jm_help_fetch_error',
      'errorTitle'       => 'jm_help_error_title',
      'sectionNotFound'  => 'jm_help_section_not_found',
    );
    foreach ($map as $js_key => $lang_key) {
      if (isset($lang[$lang_key])) {
        $out[$js_key] = $lang[$lang_key];
      }
    }
    return $out;
  }
}
