<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('flipflap_dashboard_is_home_page')) {
  function flipflap_dashboard_is_home_page($page) {
    return $page === null || $page === '' || $page === 'intro';
  }
}
if (!function_exists('flipflap_dashboard_inject_assets')) {
  function flipflap_dashboard_inject_assets($template) {
    require_once dirname(__FILE__) . '/descriptor.php';
    jm_boot_require_one('jm-asset.php', dirname(__FILE__));
    $template->append('head_elements',
      '<link rel="stylesheet" href="' . flipflap_asset('assets/css/flipflap-dashboard.css')
      . '" id="flipflap-dashboard-css">'
    );
    $template->append('head_elements',
      '<script src="' . flipflap_asset('assets/js/flipflap-dashboard.js')
      . '" id="flipflap-dashboard-js"></script>'
    );
  }
}
if (!function_exists('flipflap_dashboard_boot')) {
  function flipflap_dashboard_boot($template) {
    if (!method_exists($template, 'concat')) {
      return;
    }
    if (!function_exists('jm_access_allows') || !jm_access_allows(FLIPFLAP_ID)) {
      return;
    }
    require_once dirname(__FILE__) . '/repository.php';
    load_language('plugin.lang', FLIPFLAP_PATH, array('force_fallback' => 'en_UK'));
    $state = flipflap_state_load();
    $count = ($state !== null) ? flipflap_state_restorable_count($state) : 0;
    jm_boot_require_one('jm-theme-detector.php', dirname(__FILE__));
    $theme = function_exists('jm_admin_theme') ? jm_admin_theme() : 'clear';
    $template->assign(array(
      'FF_DASH_URL'         => get_root_url() . 'admin.php?page=plugin-' . FLIPFLAP_ID,
      'FF_DASH_THEME'       => $theme,
      'FF_DASH_HAS_STATE'   => ($state !== null),
      'FF_DASH_COUNT'       => $count,
      'FF_DASH_CAPTION'     => FLIPFLAP_NAME,
      'FF_DASH_CAPTION_ON'  => l10n('flipflap_dash_caption_on'),
      'FF_DASH_LABEL_OFF'   => l10n('flipflap_dash_label_off'),
      'FF_DASH_LABEL_ON'    => sprintf(l10n('flipflap_dash_label_on'), $count),
      'FF_DASH_TITLE_OFF'   => l10n('flipflap_dash_title_off'),
      'FF_DASH_TITLE_ON'    => l10n('flipflap_dash_title_on'),
      'FF_DASH_TOKEN'       => get_pwg_token(),
      'FF_DASH_NOTHING_OFF' => l10n('flipflap_dash_nothing_off'),
      'FF_DASH_CONFIRM_OFF_ONE'  => l10n('flipflap_dash_confirm_off_one'),
      'FF_DASH_CONFIRM_OFF_MANY' => l10n('flipflap_dash_confirm_off_many'),
      'FF_DASH_CONFIRM_OFF_LOCK_ONE'  => l10n('flipflap_dash_confirm_off_lock_one'),
      'FF_DASH_CONFIRM_OFF_LOCK_MANY' => l10n('flipflap_dash_confirm_off_lock_many'),
      'FF_DASH_LOCK_FAILED'      => l10n('flipflap_dash_lock_failed'),
      'FF_DASH_CONFIRM_ON_ONE'  => l10n('flipflap_dash_confirm_on_one'),
      'FF_DASH_CONFIRM_ON_MANY' => l10n('flipflap_dash_confirm_on_many'),
      'FF_DASH_CONFIRM_OFF_LOCKED_BODY' => l10n('flipflap_dash_confirm_off_locked_body'),
      'FF_DASH_CONFIRM_OFF_LOCK_BODY'   => l10n('flipflap_dash_confirm_off_lock_body'),
      'FF_DASH_CONFIRM_ON_BODY'         => l10n('flipflap_dash_confirm_on_body'),
      'FF_DASH_CONFIRM_ON_LOCKED_BODY'  => l10n('flipflap_dash_confirm_on_locked_body'),
      'FF_DASH_ACTION_OFF'  => l10n('flipflap_deactivate_all'),
      'FF_DASH_ACTION_ON'   => l10n('flipflap_restore'),
      'FF_DASH_CANCEL'      => l10n('flipflap_cancel'),
      'FF_DASH_ERROR_ACTION'    => l10n('flipflap_error_action'),
      'FF_DASH_ERROR_OFF'       => l10n('flipflap_dash_error_off'),
      'FF_DASH_ERROR_TRANSPORT' => l10n('flipflap_dash_error_transport'),
      'FF_DASH_ERR_WEBMASTER'   => l10n('flipflap_err_webmaster'),
      'FF_DASH_ERR_REFUSED'     => l10n('flipflap_err_refused'),
      'FF_DASH_REPORT_OFF_DONE_ONE'  => l10n('flipflap_report_off_done_one'),
      'FF_DASH_REPORT_OFF_DONE_MANY' => l10n('flipflap_report_off_done_many'),
      'FF_DASH_REPORT_ON_DONE_ONE'   => l10n('flipflap_report_on_done_one'),
      'FF_DASH_REPORT_ON_DONE_MANY'  => l10n('flipflap_report_on_done_many'),
      'FF_DASH_REPORT_FAILURES_ONE'  => l10n('flipflap_report_failures_one'),
      'FF_DASH_REPORT_FAILURES_MANY' => l10n('flipflap_report_failures_many'),
      'FF_DASH_REPORT_OFF_OPEN'   => l10n('flipflap_dash_report_off_open'),
      'FF_DASH_REPORT_OFF_LOCKED' => l10n('flipflap_dash_report_off_locked'),
      'FF_DASH_REPORT_ON_OPEN'    => l10n('flipflap_dash_report_on_open'),
      'FF_DASH_REPORT_ON_LOCKED'  => l10n('flipflap_dash_report_on_locked'),
    ));
    $tpl_dir = dirname(__FILE__) . '/../template/';
    $template->set_filenames(array('ff_dash_tile' => $tpl_dir . 'dashboard-tile.tpl'));
    $template->concat('ADMIN_CONTENT', $template->parse('ff_dash_tile', true));
  }
}
