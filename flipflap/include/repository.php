<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
require_once dirname(__FILE__) . '/state.php';
if (!function_exists('flipflap_state_load')) {
  function flipflap_state_load() {
    $raw = conf_get_param(FLIPFLAP_STATE_KEY, null);
    if ($raw === null) {
      return null;
    }
    return flipflap_state_decode($raw);
  }
}
if (!function_exists('flipflap_state_store')) {
  function flipflap_state_store(array $state) {
    if (flipflap_state_is_empty($state)) {
      flipflap_state_clear();
      return;
    }
    conf_update_param(FLIPFLAP_STATE_KEY, flipflap_state_encode($state), true, 'pwg_db_real_escape_string');
  }
}
if (!function_exists('flipflap_state_clear')) {
  function flipflap_state_clear() {
    conf_delete_param(FLIPFLAP_STATE_KEY);
  }
}
if (!function_exists('flipflap_conf_bool')) {
  function flipflap_conf_bool($raw) {
    if (is_string($raw)) {
      $raw = strtolower(trim($raw));
      return $raw !== '' && $raw !== 'false' && $raw !== '0';
    }
    return (bool) $raw;
  }
}
if (!function_exists('flipflap_gallery_is_locked')) {
  function flipflap_gallery_is_locked() {
    return flipflap_conf_bool(conf_get_param('gallery_locked', false));
  }
}
if (!function_exists('flipflap_gallery_lock_set')) {
  function flipflap_gallery_lock_set($locked) {
    conf_update_param('gallery_locked', (bool) $locked, true);
    return flipflap_gallery_is_locked();
  }
}
if (!function_exists('flipflap_safe_mode_is_on')) {
  function flipflap_safe_mode_is_on() {
    return is_file(flipflap_safe_mode_path());
  }
}
if (!function_exists('flipflap_safe_mode_path')) {
  function flipflap_safe_mode_path() {
    return PHPWG_ROOT_PATH . PWG_LOCAL_DIR . 'config/plugins_safe_mode';
  }
}
if (!function_exists('flipflap_safe_mode_supported')) {
  function flipflap_safe_mode_supported($loader = 'load_plugins') {
    static $verdicts = array();
    if (isset($verdicts[$loader])) {
      return $verdicts[$loader];
    }
    $verdicts[$loader] = false;
    if (!function_exists($loader)) {
      return false;
    }
    try {
      $fn = new ReflectionFunction($loader);
    } catch (ReflectionException $e) {
      return false;
    }
    $file  = $fn->getFileName();
    $lines = ($file !== false && is_readable($file)) ? @file($file) : false;
    if ($lines === false) {
      return false;
    }
    $body = implode('', array_slice($lines, $fn->getStartLine() - 1, $fn->getEndLine() - $fn->getStartLine() + 1));
    foreach (token_get_all('<?php ' . $body) as $token) {
      if (is_array($token) && $token[0] === T_CONSTANT_ENCAPSED_STRING
          && trim($token[1], '\'"') === 'config/plugins_safe_mode') {
        $verdicts[$loader] = true;
        break;
      }
    }
    return $verdicts[$loader];
  }
}
if (!function_exists('flipflap_safe_mode_set')) {
  function flipflap_safe_mode_set($enabled) {
    $path = flipflap_safe_mode_path();
    if ($enabled) {
      @file_put_contents($path, '');
    } elseif (is_file($path)) {
      @unlink($path);
    }
    return flipflap_safe_mode_is_on();
  }
}
if (!function_exists('flipflap_plain')) {
  function flipflap_plain($value) {
    return htmlspecialchars_decode((string) $value, ENT_QUOTES);
  }
}
if (!function_exists('flipflap_inventory')) {
  function flipflap_inventory() {
    include_once(PHPWG_ROOT_PATH . 'admin/include/plugins.class.php');
    $plugins = new plugins();
    $installed = array();
    foreach ($plugins->fs_plugins as $id => $fs) {
      $installed[$id] = array(
        'name'    => isset($fs['name'])    ? flipflap_plain($fs['name'])    : $id,
        'version' => isset($fs['version']) ? flipflap_plain($fs['version']) : '',
      );
    }
    $active_ids = array();
    foreach (get_db_plugins('active') as $row) {
      $active_ids[] = $row['id'];
    }
    return array('installed' => $installed, 'active_ids' => $active_ids);
  }
}
if (!function_exists('flipflap_perform')) {
  function flipflap_perform($action, $id) {
    include_once(PHPWG_ROOT_PATH . 'admin/include/plugins.class.php');
    $plugins = new plugins();
    $errors  = $plugins->perform_action($action, $id);
    return empty($errors);
  }
}
