<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
if (!function_exists('jm_access_normalize_level')) {
  function jm_access_normalize_level($level) {
    return $level === 'admin' ? 'admin' : 'webmaster';
  }
}
if (!function_exists('jm_access_level_met')) {
  function jm_access_level_met($level, $is_webmaster, $is_admin) {
    if (jm_access_normalize_level($level) === 'admin') {
      return (bool) $is_admin;
    }
    return (bool) $is_webmaster;
  }
}
if (!function_exists('jm_access_current_meets')) {
  function jm_access_current_meets($level) {
    if (!function_exists('is_webmaster') || !function_exists('is_admin')) {
      return true;
    }
    return jm_access_level_met($level, is_webmaster(), is_admin());
  }
}
if (!function_exists('jm_access_webmaster_view')) {
  function jm_access_webmaster_view() {
    return jm_access_current_meets('webmaster');
  }
}
if (!function_exists('jm_access_allows')) {
  function jm_access_allows($ext_id) {
    $registry = jm_access_registry();
    $ext_id = (string) $ext_id;
    if (!isset($registry[$ext_id])) {
      return false;
    }
    return jm_access_current_meets($registry[$ext_id]['level']);
  }
}
if (!function_exists('jm_access_page_ext')) {
  function jm_access_page_ext(array $get) {
    $page = isset($get['page']) ? (string) $get['page'] : '';
    if ($page === 'plugin' && isset($get['section']) && $get['section'] !== '') {
      $segments = array_values(array_filter(
        explode('/', str_replace('\\', '/', (string) $get['section'])),
        function ($s) { return $s !== ''; }
      ));
      return $segments ? $segments[0] : null;
    }
    if ($page === 'theme' && isset($get['theme']) && $get['theme'] !== '') {
      return (string) $get['theme'];
    }
    return null;
  }
}
if (!function_exists('jm_access_ws_ext')) {
  function jm_access_ws_ext($method_name, array $registry) {
    $best = null;
    $best_len = -1;
    foreach ($registry as $ext_id => $entry) {
      $prefixes = isset($entry['ws']) ? (array) $entry['ws'] : array();
      foreach ($prefixes as $prefix) {
        $stem = rtrim((string) $prefix, '.');
        if ($stem === '') {
          continue;
        }
        $head = $stem . '.';
        if (strpos($method_name, $head) === 0 && strlen($head) > $best_len) {
          $best = $ext_id;
          $best_len = strlen($head);
        }
      }
    }
    return $best;
  }
}
if (!function_exists('jm_access_open_normalize')) {
  function jm_access_open_normalize(array $open) {
    $pages = array();
    foreach (isset($open['pages']) ? (array) $open['pages'] : array() as $page) {
      if (is_array($page) && $page) {
        $pages[] = array_map('strval', $page);
      }
    }
    return array(
      'level' => jm_access_normalize_level(isset($open['level']) ? $open['level'] : 'admin'),
      'ws'    => array_values(array_map('strval', isset($open['ws']) ? (array) $open['ws'] : array())),
      'pages' => $pages,
      'entry' => (isset($open['entry']) && is_callable($open['entry'])) ? $open['entry'] : null,
    );
  }
}
if (!function_exists('jm_access_entry_open')) {
  function jm_access_entry_open(array $entry) {
    $open = isset($entry['open']) ? $entry['open'] : array();
    if (empty($open['entry']) || !is_callable($open['entry'])) {
      return false;
    }
    if (!jm_access_current_meets($open['level'])) {
      return false;
    }
    try {
      return call_user_func($open['entry']) === true;
    }
    catch (Exception $e) {
      return false;
    }
  }
}
if (!function_exists('jm_access_webmaster_normalize')) {
  function jm_access_webmaster_normalize(array $reserve) {
    return array_values(array_map('strval', isset($reserve['ws']) ? (array) $reserve['ws'] : array()));
  }
}
if (!function_exists('jm_access_page_level')) {
  function jm_access_page_level(array $entry, array $get) {
    $open = isset($entry['open']) ? $entry['open'] : array();
    foreach (isset($open['pages']) ? $open['pages'] : array() as $page) {
      $match = true;
      foreach ($page as $key => $value) {
        if (!isset($get[$key]) || (string) $get[$key] !== $value) {
          $match = false;
          break;
        }
      }
      if ($match) {
        return $open['level'];
      }
    }
    return $entry['level'];
  }
}
if (!function_exists('jm_access_ws_level')) {
  function jm_access_ws_level(array $entry, $method_name) {
    if (isset($entry['webmaster_ws']) && in_array((string) $method_name, $entry['webmaster_ws'], true)) {
      return 'webmaster';
    }
    $open = isset($entry['open']) ? $entry['open'] : array();
    if (isset($open['ws']) && in_array((string) $method_name, $open['ws'], true)) {
      return $open['level'];
    }
    return $entry['level'];
  }
}
if (!function_exists('jm_access_open_allows')) {
  function jm_access_open_allows($ext_id) {
    $registry = jm_access_registry();
    $ext_id = (string) $ext_id;
    if (!isset($registry[$ext_id])) {
      return false;
    }
    $entry = $registry[$ext_id];
    $has_open = !empty($entry['open']['ws']) || !empty($entry['open']['pages']);
    return jm_access_current_meets($has_open ? $entry['open']['level'] : $entry['level']);
  }
}
if (!function_exists('jm_access_declare')) {
  function jm_access_declare($ext_id, $level, array $ws_prefixes = array(), array $open = array()) {
    $GLOBALS['jm_access_registry'][(string) $ext_id] = array(
      'level'        => jm_access_normalize_level($level),
      'ws'           => array_values(array_map('strval', $ws_prefixes)),
      'open'         => jm_access_open_normalize($open),
      'webmaster_ws' => jm_access_webmaster_normalize(isset($open['webmaster']) ? (array) $open['webmaster'] : array()),
    );
    if (empty($GLOBALS['jm_access_hooked'])) {
      $GLOBALS['jm_access_hooked'] = true;
      $neutral = defined('EVENT_HANDLER_PRIORITY_NEUTRAL') ? EVENT_HANDLER_PRIORITY_NEUTRAL : 50;
      add_event_handler('loc_begin_admin_page', 'jm_access_on_admin_page', $neutral - 40);
      add_event_handler('ws_invoke_allowed', 'jm_access_on_ws_invoke', $neutral + 40);
      add_event_handler('get_admin_plugin_menu_links', 'jm_access_on_menu_links', $neutral + 40);
      add_event_handler('admin_menubar_plugin_links', 'jm_access_on_menu_links', $neutral + 40);
    }
  }
}
if (!function_exists('jm_access_registry')) {
  function jm_access_registry() {
    return isset($GLOBALS['jm_access_registry']) && is_array($GLOBALS['jm_access_registry'])
      ? $GLOBALS['jm_access_registry'] : array();
  }
}
if (!function_exists('jm_access_on_admin_page')) {
  function jm_access_on_admin_page() {
    $registry = jm_access_registry();
    $ext_id = jm_access_page_ext(isset($_GET) ? $_GET : array());
    if ($ext_id === null || !isset($registry[$ext_id])) {
      return;
    }
    if (!jm_access_current_meets(jm_access_page_level($registry[$ext_id], isset($_GET) ? $_GET : array()))) {
      access_denied();
    }
  }
}
if (!function_exists('jm_access_on_ws_invoke')) {
  function jm_access_on_ws_invoke($res, $method_name, $params) {
    if ($res instanceof PwgError) {
      return $res;
    }
    global $service;
    $options = (is_object($service) && method_exists($service, 'getMethodOptions'))
      ? (array) $service->getMethodOptions($method_name) : array();
    if (empty($options['admin_only'])) {
      return $res;
    }
    $registry = jm_access_registry();
    $ext_id = jm_access_ws_ext((string) $method_name, $registry);
    if ($ext_id !== null) {
      $level = jm_access_ws_level($registry[$ext_id], (string) $method_name);
    }
    elseif (!empty($options['jm_ext_prefix'])) {
      $level = 'webmaster';
    }
    else {
      return $res;
    }
    if (!jm_access_current_meets($level)) {
      return new PwgError(403, 'forbidden_access_level');
    }
    $GLOBALS['jm_access_enforced'][(string) $method_name] = true;
    return $res;
  }
}
if (!function_exists('jm_access_current_method')) {
  function jm_access_current_method() {
    $src = !empty($_POST) ? $_POST : (isset($_GET) ? $_GET : array());
    if (isset($src['method']) && is_string($src['method']) && $src['method'] !== '') {
      return $src['method'];
    }
    if (isset($_GET['method']) && is_string($_GET['method']) && $_GET['method'] !== '') {
      return $_GET['method'];
    }
    return null;
  }
}
if (!function_exists('jm_access_enforced')) {
  function jm_access_enforced($method_name = null) {
    if (!function_exists('is_webmaster') || !function_exists('is_admin')) {
      return true;
    }
    $m = $method_name !== null ? (string) $method_name : jm_access_current_method();
    return $m !== null && is_array($GLOBALS['jm_access_enforced'] ?? null)
      && !empty($GLOBALS['jm_access_enforced'][$m]);
  }
}
if (!function_exists('jm_access_link_ext')) {
  function jm_access_link_ext($url) {
    $query = (string) parse_url(rawurldecode((string) $url), PHP_URL_QUERY);
    $get = array();
    parse_str($query, $get);
    if (isset($get['page']) && preg_match('/^plugin-([^-]+)/', (string) $get['page'], $m)) {
      return $m[1];
    }
    return jm_access_page_ext($get);
  }
}
if (!function_exists('jm_access_on_menu_links')) {
  function jm_access_on_menu_links($links) {
    if (!is_array($links)) {
      return $links;
    }
    $registry = jm_access_registry();
    $kept = array();
    foreach ($links as $link) {
      $ext_id = isset($link['URL']) ? jm_access_link_ext($link['URL']) : null;
      if ($ext_id !== null && isset($registry[$ext_id])
          && !jm_access_current_meets($registry[$ext_id]['level'])
          && !jm_access_entry_open($registry[$ext_id])) {
        continue;
      }
      $kept[] = $link;
    }
    return $kept;
  }
}
if (!function_exists('jm_access_gate')) {
  function jm_access_gate($level) {
    if (!jm_access_current_meets($level)) {
      access_denied();
    }
    $m = jm_access_current_method();
    if ($m !== null) {
      $GLOBALS['jm_access_enforced'][$m] = true;
    }
  }
}
if (!function_exists('jm_access_gate_webmaster')) {
  function jm_access_gate_webmaster(array $reserve) {
    $m = jm_access_current_method();
    if ($m === null || !in_array($m, jm_access_webmaster_normalize($reserve), true)) {
      return;
    }
    if (!jm_access_current_meets('webmaster')) {
      unset($GLOBALS['jm_access_enforced'][$m]);
      access_denied();
    }
    $GLOBALS['jm_access_enforced'][$m] = true;
  }
}
