<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
if (!defined('JM_HELP_ISSUE_MAX_URL')) {
  define('JM_HELP_ISSUE_MAX_URL', 7500);
}
if (!function_exists('jm_help_support_lang_load')) {
  function jm_help_support_lang_load() {
    $lang_file = function_exists('jm_boot_resolve_one')
      ? jm_boot_resolve_one('jm-help-support.lang.php', __DIR__)
      : __DIR__ . '/jm-help-support.lang.php';
    if (!is_readable($lang_file)) {
      return false;
    }
    include $lang_file;
    if (!defined('JM_HELP_SUPPORT_LANG_LOADED')) {
      define('JM_HELP_SUPPORT_LANG_LOADED', true);
      if (function_exists('add_event_handler')) {
        add_event_handler('loading_lang', 'jm_help_support_lang_load');
      }
    }
    return true;
  }
}
if (!function_exists('jm_help_support_prepare')) {
  function jm_help_support_prepare($template, array $opts) {
    $tpl = rtrim($opts['tpl_dir'], '/\\') . '/';
    $vars = array(
      'JM_HELP_SUPPORT_PARTIAL' => $tpl . 'jm-help-support.tpl',
      'JM_HELP_SUPPORT_INLINE'  => ($opts['inline'] ?? true) !== false,
      'JM_HELP_SUPPORT_LABEL'   => l10n('jm_help_support_label'),
      'JM_BACK_TO_TOP_LABEL'    => l10n('jm_back_to_top_label'),
      'JM_HELP_DESC'            => l10n('jm_help_desc'),
      'JM_HELP_REPO_URL'        => $opts['repo_url'],
      'JM_HELP_REPO_LABEL'      => l10n('jm_help_repo_label'),
      'JM_HELP_WIKI_URL'        => $opts['wiki_url'],
      'JM_HELP_WIKI_LABEL'      => l10n('jm_help_wiki_label'),
      'JM_HELP_SUPPORT_ACCORDION_GROUP' => (isset($opts['accordion_group']) && $opts['accordion_group'] !== '')
        ? $opts['accordion_group'] : '',
    );
    if (!empty($opts['recheck_url'])) {
      $vars['JM_HELP_RECHECK_URL']         = $opts['recheck_url'];
      $vars['JM_HELP_RECHECK_LABEL']       = (!empty($opts['license']) && is_array($opts['license']))
        ? l10n('jm_help_recheck_license_label') : l10n('jm_help_recheck_label');
      $vars['JM_HELP_RECHECK_CONF_PREFIX'] = isset($opts['conf_prefix']) ? $opts['conf_prefix'] : '';
    }
    $vars['JM_HELP_LOCALSTORAGE_FLUSH'] = !empty($opts['localstorage_flush_prefix']) ? $opts['localstorage_flush_prefix'] : '';
    if (!empty($opts['issue_url'])) {
      $vars['JM_HELP_ISSUE_URL']   = $opts['issue_url'];
      $vars['JM_HELP_ISSUE_LABEL'] = l10n('jm_help_issue_label');
    }
    if (!empty($opts['diag_text'])) {
      $vars['JM_HELP_DIAG_TEXT']  = $opts['diag_text'];
      $vars['JM_HELP_COPY_LABEL'] = l10n('jm_help_copy_label');
      $vars['JM_HELP_COPY_OK']    = l10n('jm_help_copy_ok');
      $vars['JM_HELP_COPY_ERROR'] = l10n('jm_help_copy_error');
    }
    if (!empty($opts['license']) && is_array($opts['license'])) {
      jm_help_support_assign_license($template, $opts['name'], $opts['license']);
      $vars['JM_HELP_LICENSE_PARTIAL'] = $tpl . 'jm-license-status.tpl';
      if (!empty($opts['license_change_url'])
          && is_file($tpl . 'jm-modal.tpl') && is_file($tpl . 'jm-license-change.tpl')) {
        $vars['JM_LICENSE_CHANGE_URL']     = $opts['license_change_url'];
        $vars['JM_LICENSE_CHANGE_MODAL']   = $tpl . 'jm-modal.tpl';
        $vars['JM_LICENSE_CHANGE_PARTIAL'] = $tpl . 'jm-license-change.tpl';
        $vars['JM_LICENSE_CHANGE_BTN']     = l10n('jm_help_license_change_btn');
        $vars['JM_LICENSE_CHANGE_TITLE']   = l10n('jm_help_license_change_title');
        $vars['JM_LICENSE_CHANGE_BODY']    = l10n('jm_help_license_change_body');
        $vars['JM_LICENSE_CHANGE_FIELD']   = l10n('jm_help_license_change_field');
        $vars['JM_LICENSE_CHANGE_SUBMIT']  = l10n('jm_help_license_change_submit');
        $vars['JM_LICENSE_CHANGE_CANCEL']  = l10n('jm_help_license_change_cancel');
      }
    } else {
      $ver = (!empty($opts['version'])) ? ' v' . $opts['version'] : '';
      $pro = (!empty($opts['is_pro']))  ? ' [Pro]'                : '';
      $vars['JM_HELP_EDITION_TITLE'] = $opts['name'] . $ver . $pro;
      $vars['JM_HELP_EDITION_FIELD'] = l10n('jm_help_edition_field');
      $vars['JM_HELP_EDITION_LABEL'] = l10n('jm_help_edition_free');
    }
    $template->assign($vars);
  }
  function jm_help_support_assign_license($template, $name, array $lic) {
    $active = !empty($lic['active']);
    $annual = (isset($lic['plan']) && $lic['plan'] === 'annual');
    $template->assign(array(
      'JM_LICENSE_TITLE'            => sprintf(l10n('jm_help_license_title'), $name),
      'JM_LICENSE_STATUS_FIELD'     => l10n('jm_help_license_status'),
      'JM_LICENSE_ACTIVE'           => $active,
      'JM_LICENSE_STATUS_LABEL'     => $active ? l10n('jm_help_license_active') : l10n('jm_help_license_inactive'),
      'JM_LICENSE_STATE_STALE'      => !empty($lic['state_stale']),
      'JM_LICENSE_CHECK_TOOLTIP'    => isset($lic['check_tooltip']) ? $lic['check_tooltip'] : '',
      'JM_LICENSE_PLAN'             => isset($lic['plan']) ? $lic['plan'] : '',
      'JM_LICENSE_PLAN_FIELD'       => l10n('jm_help_plan_label'),
      'JM_LICENSE_PLAN_LABEL'       => $annual ? l10n('jm_help_plan_annual') : l10n('jm_help_plan_lifetime'),
      'JM_LICENSE_EXPIRY'           => isset($lic['expiry']) ? $lic['expiry'] : '',
      'JM_LICENSE_EXPIRY_FIELD'     => l10n('jm_help_expiry_label'),
      'JM_LICENSE_EXPIRY_WARNING'   => !empty($lic['expiry_warning']),
      'JM_LICENSE_EXPIRY_WARN_TEXT' => l10n('jm_help_expiry_warning'),
      'JM_LICENSE_DOMAIN_HASH'      => isset($lic['domain_hash']) ? $lic['domain_hash'] : '',
      'JM_LICENSE_DOMAIN_FIELD'     => l10n('jm_help_domain_hash'),
      'JM_LICENSE_CERT_EXPIRES'     => isset($lic['cert_expires']) ? $lic['cert_expires'] : '',
      'JM_LICENSE_CERT_FIELD'       => l10n('jm_help_cert_expires'),
    ));
  }
  function jm_help_support_license_change_target(array $support) {
    $id = !empty($support['plugin_id']) ? (string) $support['plugin_id']
        : (!empty($support['diag_id']) ? (string) $support['diag_id'] : '');
    if ($id === '' || !preg_match('/^[A-Za-z0-9_-]+$/', $id)) {
      return '';
    }
    return 'admin.php?page=plugin-' . $id . '&' . strtolower($id) . '_key=';
  }
  function jm_help_support_license_change_allowed() {
    if (function_exists('jm_ws_license_denied')) {
      return jm_ws_license_denied() === '';
    }
    if (function_exists('jm_upgrade_license_denied')) {
      return jm_upgrade_license_denied() === '';
    }
    return function_exists('is_webmaster') && is_webmaster();
  }
  function jm_localstorage_flush_consume($conf_prefix) {
    static $consumed = array();
    if (empty($conf_prefix) || !function_exists('conf_get_param')) {
      return '';
    }
    if (isset($consumed[$conf_prefix])) {
      return $conf_prefix;
    }
    $param = $conf_prefix . '_localstorage_flush';
    $flag  = conf_get_param($param, null);
    if (empty($flag)) {
      return '';
    }
    if (function_exists('conf_delete_param')) {
      conf_delete_param($param);
    }  
    $consumed[$conf_prefix] = true;
    return $conf_prefix;
  }
  function jm_help_support_boot($template, array $descriptor, array $overrides = array()) {
    if (!defined('JM_HELP_SUPPORT_LANG_LOADED')) {
      jm_help_support_lang_load();
    }
    $header  = (isset($descriptor['header'])  && is_array($descriptor['header']))  ? $descriptor['header']  : array();
    $support = (isset($descriptor['support']) && is_array($descriptor['support'])) ? $descriptor['support'] : array();
    if (!empty($support['repo'])) {
      $root = rtrim($support['repo'], '/');
    } elseif (!empty($support['repo_url']) && preg_match('#^(https?://[^/]+/[^/]+/[^/]+)#', $support['repo_url'], $m)) {
      $root = $m[1];
    } else {
      $root = '';
    }
    $discussions = !empty($support['repo_url'])
      ? $support['repo_url']
      : ($root !== '' ? $root . '/discussions' : '');
    $opts = array(
      'name'     => isset($header['title'])   ? $header['title']            : '',
      'version'  => isset($header['version']) ? $header['version']          : '',
      'tpl_dir'  => isset($header['partial']) ? dirname($header['partial']) : '',
      'repo_url' => $discussions,
      'wiki_url' => isset($support['wiki_url']) ? $support['wiki_url'] : '',
    );
    if (!empty($support['recheck_url'])) {
      $opts['recheck_url']  = $support['recheck_url'];
    }
    if (!empty($support['accordion_group'])) {
      $opts['accordion_group'] = $support['accordion_group'];
    }
    if (!empty($descriptor['conf_prefix'])) {
      $opts['conf_prefix'] = $descriptor['conf_prefix'];
    }
    if (!empty($opts['conf_prefix'])) {
      $opts['localstorage_flush_prefix'] = jm_localstorage_flush_consume($opts['conf_prefix']);
    }
    if (!empty($overrides['license'])) {
      $opts['license']      = $overrides['license'];
      $target = jm_help_support_license_change_target($support);
      if ($target !== '' && jm_help_support_license_change_allowed()) {
        $opts['license_change_url'] = $target;
      }
    }
    if (!empty($overrides['is_pro'])) {
      $opts['is_pro']      = true;
    }
    if (array_key_exists('inline', $overrides)) {
      $opts['inline'] = $overrides['inline'];
    }
    if ($root !== '') {
      $diag = jm_help_min_diagnostic($descriptor);
      $opts['diag_text'] = $diag; 
      $url = $root . '/issues/new?body=' . rawurlencode($diag);
      if (strlen($url) > JM_HELP_ISSUE_MAX_URL) {
        $body = jm_help_min_diagnostic($descriptor, false, l10n('jm_help_config_omitted_notice'));
        $url  = $root . '/issues/new?body=' . rawurlencode($body);
      }
      $opts['issue_url'] = $url;
    }
    jm_help_support_prepare($template, $opts);
    if (function_exists('jm_help_drawer_boot')) {
      jm_help_drawer_boot($template, $descriptor);
    }
    if (function_exists('jmdiag_render_buttons') && !empty($support['diag_id'])) {
      $snapshot = (isset($descriptor['diag_snapshot']) && is_callable($descriptor['diag_snapshot']))
        ? call_user_func($descriptor['diag_snapshot'])
        : null;
      jmdiag_render_buttons(array(
        'id'      => $support['diag_id'],
        'name'    => isset($support['diag_name']) ? $support['diag_name'] : $support['diag_id'],
        'version' => isset($header['version']) ? $header['version'] : '?',
        'repo'    => $root,
        'config'  => $snapshot,
      ));
    }
  }
  function jm_help_flatten(array $data, $prefix = '') {
    $rows = array();
    foreach ($data as $k => $v) {
      if ($prefix === '') {
        $key = (string) $k;
      } else {
        $key = is_int($k) ? ($prefix . '[' . $k . ']') : ($prefix . '.' . $k);
      }
      if (is_array($v)) {
        if (count($v) === 0) {
          $rows[] = array($key, '[]');
        } else {
          $rows = array_merge($rows, jm_help_flatten($v, $key));
        }
      } else {
        if (is_bool($v)) {
          $val = $v ? 'true' : 'false';
        }
        elseif (is_null($v)) {
          $val = 'null';
        }
        else {
          $val = (string) $v;
        }
        $val = str_replace(array('|', "\r\n", "\n", "\r"), array('\\|', ' ', ' ', ' '), $val);
        $key = str_replace('|', '\\|', $key);
        $rows[] = array($key, $val);
      }
    }
    return $rows;
  }
  function jm_help_min_diagnostic(array $descriptor, $include_config = true, $omitted_notice = null) {
    global $user;
    $header = (isset($descriptor['header']) && is_array($descriptor['header'])) ? $descriptor['header'] : array();
    $q = function ($v) { return ($v === null || $v === '') ? '?' : (string) $v; };
    $name    = $q(isset($header['title'])   ? $header['title']   : null);
    $version = $q(isset($header['version']) ? $header['version'] : null);
    $piwigo  = defined('PHPWG_VERSION') ? PHPWG_VERSION : '?';
    $php     = function_exists('phpversion') ? phpversion() : (defined('PHP_VERSION') ? PHP_VERSION : '?');
    $server  = isset($_SERVER['SERVER_SOFTWARE']) ? $_SERVER['SERVER_SOFTWARE'] : '?';
    $db      = function_exists('pwg_get_db_version') ? pwg_get_db_version() : '?';
    $os      = function_exists('php_uname') ? php_uname('s') : (defined('PHP_OS') ? PHP_OS : '?');
    if (function_exists('gd_info')) {
      $gd_info = gd_info();
      $gd = isset($gd_info['GD Version']) ? $gd_info['GD Version'] : 'présent';
    } else {
      $gd = function_exists('extension_loaded') && extension_loaded('gd') ? 'présent' : 'absent';
    }
    $imagick = (function_exists('extension_loaded') && extension_loaded('imagick')) ? 'présent' : 'absent';
    $mem     = function_exists('ini_get') ? ini_get('memory_limit') : '?';
    $upload  = function_exists('ini_get') ? ini_get('upload_max_filesize') : '?';
    $theme   = function_exists('userprefs_get_param') ? userprefs_get_param('admin_theme', 'clear') : '?';
    $langv   = isset($user['language']) ? $user['language'] : '?';
    $gallery = function_exists('get_absolute_root_url') ? get_absolute_root_url() : '?';
    $lines = array(
      '## Diagnostic', '',
      '| Item | Value |',
      '| --- | --- |',
      '| Plugin | '       . $name . ' ' . $version . ' |',
      '| Piwigo | '       . $piwigo . ' |',
      '| PHP | '          . $php . ' |',
      '| Serveur | '      . $server . ' |',
      '| SGBD | '         . $db . ' |',
      '| OS | '           . $os . ' |',
      '| Images | GD '    . $gd . ' / Imagick ' . $imagick . ' |',
      '| Mémoire | '      . $mem . ' (upload ' . $upload . ') |',
      '| Thème admin | '  . $theme . ' |',
      '| Langue | '       . $langv . ' |',
      '| Galerie | '      . $gallery . ' |',
    );
    if ($include_config && isset($descriptor['diag_snapshot']) && is_callable($descriptor['diag_snapshot'])) {
      $snap = call_user_func($descriptor['diag_snapshot']);
      if (is_array($snap) && count($snap) > 0) {
        $rows = jm_help_flatten($snap);
        $lines[] = '';
        $lines[] = '### Configuration';
        $lines[] = '';
        $lines[] = '| Clé | Valeur |';
        $lines[] = '| --- | --- |';
        foreach ($rows as $row) {
          $lines[] = '| ' . $row[0] . ' | ' . $row[1] . ' |';
        }
      }
    } elseif (!$include_config && $omitted_notice !== null) {
      $lines[] = '';
      $lines[] = $omitted_notice;
    }
    $lines[] = '';
    $lines[] = '---';
    $lines[] = '(décrivez le problème ici)';
    return implode("\n", $lines);
  }
}
