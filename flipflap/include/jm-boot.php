<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
if (!function_exists('jm_boot_query_active_plugins')) {
  function jm_boot_query_active_plugins(): array {
    if (!function_exists('query2array') || !defined('PLUGINS_TABLE')) return [];
    $rows = query2array("SELECT id FROM " . PLUGINS_TABLE . " WHERE state='active'");
    $ids = [];
    foreach ($rows as $row) {
      if (isset($row['id'])) $ids[] = $row['id'];
    }
    return $ids;
  }
}
if (!function_exists('jm_boot_read_manifest')) {
  function jm_boot_read_manifest(string $plugin_id): ?array {
    if (!defined('PHPWG_PLUGINS_PATH')) return null;
    $path = PHPWG_PLUGINS_PATH . $plugin_id . '/include/jm-build-info.php';
    if (!is_file($path)) return null;
    $data = @include $path;
    return is_array($data) ? $data : null;
  }
}
if (!function_exists('jm_boot_plugin_path')) {
  function jm_boot_plugin_path(string $plugin_id): string {
    return defined('PHPWG_PLUGINS_PATH') ? PHPWG_PLUGINS_PATH . $plugin_id . '/' : '';
  }
}
if (!function_exists('jm_boot_path_normalize')) {
  function jm_boot_path_normalize(string $path): string {
    $path = str_replace('\\', '/', $path);
    $prefix = '';
    if (preg_match('#^([A-Za-z]:)?/#', $path, $m) || preg_match('#^[A-Za-z]:#', $path, $m)) {
      $prefix = $m[0];
    }
    $segments = [];
    foreach (explode('/', substr($path, strlen($prefix))) as $segment) {
      if ($segment === '' || $segment === '.') continue;
      if ($segment === '..') {
        array_pop($segments); continue;
      }
      $segments[] = $segment;
    }
    $root = rtrim($prefix, '/');
    return $root . ($prefix !== '' ? '/' : '') . implode('/', $segments);
  }
}
if (!function_exists('jm_boot_path_under')) {
  function jm_boot_path_under(string $path, string $root): bool {
    if ($root === '') return false;
    if (DIRECTORY_SEPARATOR === '\\') {
      $path = strtolower($path); $root = strtolower($root);
    }
    return $path === $root || strpos($path, rtrim($root, '/') . '/') === 0;
  }
}
if (!function_exists('jm_boot_path_contained')) {
  function jm_boot_path_contained(string $path, string $root): bool {
    if (!jm_boot_path_under(jm_boot_path_normalize($path), jm_boot_path_normalize($root))) {
      return false;
    }
    $real_root = @realpath($root);
    $real_dir  = @realpath(dirname($path));
    if ($real_root !== false && $real_dir !== false) {
      $resolved = jm_boot_path_normalize($real_dir) . '/' . basename($path);
      if (!jm_boot_path_under($resolved, jm_boot_path_normalize($real_root))) return false;
    }
    return true;
  }
}
if (!function_exists('jm_boot_commons_dir_valid')) {
  function jm_boot_commons_dir_valid(string $dir): bool {
    if ($dir === '' || strpos($dir, "\0") !== false) return false;
    $norm = str_replace('\\', '/', $dir);
    if ($norm[0] === '/') return false;                  
    if (preg_match('#^[A-Za-z]:#', $norm)) return false;  
    foreach (explode('/', $norm) as $segment) {
      if ($segment === '..') return false;
    }
    return true;
  }
}
if (!function_exists('jm_boot_commons_name_valid')) {
  function jm_boot_commons_name_valid(string $name): bool {
    if (strpos($name, "\0") !== false || strpos($name, '..') !== false) return false;
    return (bool) preg_match('/^jm-[A-Za-z0-9._-]+\.php$/', $name);
  }
}
if (!function_exists('jm_boot_scan')) {
  function jm_boot_scan(array $cfg = []): array {
    static $cache = null;
    $injected = isset($cfg['query_active_plugins']) || isset($cfg['read_manifest']) || isset($cfg['plugin_path_resolver']);
    if (!$injected && $cache !== null) return $cache;
    $query_fn    = $cfg['query_active_plugins'] ?? 'jm_boot_query_active_plugins';
    $manifest_fn = $cfg['read_manifest']        ?? 'jm_boot_read_manifest';
    $path_fn     = $cfg['plugin_path_resolver'] ?? 'jm_boot_plugin_path';
    $out = [];
    foreach ((is_callable($query_fn) ? $query_fn() : []) as $id) {
      $base = is_callable($path_fn) ? $path_fn($id) : '';
      if ($base === '' || !@is_file($base . 'main.inc.php')) continue; 
      $manifest = is_callable($manifest_fn) ? $manifest_fn($id) : null;
      if (!is_array($manifest) || empty($manifest['commons']) || !is_array($manifest['commons'])) continue;
      $dir = !empty($manifest['commons_dir']) ? $manifest['commons_dir'] : 'include';
      if (!is_string($dir) || !jm_boot_commons_dir_valid($dir)) {
        error_log('[jm-boot] commons_dir invalide dans le manifeste du plugin "' . $id
          . '" (' . (is_string($dir) ? $dir : gettype($dir)) . ') — plugin écarté de l\'élection');
        continue;
      }
      $out[$id] = [
        'base'    => $base,
        'dir'     => $dir,
        'commons' => $manifest['commons'],
      ];
    }
    if (!$injected) $cache = $out;
    return $out;
  }
}
if (!function_exists('jm_boot_freshness_key')) {
  function jm_boot_freshness_key(array $entry): string {
    if (!empty($entry['datetime']) && is_string($entry['datetime'])) {
      return $entry['datetime'];
    }
    $date = (!empty($entry['date']) && is_string($entry['date'])) ? $entry['date'] : '0000-00-00';
    return $date . 'T00:00:00Z';
  }
}
if (!function_exists('jm_boot_compare_rows')) {
  function jm_boot_compare_rows(array $a, array $b): int {
    $cmp = strcmp($b['stamp'], $a['stamp']);
    return $cmp !== 0 ? $cmp : strcmp($a['id'], $b['id']);
  }
}
if (!function_exists('jm_boot_ranked_candidates')) {
  function jm_boot_ranked_candidates(string $commons_name, array $cfg = []): array {
    if (!jm_boot_commons_name_valid($commons_name)) {
      error_log('[jm-boot] nom de commun invalide, élection refusée : ' . $commons_name);
      return [];
    }
    $rows = [];
    foreach (jm_boot_scan($cfg) as $id => $info) {
      $entry = $info['commons'][$commons_name] ?? null;
      if (!is_array($entry)) continue;
      $stamp = jm_boot_freshness_key($entry);
      $path = rtrim($info['base'], '/\\') . '/' . trim($info['dir'], '/\\') . '/' . $commons_name;
      $root = defined('PHPWG_PLUGINS_PATH') ? PHPWG_PLUGINS_PATH : $info['base'];
      if (!jm_boot_path_contained($path, $root)) {
        error_log('[jm-boot] candidat hors du répertoire des plugins, écarté : ' . $path
          . ' (plugin "' . $id . '", racine ' . $root . ')');
        continue;
      }
      $rows[] = ['id' => (string) $id, 'stamp' => $stamp, 'path' => $path];
    }
    usort($rows, 'jm_boot_compare_rows');
    return $rows;
  }
}
if (!function_exists('jm_boot_local_candidate')) {
  function jm_boot_local_candidate(string $commons_name, string $local_dir): ?array {
    static $manifests = [];
    if (!jm_boot_commons_name_valid($commons_name)) return null;
    $local_dir = rtrim($local_dir, '/\\');
    if ($local_dir === '') return null;
    if (!array_key_exists($local_dir, $manifests)) {
      $file = $local_dir . '/jm-build-info.php';
      $data = @is_file($file) ? @include $file : null;
      $manifests[$local_dir] = is_array($data) ? $data : null;
    }
    $manifest = $manifests[$local_dir];
    if ($manifest === null) return null;
    $entry = $manifest['commons'][$commons_name] ?? null;
    if (!is_array($entry)) return null;
    $dir = !empty($manifest['commons_dir']) ? $manifest['commons_dir'] : 'include';
    if (!is_string($dir) || !jm_boot_commons_dir_valid($dir)) {
      error_log('[jm-boot] commons_dir invalide dans le manifeste de ' . $local_dir
        . ' — copie locale écartée de l\'élection');
      return null;
    }
    if (!jm_boot_same_file(dirname($local_dir) . '/' . $dir, $local_dir)) return null;
    $path = $local_dir . '/' . $commons_name;
    if (!jm_boot_path_contained($path, $local_dir)) {
      error_log('[jm-boot] copie locale hors de son dossier, écartée : ' . $path);
      return null;
    }
    return ['id' => '', 'stamp' => jm_boot_freshness_key($entry), 'path' => $path];
  }
}
if (!function_exists('jm_boot_same_file')) {
  function jm_boot_same_file(string $a, string $b): bool {
    $real_a = @realpath($a);
    $real_b = @realpath($b);
    $a = jm_boot_path_normalize($real_a !== false ? $real_a : $a);
    $b = jm_boot_path_normalize($real_b !== false ? $real_b : $b);
    return DIRECTORY_SEPARATOR === '\\' ? strtolower($a) === strtolower($b) : $a === $b;
  }
}
if (!function_exists('jm_boot_candidates')) {
  function jm_boot_candidates(string $commons_name, array $cfg = []): array {
    if (!jm_boot_commons_name_valid($commons_name)) {
      error_log('[jm-boot] nom de commun invalide, élection refusée : ' . $commons_name);
      return [];
    }
    $rows = [];
    foreach (jm_boot_scan($cfg) as $id => $info) {
      $entry = $info['commons'][$commons_name] ?? null;
      if (!is_array($entry)) continue;
      $stamp = jm_boot_freshness_key($entry);
      $path = rtrim($info['base'], '/\\') . '/' . trim($info['dir'], '/\\') . '/' . $commons_name;
      $root = defined('PHPWG_PLUGINS_PATH') ? PHPWG_PLUGINS_PATH : $info['base'];
      if (!jm_boot_path_contained($path, $root)) {
        error_log('[jm-boot] candidat hors du répertoire des plugins, écarté : ' . $path
          . ' (plugin "' . $id . '", racine ' . $root . ')');
        continue;
      }
      $rows[] = ['id' => $id, 'stamp' => $stamp, 'path' => $path];
    }
    usort($rows, function (array $a, array $b): int {
      $cmp = strcmp($b['stamp'], $a['stamp']);
      return $cmp !== 0 ? $cmp : strcmp($a['id'], $b['id']);
    });
    return array_column($rows, 'path');
  }
}
if (!function_exists('jm_boot_require_one')) {
  function jm_boot_require_one(string $commons_name, string $local_dir, array $cfg = []): bool {
    if (!jm_boot_commons_name_valid($commons_name)) {
      error_log('[jm-boot] nom de commun invalide, chargement refusé : ' . $commons_name);
      return false;
    }
    $rows = jm_boot_ranked_candidates($commons_name, $cfg);
    $local = jm_boot_local_candidate($commons_name, $local_dir);
    if ($local !== null) {
      foreach ($rows as $row) {
        if (jm_boot_same_file($row['path'], $local['path'])) {
          $local = null; break;
        }
      }
    }
    if ($local !== null) {
      $rows[] = $local;
      usort($rows, 'jm_boot_compare_rows');
    }
    foreach (array_column($rows, 'path') as $candidate_path) {
      if (@is_readable($candidate_path)) {
        require_once $candidate_path; return true;
      }
    }
    $local_path = rtrim($local_dir, '/\\') . '/' . $commons_name;
    if (is_readable($local_path)) {
      require_once $local_path; return true;
    }
    return false;
  }
}
if (!function_exists('jm_boot_resolve_one')) {
  function jm_boot_resolve_one(string $commons_name, string $local_dir, array $cfg = []): string {
    if (!jm_boot_commons_name_valid($commons_name)) {
      error_log('[jm-boot] nom de commun invalide, résolution refusée : ' . $commons_name);
      return '';
    }
    $rows = jm_boot_ranked_candidates($commons_name, $cfg);
    $local = jm_boot_local_candidate($commons_name, $local_dir);
    if ($local !== null) {
      foreach ($rows as $row) {
        if (jm_boot_same_file($row['path'], $local['path'])) {
          $local = null; break;
        }
      }
    }
    if ($local !== null) {
      $rows[] = $local;
      usort($rows, 'jm_boot_compare_rows');
    }
    foreach (array_column($rows, 'path') as $candidate_path) {
      if (@is_readable($candidate_path)) {
        return $candidate_path;
      }
    }
    $local_path = rtrim($local_dir, '/\\') . '/' . $commons_name;
    return is_readable($local_path) ? $local_path : '';
  }
}
