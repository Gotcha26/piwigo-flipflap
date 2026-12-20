<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('flipflap_state_new')) {
  function flipflap_state_new($now, $active_ids = null) {
    $state = array(
      'created_on' => (int) $now,
      'updated_on' => (int) $now,
      'plugins'    => array(),
    );
    if ($active_ids !== null) {
      $state['active_at_cut'] = array_values($active_ids);
    }
    return $state;
  }
}
if (!function_exists('flipflap_state_ids')) {
  function flipflap_state_ids(array $state) {
    $ids = array();
    foreach ($state['plugins'] as $entry) {
      $ids[] = $entry['id'];
    }
    return $ids;
  }
}
if (!function_exists('flipflap_state_is_empty')) {
  function flipflap_state_is_empty(array $state) {
    return empty($state['plugins']);
  }
}
if (!function_exists('flipflap_state_merge')) {
  function flipflap_state_merge(array $state, array $entries, $now) {
    $known = array_flip(flipflap_state_ids($state));
    $added = false;
    foreach ($entries as $entry) {
      $id = isset($entry['id']) ? (string) $entry['id'] : '';
      if ($id === '') {
        continue;
      }
      if ($id === FLIPFLAP_ID) {
        continue;
      }
      if (isset($known[$id])) {
        continue;
      }
      $state['plugins'][] = array(
        'id'      => $id,
        'name'    => isset($entry['name'])    ? (string) $entry['name']    : $id,
        'version' => isset($entry['version']) ? (string) $entry['version'] : '',
      );
      $known[$id] = true;
      $added = true;
    }
    if ($added) {
      $state['updated_on'] = (int) $now;
    }
    return $state;
  }
}
if (!function_exists('flipflap_state_forget')) {
  function flipflap_state_forget(array $state, $id) {
    $kept = array();
    foreach ($state['plugins'] as $entry) {
      if ($entry['id'] !== $id) {
        $kept[] = $entry;
      }
    }
    $state['plugins'] = $kept;
    return $state;
  }
}
if (!function_exists('flipflap_state_set_frozen')) {
  function flipflap_state_set_frozen(array $state, $id, $frozen) {
    $rebuilt = array();
    foreach ($state['plugins'] as $entry) {
      if ($entry['id'] === $id) {
        if ($frozen) {
          $entry['frozen'] = true;
        } else {
          unset($entry['frozen']);   
        }
      }
      $rebuilt[] = $entry;
    }
    $state['plugins'] = $rebuilt;
    return $state;
  }
}
if (!function_exists('flipflap_state_is_frozen')) {
  function flipflap_state_is_frozen(array $state, $id) {
    foreach ($state['plugins'] as $entry) {
      if ($entry['id'] === $id) {
        return !empty($entry['frozen']);
      }
    }
    return false;
  }
}
if (!function_exists('flipflap_state_frozen_ids')) {
  function flipflap_state_frozen_ids(array $state) {
    $ids = array();
    foreach ($state['plugins'] as $entry) {
      if (!empty($entry['frozen'])) {
        $ids[] = $entry['id'];
      }
    }
    return $ids;
  }
}
if (!function_exists('flipflap_state_restorable_count')) {
  function flipflap_state_restorable_count(array $state) {
    $n = 0;
    foreach ($state['plugins'] as $entry) {
      if (empty($entry['frozen'])) {
        $n++;
      }
    }
    return $n;
  }
}
if (!function_exists('flipflap_state_encode')) {
  function flipflap_state_encode(array $state) {
    return json_encode($state);
  }
}
if (!function_exists('flipflap_state_decode')) {
  function flipflap_state_decode($json) {
    if (!is_string($json) || $json === '') {
      return null;
    }
    $data = json_decode($json, true);
    if (!is_array($data)) {
      return null;
    }
    if (!isset($data['created_on'], $data['updated_on']) || !isset($data['plugins'])) {
      return null;
    }
    if (!is_array($data['plugins'])) {
      return null;
    }
    $state = array(
      'created_on' => (int) $data['created_on'],
      'updated_on' => (int) $data['updated_on'],
      'plugins'    => array_values($data['plugins']),
    );
    if (isset($data['active_at_cut']) && is_array($data['active_at_cut'])) {
      $state['active_at_cut'] = array_values($data['active_at_cut']);
    }
    return $state;
  }
}
