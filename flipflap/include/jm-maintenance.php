<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
if (!function_exists('jm_maintenance_lang_load')) {
  function jm_maintenance_lang_load() {
    $lang_file = function_exists('jm_boot_resolve_one')
      ? jm_boot_resolve_one('jm-maintenance.lang.php', __DIR__)
      : __DIR__ . '/jm-maintenance.lang.php';
    if (!is_readable($lang_file)) {
      return false;
    }
    include $lang_file;
    if (!defined('JM_MAINTENANCE_LANG_LOADED')) {
      define('JM_MAINTENANCE_LANG_LOADED', true);
      if (function_exists('add_event_handler')) {
        add_event_handler('loading_lang', 'jm_maintenance_lang_load');
      }
    }
    return true;
  }
}
if (!function_exists('jm_maintenance_prepare')) {
  function jm_maintenance_prepare($template, array $bricks, array $opts) {
    if (function_exists('is_webmaster') && !is_webmaster()) {
      return false;
    }
    $tpl =rtrim($opts['tpl_dir'], '/\\') . '/';
    if (!defined('JM_MAINTENANCE_LANG_LOADED')) {
      jm_maintenance_lang_load();
    }
    $registry = array(
      'accordion-mode' => 'jm-brick-accordion-mode.tpl',
      'reset'          => 'jm-brick-reset.tpl',
    );
    $group_order = array('maintenance', 'advanced');   
    $by_group   = array('maintenance' => array(), 'advanced' => array());
    $has_common = array();
    $reset_opts = array();   
    foreach ($bricks as $b) {
      if (!is_array($b)) {
        continue;
      }
      if (array_key_exists('when', $b) && !$b['when']) {
        continue;
      }
      $group = (isset($b['group']) && isset($by_group[$b['group']])) ? $b['group'] : 'advanced';
      if (isset($b['brick'])) {
        $id = $b['brick'];
        if (!isset($registry[$id])) {
          continue;
        }        
        $partial = $tpl . $registry[$id];
        $has_common[$id] = true;
        if ($id === 'reset') {
          $reset_opts = $b;
        }
      } elseif (isset($b['partial']) && $b['partial'] !== '') {
        $partial = $b['partial'];
      } else {
        continue;
      }
      if (!file_exists($partial)) {
        continue;
      }
      $by_group[$group][] = array('partial' => $partial);
    }
    $groups = array();
    foreach ($group_order as $g) {
      if (!empty($by_group[$g])) {
        $groups[] = array('subtitle' => l10n('jm_maint_group_' . $g), 'bricks' => $by_group[$g]);
      }
    }
    if (empty($groups)) {
      return false;
    }                
    if (isset($has_common['accordion-mode'])) {
      $template->assign(array(
        'JM_MAINT_ACC_LABEL'      => l10n('jm_maint_accordion_mode_label'),
        'JM_MAINT_ACC_DESC'       => l10n('jm_maint_desc_accordion_mode'),
        'JM_MAINT_ACC_TIP'        => l10n('jm_maint_tp_accordion_mode'),
        'JM_MAINT_ACC_SINGLE'     => l10n('jm_maint_accordion_mode_single'),
        'JM_MAINT_ACC_KEEP_OPEN'  => l10n('jm_maint_accordion_mode_keep_open'),
        'JM_MAINT_ACC_EXPAND'     => l10n('jm_maint_accordion_mode_expand_all'),
      ));
    }
    if (isset($has_common['reset'])) {
      $template->assign(array(
        'JM_MAINT_RESET_LABEL'           => l10n('jm_maint_reset_label'),
        'JM_MAINT_RESET_DESC'            => l10n('jm_maint_reset_desc'),
        'JM_MAINT_RESET_TIP'             => l10n('jm_maint_reset_tip'),
        'JM_MAINT_RESET_UNAVAILABLE_TIP' => l10n('jm_maint_reset_unavailable_tip'),
        'JM_MAINT_RESET_AVAILABLE'       => !isset($reset_opts['available']) || $reset_opts['available'],
        'JM_MAINT_RESET_WS_METHOD'       => (isset($reset_opts['ws_prefix']) && $reset_opts['ws_prefix'] !== '')
          ? $reset_opts['ws_prefix'] . '.settingsReset' : '',
        'JM_MAINT_RESET_CANCEL'          => l10n('jm_maint_reset_cancel'),
        'JM_MAINT_RESET_FORM_ID'         => isset($reset_opts['form_id']) ? $reset_opts['form_id'] : '',
        'JM_MAINT_RESET_CONFIRM_VARIANT' => isset($reset_opts['confirm_variant']) ? $reset_opts['confirm_variant'] : '',
      ));
    }
    $template->assign(array(
      'JM_MAINTENANCE_PARTIAL' => $tpl . 'jm-maintenance.tpl',
      'JM_MAINTENANCE_LABEL'   => l10n('jm_maint_section_label'),
      'JM_MAINTENANCE_GROUPS'  => $groups,
      'JM_MAINTENANCE_ACCORDION_GROUP' => (isset($opts['accordion_group']) && $opts['accordion_group'] !== '')
        ? $opts['accordion_group'] : '',
    ));
    return true;
  }
}
