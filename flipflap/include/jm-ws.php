<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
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
if (!function_exists('jm_ws_guard_token')) {
  function jm_unslash($valeur) {
    if (is_string($valeur)) {
      return stripslashes($valeur);
    }
    if (is_array($valeur)) {
      $sortie = array();
      foreach ($valeur as $cle => $v) {
        $sortie[is_string($cle) ? stripslashes($cle) : $cle] = jm_unslash($v);
      }
      return $sortie;
    }
    return $valeur;
  }
  function jm_ws_guard_token(array $params) {
    if (!function_exists('get_pwg_token')) {
      return null; 
    }
    if (empty($params['pwg_token']) || get_pwg_token() !== $params['pwg_token']) {
      return new PwgError(403, 'invalid_token');
    }
    return null;
  }
}
if (!function_exists('jm_ws_guard_webmaster')) {
  function jm_ws_guard_webmaster() {
    if (function_exists('is_webmaster') && !is_webmaster()) {
      return new PwgError(403, 'forbidden_not_webmaster');
    }
    return null;
  }
}
if (!function_exists('jm_ws_extension_install_denied')) {
  function jm_ws_extension_install_denied() {
    if (function_exists('is_webmaster') && !is_webmaster()) {
      return 'forbidden_not_webmaster';
    }
    global $conf;
    if (isset($conf['enable_extensions_install']) && !$conf['enable_extensions_install']) {
      return 'extensions_install_disabled';
    }
    return '';
  }
}
if (!function_exists('jm_ws_core_update_denied')) {
  function jm_ws_core_update_denied() {
    if (function_exists('is_webmaster') && !is_webmaster()) {
      return 'forbidden_not_webmaster';
    }
    global $conf;
    if (isset($conf['enable_core_update']) && !$conf['enable_core_update']) {
      return 'core_update_disabled';
    }
    return '';
  }
}
if (!function_exists('jm_ws_license_denied')) {
  function jm_ws_license_denied() {
    if (function_exists('is_webmaster') && !is_webmaster()) {
      return 'forbidden_not_webmaster';
    }
    return '';
  }
}
if (!function_exists('jm_ws_unlocked_denied')) {
  function jm_ws_unlocked_denied($method_name) {
    if (function_exists('jm_access_enforced') && jm_access_enforced($method_name)) {
      return '';
    }
    return (function_exists('is_webmaster') && !is_webmaster()) ? 'forbidden_not_webmaster' : '';
  }
}
if (!function_exists('jm_ws_load_lang')) {
  function jm_ws_load_lang($loader) {
    static $done = array();
    if (empty($loader) || !is_callable($loader)) {
      return false;
    }
    if (is_string($loader)) {
      $key = $loader;
    }
    elseif (is_object($loader)) {
      $key = spl_object_hash($loader);
    }
    else {
      $key = (is_object($loader[0]) ? spl_object_hash($loader[0]) : (string) $loader[0])
           . '::' . (string) $loader[1];
    }
    if (isset($done[$key])) {
      return true;
    }
    $done[$key] = true;
    try {
      call_user_func($loader);
    }
    catch (Throwable $e) {
      error_log('[jm-ws] chargement de catalogue en echec : ' . $e->getMessage());
      return false;
    }
    return true;
  }
}
if (!function_exists('jm_ws_register_apply')) {
  function jm_ws_register_apply($service, $plugin_id, array $methods, $with_token) {
    $registered = array();
    foreach ($methods as $name => $spec) {
      $params = isset($spec['params']) ? $spec['params'] : array();
      if ($with_token) {
        $params['pwg_token'] = array();
      }
      $options = array(
        'hidden'     => false,
        'post_only'  => true,
        'admin_only' => true,
      );
      if (isset($spec['options']) && is_array($spec['options'])) {
        $options = array_merge($options, $spec['options']);
      }
      $options['jm_ext_prefix'] = $plugin_id;
      $full = $plugin_id . '.' . $name;
      $callback = $spec['callback'];
      if (!empty($spec['lang'])) {
        $lang     = $spec['lang'];
        $inner    = $callback;
        $callback = function ($params, &$service) use ($inner, $lang) {
          jm_ws_load_lang($lang);
          return call_user_func_array($inner, array($params, &$service));
        };
      }
      $guarded = $callback;
      $callback = function ($params, &$service) use ($guarded, $full) {
        ob_start();
        $result = call_user_func_array($guarded, array($params, &$service));
        $leak = ob_get_clean();
        if ($leak !== '') {
          error_log('[jm-ws] sortie parasite absorbee (' . $full . ') : ' . $leak);
        }
        return $result;
      };
      if (!empty($options['admin_only'])) {
        $locked = $callback;
        $callback = function ($params, &$service) use ($locked, $full) {
          $refus = jm_ws_unlocked_denied($full);
          if ($refus !== '') {
            return new PwgError(403, $refus);
          }
          return call_user_func_array($locked, array($params, &$service));
        };
      }
      $service->addMethod(
        $full,
        $callback,
        $params,
        isset($spec['description']) ? $spec['description'] : '',
        null, 
        $options
      );
      $registered[] = $full;
    }
    return $registered;
  }
}
if (!function_exists('jm_ws_register')) {
  function jm_ws_register($service, $plugin_id, array $methods) {
    return jm_ws_register_apply($service, $plugin_id, $methods, true);
  }
}
if (!function_exists('jm_ws_register_public')) {
  function jm_ws_register_public($service, $plugin_id, array $methods) {
    foreach ($methods as $name => $spec) {
      $options = (isset($spec['options']) && is_array($spec['options']))
        ? $spec['options']
        : array();
      $options['post_only']  = false;
      $options['admin_only'] = false;
      $methods[$name]['options'] = $options;
    }
    return jm_ws_register_apply($service, $plugin_id, $methods, false);
  }
}
if (!function_exists('jm_ws_admin_page_handle')) {
  function jm_ws_admin_page_handle($ext_id, array $methods, array $request) {
    if (!isset($request['method']) || !is_string($request['method'])) {
      return null;
    }
    $prefix = $ext_id . '.';
    if (strpos($request['method'], $prefix) !== 0) {
      return null;
    }
    $name = substr($request['method'], strlen($prefix));
    if (!isset($methods[$name]) || empty($methods[$name]['callback'])) {
      return null;
    }
    $spec = $methods[$name];
    $full = $request['method'];
    if (!class_exists('PwgError') && defined('PHPWG_ROOT_PATH')
        && is_file(PHPWG_ROOT_PATH . 'include/ws_core.inc.php')) {
      include_once PHPWG_ROOT_PATH . 'include/ws_core.inc.php';
    }
    $fail = function ($code, $message) {
      return array('stat' => 'fail', 'err' => $code, 'message' => $message);
    };
    $err = jm_ws_guard_token($request);
    if ($err !== null) {
      return $fail($err->code(), $err->message());
    }
    $params = array();
    $declared = isset($spec['params']) ? $spec['params'] : array();
    foreach ($declared as $pname => $pspec) {
      if (array_key_exists($pname, $request)) {
        $params[$pname] = $request[$pname];
      }
      elseif (is_array($pspec) && array_key_exists('default', $pspec)) {
        $params[$pname] = $pspec['default'];
      }
      else {
        return $fail(400, 'Missing parameter ' . $pname);
      }
    }
    $params['pwg_token'] = $request['pwg_token'];
    if (!empty($spec['lang'])) {
      jm_ws_load_lang($spec['lang']);
    }
    $service = null;
    ob_start();
    try {
      $result = call_user_func_array($spec['callback'], array($params, &$service));
    }
    catch (Throwable $e) {
      ob_end_clean();
      error_log('[jm-ws] exception (' . $full . ') : ' . $e->getMessage());
      return $fail(500, 'internal_error');
    }
    $leak = ob_get_clean();
    if ($leak !== '') {
      error_log('[jm-ws] sortie parasite absorbee (' . $full . ') : ' . $leak);
    }
    if ($result instanceof PwgError) {
      return $fail($result->code(), $result->message());
    }
    return array('stat' => 'ok', 'result' => $result);
  }
}
if (!function_exists('jm_ws_admin_page_dispatch')) {
  function jm_ws_admin_page_dispatch($ext_id, array $methods) {
    if (!isset($_SERVER['REQUEST_METHOD']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
      return;
    }
    $envelope = jm_ws_admin_page_handle($ext_id, $methods, $_POST);
    if ($envelope === null) {
      return;
    }
    while (ob_get_level() > 0) {
      ob_end_clean();
    }
    if (!headers_sent()) {
      header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode($envelope);
    exit;
  }
}
if (!function_exists('jm_ws_commons_block_file')) {
  function jm_ws_commons_block_file($block) {
    static $files = array(
      'upgrade_poll'       => 'jm-upgrade.php',
      'upgrade_endpoints'  => 'jm-upgrade.php',
      'purchase_pending'   => 'jm-purchase-pending.php',
      'self_update'        => 'jm-stub-selfupdate.php',
      'export_import'      => 'jm-export-import.php',
      'form_save'          => 'jm-form-save.php',
      'pem_update_confirm' => 'jm-plugin-update.php',
      'minor_update'       => 'jm-plugin-update.php',
      'vendor_retry'       => 'jm-vendor.php',
      'free_update'        => 'jm-free-update.php',
      'image_search'       => 'jm-image-search.php',
      'cron'               => 'jm-cron.php',
    );
    return isset($files[$block]) ? $files[$block] : null;
  }
}
if (!function_exists('jm_ws_never_gated_blocks')) {
  function jm_ws_never_gated_blocks() {
    return array('self_update', 'purchase_pending', 'vendor_retry', 'upgrade_poll', 'upgrade_endpoints',
      'pem_update_confirm', 'minor_update', 'free_update');
  }
}
if (!class_exists('JmWsProGate')) {
  class JmWsProGate {
    private $service;
    private $active;
    public function __construct($service, $active) {
      $this->service = $service;
      $this->active  = $active;
    }
    public function addMethod($name, $callback, $params = array(), $description = '', $include = null, $options = array()) {
      $active = $this->active;
      $inner  = $callback;
      $gated  = function ($params, &$service) use ($inner, $active) {
        $ok = false;
        if (is_callable($active)) {
          ob_start();
          try {
            $ok = (bool) call_user_func($active);
          } catch (Throwable $e) {
            $ok = false;
          }
          $leak = ob_get_clean();
          if ($leak !== '') {
            error_log('[jm-ws] sortie parasite absorbée (prédicat de licence) : ' . $leak);
          }
        }
        if (!$ok) {
          return new PwgError(403, 'pro_inactive');
        }
        return call_user_func_array($inner, array($params, &$service));
      };
      return $this->service->addMethod($name, $gated, $params, $description, $include, $options);
    }
    public function __call($method, $args) {
      return call_user_func_array(array($this->service, $method), $args);
    }
  }
}
if (!function_exists('jm_ws_register_pro')) {
  function jm_ws_register_pro($service, $plugin_id, array $commons_cfg, array $methods, $is_active_fn, array $public_methods = array()) {
    $open_cfg  = array();
    $gated_cfg = array();
    $never     = jm_ws_never_gated_blocks();
    foreach ($commons_cfg as $block => $block_cfg) {
      if (in_array($block, $never, true)) {
        $open_cfg[$block] = $block_cfg;
      } else {
        $gated_cfg[$block] = $block_cfg;
      }
    }
    $names = array();
    if ($open_cfg) {
      $names = array_merge($names, jm_ws_register_commons($service, $plugin_id, $open_cfg));
    }
    $gate = new JmWsProGate($service, $is_active_fn);
    if ($gated_cfg) {
      $names = array_merge($names, jm_ws_register_commons($gate, $plugin_id, $gated_cfg));
    }
    if ($methods) {
      $names = array_merge($names, jm_ws_register($gate, $plugin_id, $methods));
    }
    if ($public_methods) {
      $names = array_merge($names, jm_ws_register_public($gate, $plugin_id, $public_methods));
    }
    return $names;
  }
}
if (!function_exists('jm_ws_register_commons')) {
  function jm_ws_register_commons($service, $plugin_id, array $cfg = array()) {
    $methods = array();
    foreach ($cfg as $block => $block_cfg) {
      if (!is_array($block_cfg)) {
        continue;
      }
      $builder = 'jm_ws_methods_' . $block;
      if (!function_exists($builder)) {
        $file = jm_ws_commons_block_file($block);
        if ($file !== null) {
          jm_boot_require_one($file, dirname(__FILE__));
        }
      }
      if (!function_exists($builder)) {
        continue; 
      }
      $built = call_user_func($builder, $block_cfg);
      if (is_array($built)) {
        if (!empty($block_cfg['lang'])) {
          foreach ($built as $mname => $mspec) {
            if (!isset($built[$mname]['lang'])) {
              $built[$mname]['lang'] = $block_cfg['lang'];
            }
          }
        }
        $methods = array_merge($methods, $built);
      }
    }
    if (empty($methods)) {
      return array();
    }
    return jm_ws_register($service, $plugin_id, $methods);
  }
}
