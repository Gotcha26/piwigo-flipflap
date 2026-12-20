<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
require_once dirname(__FILE__) . '/state.php';
require_once dirname(__FILE__) . '/plan.php';
require_once dirname(__FILE__) . '/repository.php';
if (!function_exists('flipflap_ws_lang')) {
  function flipflap_ws_lang() {
    if (function_exists('load_language')) {
      load_language('plugin.lang', FLIPFLAP_PATH, array('force_fallback' => 'en_UK'));
    }
  }
}
if (!function_exists('flipflap_ws_methods')) {
  function flipflap_ws_methods() {
    return array(
      'statusGet' => array(
        'callback'    => 'flipflap_ws_status_get',
        'lang'        => 'flipflap_ws_lang',
        'description' => 'État enregistré et inventaire des plugins.',
      ),
      'snapshotAdd' => array(
        'callback'    => 'flipflap_ws_snapshot_add',
        'params'      => array('ids' => array('flags' => WS_PARAM_FORCE_ARRAY)),
        'lang'        => 'flipflap_ws_lang',
        'description' => 'Inscrit des plugins dans l\'état, avant toute désactivation.',
      ),
      'pluginDeactivate' => array(
        'callback'    => 'flipflap_ws_plugin_deactivate',
        'params'      => array('id' => array()),
        'lang'        => 'flipflap_ws_lang',
        'description' => 'Désactive un plugin inscrit.',
      ),
      'restorePlan' => array(
        'callback'    => 'flipflap_ws_restore_plan',
        'lang'        => 'flipflap_ws_lang',
        'description' => 'Plan de restauration en quatre catégories. Lecture pure.',
      ),
      'pluginActivate' => array(
        'callback'    => 'flipflap_ws_plugin_activate',
        'params'      => array('id' => array()),
        'lang'        => 'flipflap_ws_lang',
        'description' => 'Réactive un plugin inscrit.',
      ),
      'stateDelete' => array(
        'callback'    => 'flipflap_ws_state_delete',
        'lang'        => 'flipflap_ws_lang',
        'description' => 'Efface l\'état enregistré.',
      ),
      'galleryLockSet' => array(
        'callback'    => 'flipflap_ws_gallery_lock_set',
        'params'      => array('locked' => array()),
        'lang'        => 'flipflap_ws_lang',
        'description' => 'Verrouille ou déverrouille la galerie (paramètre gallery_locked du cœur).',
      ),
      'safeModeSet' => array(
        'callback'    => 'flipflap_ws_safe_mode_set',
        'params'      => array('enabled' => array()),
        'lang'        => 'flipflap_ws_lang',
        'description' => 'Active ou désactive le mode sans échec des plugins (fichier de bascule du cœur).',
      ),
      'pluginFreeze' => array(
        'callback'    => 'flipflap_ws_plugin_freeze',
        'params'      => array('id' => array(), 'frozen' => array()),
        'lang'        => 'flipflap_ws_lang',
        'description' => 'Marque un plugin inscrit « ne pas réveiller » (ou retire la marque).',
      ),
    );
  }
}
if (!function_exists('flipflap_ws_register')) {
  function flipflap_ws_register($arr) {
    $service = &$arr[0];
    $noms = jm_ws_register($service, FLIPFLAP_CONF_PREFIX, flipflap_ws_methods());
    if (function_exists('jm_ws_register_commons')) {
      $noms = array_merge((array) $noms, (array) jm_ws_register_commons($service, FLIPFLAP_CONF_PREFIX, array(
        'vendor_retry' => array('lang' => 'flipflap_ws_lang'),
        'free_update'  => array(
          'lang'    => 'flipflap_ws_lang',
          'cfg'     => function () {
            require_once dirname(__FILE__) . '/descriptor.php';
            return jm_free_update_cfg(flipflap_descriptor());
          },
        ),
      )));
    }
    return $noms;
  }
}
if (!function_exists('flipflap_ws_status_get')) {
  function flipflap_ws_status_get($params, &$service) {
    if ($err = jm_ws_guard_token($params)) {
      return $err;
    }
    $state     = flipflap_state_load();
    $inventory = flipflap_inventory();
    $candidates = array();
    foreach ($inventory['active_ids'] as $id) {
      if ($id === FLIPFLAP_ID) {
        continue;
      }
      $candidates[] = array(
        'id'      => $id,
        'name'    => isset($inventory['installed'][$id]['name']) ? $inventory['installed'][$id]['name'] : $id,
        'version' => isset($inventory['installed'][$id]['version']) ? $inventory['installed'][$id]['version'] : '',
      );
    }
    return array(
      'state'      => $state,            
      'candidates' => $candidates,
      'self_id'    => FLIPFLAP_ID,
      'gallery_locked' => flipflap_gallery_is_locked(),
      'safe_mode'      => flipflap_safe_mode_is_on(),
    );
  }
}
if (!function_exists('flipflap_ws_snapshot_add')) {
  function flipflap_ws_snapshot_add($params, &$service) {
    if ($err = jm_ws_guard_token($params)) {
      return $err;
    }
    $inventory = flipflap_inventory();
    $active    = array_flip($inventory['active_ids']);
    $entries = array();
    $queue   = array();
    $skipped = array();
    $seen    = array();
    foreach ($params['ids'] as $id) {
      $id = (string) $id;
      if (isset($seen[$id])) {
        continue;   
      }
      $seen[$id] = true;
      if ($id === FLIPFLAP_ID || !isset($active[$id]) || !isset($inventory['installed'][$id])) {
        $skipped[] = $id;
        continue;
      }
      $entries[] = array(
        'id'      => $id,
        'name'    => $inventory['installed'][$id]['name'],
        'version' => $inventory['installed'][$id]['version'],
      );
      $queue[] = $id;
    }
    $now   = time();
    $state = flipflap_state_load();
    if ($state === null) {
      $state = flipflap_state_new($now, $inventory['active_ids']);
    }
    $state = flipflap_state_merge($state, $entries, $now);
    flipflap_state_store($state);
    return array(
      'queue'      => $queue,
      'skipped'    => $skipped,
      'created_on' => $state['created_on'],
      'updated_on' => $state['updated_on'],
    );
  }
}
if (!function_exists('flipflap_ws_plugin_deactivate')) {
  function flipflap_ws_plugin_deactivate($params, &$service) {
    if ($err = jm_ws_guard_token($params)) {
      return $err;
    }
    if (!is_webmaster()) {
      return new PwgError(403, 'webmaster');
    }
    $id = (string) $params['id'];
    if ($id === FLIPFLAP_ID) {
      return array('id' => $id, 'ok' => false, 'reason' => 'self');
    }
    $state = flipflap_state_load();
    if ($state === null) {
      return array('id' => $id, 'ok' => false, 'reason' => 'not_inscribed');
    }
    if (!in_array($id, flipflap_state_ids($state), true)) {
      return array('id' => $id, 'ok' => false, 'reason' => 'not_inscribed');
    }
    flipflap_perform('deactivate', $id);
    $inventory = flipflap_inventory();
    $ok = !in_array($id, $inventory['active_ids'], true);
    if (!$ok) {
      flipflap_state_store(flipflap_state_forget($state, $id));
    }
    return array('id' => $id, 'ok' => $ok, 'reason' => $ok ? '' : 'perform_failed');
  }
}
if (!function_exists('flipflap_ws_restore_plan')) {
  function flipflap_ws_restore_plan($params, &$service) {
    if ($err = jm_ws_guard_token($params)) {
      return $err;
    }
    $state = flipflap_state_load();
    if ($state === null) {
      return array(
        'has_state'      => false,
        'restore'        => array(),
        'missing'        => array(),
        'already_active' => array(),
        'new_since'      => array(),
        'frozen'         => array(),
        'has_divergence' => false,
      );
    }
    $inventory = flipflap_inventory();
    $plan = flipflap_restore_plan($state, $inventory['installed'], $inventory['active_ids']);
    $plan['has_state']  = true;
    $plan['created_on'] = $state['created_on'];
    $plan['updated_on'] = $state['updated_on'];
    $plan['gallery_locked'] = flipflap_gallery_is_locked();
    return $plan;
  }
}
if (!function_exists('flipflap_ws_plugin_activate')) {
  function flipflap_ws_plugin_activate($params, &$service) {
    if ($err = jm_ws_guard_token($params)) {
      return $err;
    }
    if (!is_webmaster()) {
      return new PwgError(403, 'webmaster');
    }
    $id = (string) $params['id'];
    $state = flipflap_state_load();
    if ($state === null) {
      return array('id' => $id, 'ok' => false, 'reason' => 'not_inscribed');
    }
    if (!in_array($id, flipflap_state_ids($state), true)) {
      return array('id' => $id, 'ok' => false, 'reason' => 'not_inscribed');
    }
    if (flipflap_state_is_frozen($state, $id)) {
      flipflap_state_store(flipflap_state_forget($state, $id));
      return array('id' => $id, 'ok' => true, 'reason' => 'frozen');
    }
    $inventory = flipflap_inventory();
    if (!isset($inventory['installed'][$id])) {
      flipflap_state_store(flipflap_state_forget($state, $id));
      return array('id' => $id, 'ok' => false, 'reason' => 'missing');
    }
    $ok = flipflap_perform('activate', $id);
    if ($ok) {
      flipflap_state_store(flipflap_state_forget($state, $id));
    }
    return array('id' => $id, 'ok' => $ok, 'reason' => $ok ? '' : 'perform_failed');
  }
}
if (!function_exists('flipflap_ws_plugin_freeze')) {
  function flipflap_ws_plugin_freeze($params, &$service) {
    if ($err = jm_ws_guard_token($params)) {
      return $err;
    }
    $id     = (string) $params['id'];
    $wanted = flipflap_conf_bool($params['frozen']);
    $state = flipflap_state_load();
    if ($state === null || !in_array($id, flipflap_state_ids($state), true)) {
      return array('id' => $id, 'ok' => false, 'frozen' => false, 'reason' => 'not_inscribed');
    }
    flipflap_state_store(flipflap_state_set_frozen($state, $id, $wanted));
    $reread = flipflap_state_load();
    $actual = ($reread !== null) && flipflap_state_is_frozen($reread, $id);
    return array(
      'id'     => $id,
      'ok'     => ($actual === $wanted),
      'frozen' => $actual,
      'reason' => ($actual === $wanted) ? '' : 'write_failed',
    );
  }
}
if (!function_exists('flipflap_ws_state_delete')) {
  function flipflap_ws_state_delete($params, &$service) {
    if ($err = jm_ws_guard_token($params)) {
      return $err;
    }
    $state   = flipflap_state_load();
    $dropped = ($state === null) ? 0 : count($state['plugins']);
    flipflap_state_clear();
    return array('deleted' => true, 'dropped' => $dropped);
  }
}
if (!function_exists('flipflap_ws_gallery_lock_set')) {
  function flipflap_ws_gallery_lock_set($params, &$service) {
    if ($err = jm_ws_guard_token($params)) {
      return $err;
    }
    $wanted = flipflap_conf_bool($params['locked']);
    $actual = flipflap_gallery_lock_set($wanted);
    return array(
      'locked' => $actual,
      'ok'     => ($actual === $wanted),
    );
  }
}
if (!function_exists('flipflap_ws_safe_mode_set')) {
  function flipflap_ws_safe_mode_set($params, &$service) {
    if ($err = jm_ws_guard_token($params)) {
      return $err;
    }
    $wanted = flipflap_conf_bool($params['enabled']);
    if ($wanted && !flipflap_safe_mode_supported()) {
      return new PwgError(412, 'safe_mode_unsupported');
    }
    $actual = flipflap_safe_mode_set($wanted);
    return array(
      'enabled' => $actual,
      'ok'      => ($actual === $wanted),
    );
  }
}
