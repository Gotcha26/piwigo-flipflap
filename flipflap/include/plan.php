<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('flipflap_restore_plan')) {
  function flipflap_restore_plan(array $state, array $installed, array $active_ids) {
    $active   = array_flip($active_ids);
    $inscribed = array();
    $at_cut   = isset($state['active_at_cut']) ? array_flip($state['active_at_cut']) : null;
    $restore        = array();
    $missing        = array();
    $already_active = array();
    $frozen         = array();
    foreach ($state['plugins'] as $entry) {
      $id = $entry['id'];
      $inscribed[$id] = true;
      if (!isset($installed[$id])) {
        $missing[] = $entry;
      } elseif (isset($active[$id])) {
        $already_active[] = $entry;
      } elseif (!empty($entry['frozen'])) {
        $frozen[] = $entry;
      } else {
        $restore[] = $entry;
      }
    }
    $new_since = array();
    foreach ($at_cut === null ? array() : $active_ids as $id) {
      if (isset($inscribed[$id]) || isset($at_cut[$id]) || $id === FLIPFLAP_ID) {
        continue;
      }
      $new_since[] = array(
        'id'   => $id,
        'name' => isset($installed[$id]['name']) ? $installed[$id]['name'] : $id,
      );
    }
    return array(
      'restore'        => $restore,
      'missing'        => $missing,
      'already_active' => $already_active,
      'frozen'         => $frozen,
      'new_since'      => $new_since,
      'has_divergence' => (!empty($missing) || !empty($already_active)),
    );
  }
}
