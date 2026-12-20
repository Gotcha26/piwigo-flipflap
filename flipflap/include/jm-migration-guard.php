<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('jm_migration_pending')) {
  function jm_migration_pending(?int $stored, int $code): bool {
    return $stored !== null && $stored < $code;
  }
}
if (!function_exists('jm_migration_code_version')) {
  function jm_migration_code_version(array $registry): int {
    return $registry ? max(array_keys($registry)) : 0;
  }
}
if (!function_exists('jm_migration_fail_state')) {
  function jm_migration_fail_state($raw, int $now, int $window): array {
    $empty = array('count' => 0, 'window' => $now);
    if (!is_string($raw) || $raw === '') {
      return $empty;
    }
    $state = json_decode($raw, true);
    if (!is_array($state) || !isset($state['count'], $state['window'])) {
      return $empty;
    }
    if (($now - (int) $state['window']) > $window || (int) $state['window'] > $now) {
      return $empty;
    }
    return array(
      'count'  => max(0, (int) $state['count']),
      'window' => (int) $state['window'],
    );
  }
}
if (!function_exists('jm_migration_should_autorun')) {
  function jm_migration_should_autorun(?int $stored, int $code, int $fail_count, int $max_fails): bool {
    if ($fail_count >= $max_fails) {
      return false;
    }
    return jm_migration_pending($stored, $code);
  }
}
if (!function_exists('jm_migration_key_lock')) {
  function jm_migration_key_lock(array $cfg): string {
    return $cfg['conf_prefix'] . '_migration_lock';
  }
}
if (!function_exists('jm_migration_key_fails')) {
  function jm_migration_key_fails(array $cfg): string {
    return $cfg['conf_prefix'] . '_migration_fails';
  }
}
if (!function_exists('jm_migration_acquire_lock')) {
  function jm_migration_acquire_lock(array $cfg, int $now): bool {
    $key = pwg_db_real_escape_string(jm_migration_key_lock($cfg));
    $ttl = (int) (isset($cfg['lock_ttl']) ? $cfg['lock_ttl'] : 120);
    pwg_query('INSERT IGNORE INTO ' . CONFIG_TABLE
              . " (param,value) VALUES ('" . $key . "','0')");
    $held = "CASE WHEN value REGEXP '^[0-9]{1,19}$' THEN CAST(value AS UNSIGNED) ELSE 0 END";
    pwg_query('UPDATE ' . CONFIG_TABLE . " SET value='" . $now . "'"
              . " WHERE param='" . $key . "'"
              . ' AND (' . $held . ' < ' . ($now - $ttl)
              . ' OR ' . $held . ' > ' . $now . ')');
    return pwg_db_changes() === 1;
  }
}
if (!function_exists('jm_migration_release_lock')) {
  function jm_migration_release_lock(array $cfg, int $token = 0): void {
    $key = pwg_db_real_escape_string(jm_migration_key_lock($cfg));
    pwg_query('UPDATE ' . CONFIG_TABLE . " SET value='0'"
              . " WHERE param='" . $key . "'"
              . " AND value='" . $token . "'");
  }
}
if (!function_exists('jm_migration_stamp')) {
  function jm_migration_stamp(array $cfg): void {
    $cfg = jm_migration_derive_cfg($cfg);
    call_user_func($cfg['set_conf'], $cfg['schema_version_key'], (string) $cfg['code_version']);
  }
}
if (!function_exists('jm_migration_rename_plan')) {
  function jm_migration_rename_plan(array $renames, array $existing): array {
    $present = array_flip($existing);
    $plan = array('rename' => array(), 'drop' => array());
    foreach ($renames as $old => $new) {
      if ($old === $new || !isset($present[$old])) {
        continue;
      }
      if (isset($present[$new])) {
        $plan['drop'][] = $old;
      } else {
        $plan['rename'][$old] = $new;
      }
    }
    return $plan;
  }
}
if (!function_exists('jm_migration_rename_conf_keys')) {
  function jm_migration_rename_conf_keys(array $renames): void {
    global $conf;
    if (!$renames) {
      return;
    }
    $names = array_merge(array_keys($renames), array_values($renames));
    $quoted = array();
    foreach (array_unique($names) as $n) {
      $quoted[] = "'" . pwg_db_real_escape_string($n) . "'";
    }
    $existing = array();
    $rs = pwg_query('SELECT param FROM ' . CONFIG_TABLE
                    . ' WHERE param IN (' . implode(',', $quoted) . ')');
    while ($row = pwg_db_fetch_assoc($rs)) {
      $existing[] = $row['param'];
    }
    $plan = jm_migration_rename_plan($renames, $existing);
    $sync_conf = isset($conf) && is_array($conf);
    foreach ($plan['drop'] as $old) {
      pwg_query('DELETE FROM ' . CONFIG_TABLE
                . " WHERE param='" . pwg_db_real_escape_string($old) . "'");
      if ($sync_conf) {
        unset($conf[$old]);
      }
    }
    foreach ($plan['rename'] as $old => $new) {
      pwg_query('UPDATE ' . CONFIG_TABLE
                . " SET param='" . pwg_db_real_escape_string($new) . "'"
                . " WHERE param='" . pwg_db_real_escape_string($old) . "'");
      if ($sync_conf && array_key_exists($old, $conf)) {
        $conf[$new] = $conf[$old];
        unset($conf[$old]);
      }
    }
  }
}
if (!function_exists('jm_migration_replay')) {
  function jm_migration_replay(array $cfg): void {
    $cfg = jm_migration_derive_cfg($cfg);
    foreach ($cfg['registry'] as $version => $callable) {
      if (!is_callable($callable)) {
        trigger_error(
          '[jm-migration-guard] migration v' . $version . ' non callable — NON exécutée.',
          E_USER_WARNING
        );
        continue;
      }
      call_user_func($callable);
    }
    jm_migration_stamp($cfg);
  }
}
if (!function_exists('jm_migration_run_pending')) {
  function jm_migration_run_pending(array $cfg): void {
    $cfg = jm_migration_derive_cfg($cfg);
    if (empty($cfg['conf_prefix'])) {
      trigger_error(
        '[jm-migration-guard] conf_prefix manquant — rejeu du registre abandonné',
        E_USER_WARNING
      );
      return;
    }
    $now = time();
    if (!jm_migration_acquire_lock($cfg, $now)) {
      return;   
    }
    try {
      jm_migration_replay($cfg);
    }
    finally {
      jm_migration_release_lock($cfg, $now);
    }
  }
}
if (!function_exists('jm_migration_autorun')) {
  function jm_migration_autorun(array $cfg): void {
    $cfg = jm_migration_derive_cfg($cfg);
    if (!defined('IN_ADMIN') || !IN_ADMIN || !is_admin()) {
      return;
    }
    if (empty($cfg['conf_prefix'])) {
      trigger_error(
        '[jm-migration-guard] conf_prefix manquant — auto-résorption désactivée',
        E_USER_WARNING
      );
      return;
    }
    $now        = time();
    $max_fails  = (int) (isset($cfg['max_fails'])   ? $cfg['max_fails']   : 3);
    $window     = (int) (isset($cfg['fail_window']) ? $cfg['fail_window'] : 86400);
    $fails_key  = jm_migration_key_fails($cfg);
    $raw    = call_user_func($cfg['get_conf'], $cfg['schema_version_key'], null);
    $stored = ($raw === null || !is_numeric($raw)) ? null : (int) $raw;
    if (!jm_migration_pending($stored, (int) $cfg['code_version'])) {
      return;
    }
    $fails = jm_migration_fail_state(
      call_user_func($cfg['get_conf'], $fails_key, null), $now, $window
    );
    if (!jm_migration_should_autorun($stored, (int) $cfg['code_version'], $fails['count'], $max_fails)) {
      return;
    }
    if (isset($cfg['ensure_registry'])) {
      try {
        call_user_func($cfg['ensure_registry']);
      }
      catch (Throwable $e) {
        trigger_error(
          '[jm-migration-guard] ensure_registry en échec : ' . $e->getMessage()
          . ' — auto-résorption abandonnée, le retard reste visible',
          E_USER_WARNING
        );
        return;
      }
    }
    foreach ($cfg['registry'] as $version => $callback) {
      if (!is_callable($callback)) {
        trigger_error(
          '[jm-migration-guard] registre incomplet (v' . $version
          . ') — auto-résorption abandonnée, le retard reste visible',
          E_USER_WARNING
        );
        return;
      }
    }
    if (!jm_migration_acquire_lock($cfg, $now)) {
      return;
    }
    $fails['count']++;
    call_user_func($cfg['set_conf'], $fails_key, json_encode($fails));
    try {
      jm_migration_replay($cfg);   
      call_user_func($cfg['set_conf'], $fails_key,
        json_encode(array('count' => 0, 'window' => $now)));
    }
    catch (Throwable $e) {
      trigger_error(
        '[jm-migration-guard] auto-résorption en échec ('
        . $fails['count'] . '/' . $max_fails . ') : ' . $e->getMessage(),
        E_USER_WARNING
      );
    }
    finally {
      jm_migration_release_lock($cfg, $now);
    }
  }
}
if (!function_exists('jm_migration_guard_lang_load')) {
  function jm_migration_guard_lang_load() {
    $lang_file = function_exists('jm_boot_resolve_one')
      ? jm_boot_resolve_one('jm-migration-guard.lang.php', __DIR__)
      : __DIR__ . '/jm-migration-guard.lang.php';
    if (!is_readable($lang_file)) {
      return false;
    }
    include $lang_file;
    if (!defined('JM_MIGRATION_GUARD_LANG_LOADED')) {
      define('JM_MIGRATION_GUARD_LANG_LOADED', true);
      if (function_exists('add_event_handler')) {
        add_event_handler('loading_lang', 'jm_migration_guard_lang_load');
      }
    }
    return true;
  }
}
if (!function_exists('jm_migration_guard_check')) {
  function jm_migration_guard_check(array $cfg): void {
    $cfg = jm_migration_derive_cfg($cfg);
    if (!defined('IN_ADMIN') || !IN_ADMIN) return;
    $raw = call_user_func($cfg['get_conf'], $cfg['schema_version_key'], null);
    if ($raw === null || !is_numeric($raw)) {
      if (empty($cfg['backfill_replay'])) {
        jm_migration_stamp($cfg);
        return;
      }
      call_user_func($cfg['set_conf'], $cfg['schema_version_key'], '0');
      $raw = '0';   
    }
    $stored = (int) $raw;
    if (!jm_migration_pending($stored, $cfg['code_version'])) return;
    global $page, $lang;
    if (!isset($page['warnings']) || !is_array($page['warnings'])) {
      $page['warnings'] = array();
    }
    if (!defined('JM_MIGRATION_GUARD_LANG_LOADED')) {
      jm_migration_guard_lang_load();
    }
    $link = '<a href="' . $cfg['help_url'] . '" target="_blank" rel="noopener">'
          . l10n($cfg['link_key']) . '</a>';
    $page['warnings'][] = sprintf(
      l10n($cfg['banner_key']),
      $stored,
      $cfg['code_version'],
      $cfg['plugin_label'],
      $cfg['plugin_menu_path']
    ) . ' ' . $link;
  }
}
if (!function_exists('jm_migration_required_cfg_keys')) {
  function jm_migration_required_cfg_keys(): array {
    return array(
      'conf_prefix', 'get_conf', 'set_conf', 'registry',
      'schema_version_key', 'code_version',
    );
  }
}
if (!function_exists('jm_migration_known_cfg_keys')) {
  function jm_migration_known_cfg_keys(): array {
    return array_merge(
      jm_migration_required_cfg_keys(),
      array(
        'banner_key', 'link_key', 'help_url', 'plugin_label', 'plugin_menu_path',
        'ensure_registry', 'max_fails', 'fail_window', 'lock_ttl', 'backfill_replay',
      )
    );
  }
}
if (!function_exists('jm_migration_derive_cfg')) {
  function jm_migration_derive_cfg(array $cfg): array {
    if (!isset($cfg['schema_version_key']) && !empty($cfg['conf_prefix'])) {
      $cfg['schema_version_key'] = $cfg['conf_prefix'] . '_schema_version';
    }
    if (!isset($cfg['code_version']) && isset($cfg['registry']) && is_array($cfg['registry'])) {
      $cfg['code_version'] = jm_migration_code_version($cfg['registry']);
    }
    if (!isset($cfg['banner_key'])) {
      $cfg['banner_key'] = 'jm_migration_pending_banner';
    }
    if (!isset($cfg['link_key'])) {
      $cfg['link_key'] = 'jm_migration_pending_link';
    }
    return $cfg;
  }
}
if (!function_exists('jm_migration_validate_cfg')) {
  function jm_migration_validate_cfg(array $cfg): array {
    $problems = array();
    $required = jm_migration_required_cfg_keys();
    foreach ($required as $key) {
      if (!array_key_exists($key, $cfg) || $cfg[$key] === null || $cfg[$key] === '') {
        $problems[] = 'clé requise manquante ou vide : ' . $key;
      }
    }
    $known = array_flip(jm_migration_known_cfg_keys());
    foreach (array_keys($cfg) as $key) {
      if (!isset($known[$key])) {
        $problems[] = 'clé inconnue de ce commun (commun plus ancien que le plugin ?) : ' . $key;
      }
    }
    return $problems;
  }
}
if (!function_exists('jm_migration_booted_set')) {
  function jm_migration_booted_set(string $conf_prefix, array $cfg): void {
    if (!isset($GLOBALS['__jm_migration_booted']) || !is_array($GLOBALS['__jm_migration_booted'])) {
      $GLOBALS['__jm_migration_booted'] = array();
    }
    $GLOBALS['__jm_migration_booted'][$conf_prefix] = $cfg;
  }
}
if (!function_exists('jm_migration_booted_all')) {
  function jm_migration_booted_all(): array {
    return (isset($GLOBALS['__jm_migration_booted']) && is_array($GLOBALS['__jm_migration_booted']))
      ? $GLOBALS['__jm_migration_booted']
      : array();
  }
}
if (!function_exists('jm_migration_boot')) {
  function jm_migration_boot(array $cfg): void {
    $cfg = jm_migration_derive_cfg($cfg);
    $problems = jm_migration_validate_cfg($cfg);
    if ($problems) {
      trigger_error(
        '[jm-migration-guard] contrat $cfg invalide pour "'
        . (isset($cfg['conf_prefix']) ? (string) $cfg['conf_prefix'] : '?') . '" : '
        . implode(' ; ', $problems) . ' — aucun hook enregistré',
        E_USER_WARNING
      );
      return;
    }
    jm_migration_booted_set((string) $cfg['conf_prefix'], $cfg);
    add_event_handler('init', 'jm_migration_autorun_all');
    add_event_handler('loc_end_admin', 'jm_migration_guard_check_all');
  }
}
if (!function_exists('jm_migration_autorun_all')) {
  function jm_migration_autorun_all(): void {
    foreach (jm_migration_booted_all() as $conf_prefix => $cfg) {
      try {
        jm_migration_autorun($cfg);
      }
      catch (Throwable $e) {
        trigger_error(
          '[jm-migration-guard] auto-résorption interrompue pour "' . $conf_prefix
          . '" : ' . $e->getMessage() . ' — les autres plugins poursuivent',
          E_USER_WARNING
        );
      }
    }
  }
}
if (!function_exists('jm_migration_guard_check_all')) {
  function jm_migration_guard_check_all(): void {
    foreach (jm_migration_booted_all() as $conf_prefix => $cfg) {
      try {
        jm_migration_guard_check($cfg);
      }
      catch (Throwable $e) {
        trigger_error(
          '[jm-migration-guard] détecteur interrompu pour "' . $conf_prefix
          . '" : ' . $e->getMessage() . ' — les autres plugins poursuivent',
          E_USER_WARNING
        );
      }
    }
  }
}
