<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('jm_boot_require_one')) {
  $_jm_boot = dirname(__FILE__) . '/include/jm-boot.php';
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
require_once dirname(__FILE__) . '/include/constants.php';
require_once dirname(__FILE__) . '/include/descriptor.php';
require_once dirname(__FILE__) . '/include/repository.php';
$tpl_dir = dirname(__FILE__) . '/template/';
load_language('plugin.lang', FLIPFLAP_PATH, array('force_fallback' => 'en_UK'));
jm_boot_require_one('jm-vendor-pins.php', dirname(__FILE__) . '/include');
jm_boot_require_one('jm-vendor.php', dirname(__FILE__) . '/include');
if (function_exists('jm_vendor_assign')) {
  jm_vendor_assign($template);
}
jm_boot_require_one('jm-theme-detector.php', dirname(__FILE__) . '/include');
$template->assign('JM_ADMIN_THEME', function_exists('jm_admin_theme') ? jm_admin_theme() : 'clear');
if (class_exists('JM_ThemeDetector')) {
  $_ff_theme = new JM_ThemeDetector();
  $_ff_theme->injectThemeAttribute($template);
  unset($_ff_theme);
}
$_ff_header = flipflap_descriptor();
$_ff_header = $_ff_header['header'];
$template->assign(array(
  'JM_HEADER_PARTIAL'  => $_ff_header['partial'],
  'JM_HEADER_ICON'     => $_ff_header['icon'],
  'JM_HEADER_TITLE'    => $_ff_header['title'],
  'JM_HEADER_VERSION'  => $_ff_header['version'],
  'JM_HEADER_IS_PRO'   => false,
  'JM_HEADER_SUBTITLE' => $_ff_header['subtitle'],
));
unset($_ff_header);
$template->assign('JM_SECTION_HEADER_PARTIAL', $tpl_dir . 'jm-section-header.tpl');
jm_boot_require_one('jm-icons.php', dirname(__FILE__) . '/include');
if (function_exists('jm_icons_table')) {
  $template->assign('JM_ICONS', jm_icons_table());
  $template->assign('JM_ICONS_JSON', jm_icons_json());
}
if (is_readable($tpl_dir . 'jm-state-callout.tpl')) {
  $template->assign('JM_STATE_CALLOUT_PARTIAL', $tpl_dir . 'jm-state-callout.tpl');
}
jm_boot_require_one('jm-help-support.php', dirname(__FILE__) . '/include');
if (function_exists('jm_help_support_boot')) {
  $flipflap_descriptor = flipflap_descriptor();
  jm_boot_require_one('jm-free-update.php', dirname(__FILE__) . '/include');
  if (function_exists('jm_free_update_boot')) {
    $flipflap_descriptor = jm_free_update_boot($template, $flipflap_descriptor);
  }
  jm_help_support_boot($template, $flipflap_descriptor);
} else {
  $template->assign('JM_HELP_SUPPORT_PARTIAL', $tpl_dir . 'jm-help-support.tpl');
}
global $user;
jm_boot_require_one('jm-help-lang.php', dirname(__FILE__) . '/include');
$_ff_help_lang = function_exists('jm_help_lang')
  ? jm_help_lang(isset($user['language']) ? $user['language'] : '', dirname(__FILE__) . '/user-docs')
  : 'en';
$template->assign(array(
  'JM_HELP_LABEL'    => l10n('jm_help_drawer_open'),
  'JM_HELP_DOCS_URL' => FLIPFLAP_PLUGIN_URL . 'user-docs/',
  'JM_HELP_LANG'     => $_ff_help_lang,
  'JM_HELP_TITLE'    => FLIPFLAP_NAME,
));
$_ff_manifest_fs = dirname(__FILE__) . '/user-docs/help-manifest-' . $_ff_help_lang . '.json';
if (file_exists($_ff_manifest_fs)) {
  $template->assign('JM_HELP_MANIFEST_URL',
    FLIPFLAP_PLUGIN_URL . 'user-docs/help-manifest-' . $_ff_help_lang . '.json');
}
unset($_ff_help_lang, $_ff_manifest_fs);
$template->assign(array(
  'FF_LOCK_LABEL'     => l10n('flipflap_lock_label'),
  'FF_LOCK_DESC'      => l10n('flipflap_lock_desc'),
  'FF_LOCK_TIP'       => l10n('flipflap_lock_tip'),
  'FF_LOCK_STATE_ON'  => l10n('flipflap_lock_state_on'),
  'FF_LOCK_STATE_OFF' => l10n('flipflap_lock_state_off'),
  'FF_LOCK_IS_ON'     => flipflap_gallery_is_locked(),
  'FF_SAFE_LABEL'     => l10n('flipflap_safe_mode_label'),
  'FF_SAFE_DESC'      => l10n('flipflap_safe_mode_desc'),
  'FF_SAFE_TIP'       => l10n('flipflap_safe_mode_tip'),
  'FF_SAFE_STATE_ON'  => l10n('flipflap_safe_mode_state_on'),
  'FF_SAFE_STATE_OFF' => l10n('flipflap_safe_mode_state_off'),
  'FF_SAFE_IS_ON'     => flipflap_safe_mode_is_on(),
  'FF_SAFE_SUPPORTED' => flipflap_safe_mode_supported(),
  'FF_SAFE_UNSUPPORTED' => l10n('flipflap_err_safe_mode_unsupported'),
));
jm_boot_require_one('jm-maintenance.php', dirname(__FILE__) . '/include');
if (function_exists('jm_maintenance_prepare')) {
  jm_maintenance_prepare($template, array(
    array('partial' => $tpl_dir . 'ff-brick-lock-gallery.tpl', 'group' => 'maintenance'),
    array('brick' => 'accordion-mode', 'group' => 'advanced'),
  ), array(
    'tpl_dir'         => $tpl_dir,
    'accordion_group' => 'flipflap-global',
  ));
}
jm_boot_require_one('jm-credits.php', dirname(__FILE__) . '/include');
if (function_exists('jm_credits_boot')) {
  jm_credits_boot($template, flipflap_descriptor(), dirname(__FILE__) . '/include');
}
jm_boot_require_one('jm-asset.php', dirname(__FILE__) . '/include');
if (function_exists('jm_css_bundle')) {
  jm_css_bundle($template,
    flipflap_asset('assets/css/flipflap-common.css'),
    flipflap_asset('assets/css/flipflap-admin.css'));
} else {
  $template->append('head_elements',
    '<link rel="stylesheet" href="' . flipflap_asset('assets/css/flipflap-common.css') . '" id="flipflap-common-css">');
  $template->append('head_elements',
    '<link rel="stylesheet" href="' . flipflap_asset('assets/css/flipflap-admin.css') . '" id="flipflap-admin-css">');
}
$state     = flipflap_state_load();
$inventory = flipflap_inventory();
$candidates = array();
foreach ($inventory['active_ids'] as $id) {
  $candidates[] = array(
    'id'      => $id,
    'name'    => isset($inventory['installed'][$id]['name']) ? $inventory['installed'][$id]['name'] : $id,
    'version' => isset($inventory['installed'][$id]['version']) ? $inventory['installed'][$id]['version'] : '',
    'is_self' => ($id === FLIPFLAP_ID),
  );
}
$template->assign(array(
  'FLIPFLAP_VERSION'    => FLIPFLAP_VERSION,
  'FLIPFLAP_PLUGIN_URL' => FLIPFLAP_PLUGIN_URL,
  'FLIPFLAP_SELF_ID'    => FLIPFLAP_ID,
  'FLIPFLAP_WRAPPER_ID' => FLIPFLAP_ID,
  'FLIPFLAP_CANDIDATES' => $candidates,
  'FLIPFLAP_REPO_URL'   => FLIPFLAP_REPO_URL,
  'FLIPFLAP_HAS_STATE'  => ($state !== null),
  'FLIPFLAP_STATE'      => $state,
  'FLIPFLAP_STATE_COUNT'      => ($state !== null) ? flipflap_state_restorable_count($state) : 0,
  'FLIPFLAP_STATE_COUNT_TEXT' => (function () use ($state) {
    $n = ($state !== null) ? flipflap_state_restorable_count($state) : 0;
    return l10n_dec('flipflap_state_count_one', 'flipflap_state_count_many', $n);
  })(),
  'FLIPFLAP_CREATED_TS' => ($state !== null) ? (int) $state['created_on'] : 0,
  'FLIPFLAP_UPDATED_TS' => ($state !== null) ? (int) $state['updated_on'] : 0,
  'FLIPFLAP_TIME_TPL'   => l10n('flipflap_time_tpl'),
  'FLIPFLAP_CREATED_ON' => ($state !== null) ? format_date(date('Y-m-d H:i:s', $state['created_on']), array('day', 'month', 'year', 'time')) : '',
  'FLIPFLAP_UPDATED_ON' => ($state !== null && $state['updated_on'] !== $state['created_on'])
    ? format_date(date('Y-m-d H:i:s', $state['updated_on']), array('day', 'month', 'year', 'time'))
    : '',
  'FLIPFLAP_ADMIN_JS'   => flipflap_asset('assets/js/flipflap-admin.js'),
  'FLIPFLAP_HELP_JS'    => flipflap_asset('assets/js/ff-help-init.js'),
  'FLIPFLAP_TOOLTIP_JS' => flipflap_asset('assets/js/ff-tooltip-init.js'),
  'FLIPFLAP_HELP_LABELS_JSON' => json_encode(flipflap_help_labels(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
  'PWG_TOKEN'           => get_pwg_token(),
  'FLIPFLAP_STRINGS_JSON' => json_encode(flipflap_js_strings(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
));
$template->assign(array(
  'JM_ADMIN_SHELL_PARTIAL' => $tpl_dir . 'jm-admin-shell.tpl',
  'JM_SHELL_BODY_PARTIAL'  => $tpl_dir . 'admin-body.tpl',
));
$template->set_filenames(array('plugin_admin_content' => $tpl_dir . 'landing.tpl'));
$template->assign_var_from_handle('ADMIN_CONTENT', 'plugin_admin_content');
