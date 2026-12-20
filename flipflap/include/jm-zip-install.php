<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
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
jm_boot_require_one('jm-download-hardened.php', dirname(__FILE__));
if (!function_exists('jm_selfupdate_rmdir')) {
  function jm_selfupdate_rmdir($dir) {
    if (is_link($dir)) {
      @unlink($dir); return;
    }
    if (!is_dir($dir)) return;
    $iterator = new RecursiveIteratorIterator(
      new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
      RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($iterator as $item) {
      $item->isDir() ? rmdir($item->getRealPath()) : unlink($item->getRealPath());
    }
    rmdir($dir);
  }
}
if (!function_exists('jm_selfupdate_clean_stale_tmp')) {
  function jm_selfupdate_clean_stale_tmp($dir) {
    if (!is_dir($dir)) return;
    $iterator = new RecursiveIteratorIterator(
      new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS)
    );
    foreach ($iterator as $item) {
      if (!$item->isDir() && substr($item->getFilename(), -7) === '.jm-tmp') {
        @unlink($item->getRealPath());
      }
    }
  }
}
if (!function_exists('jm_zip_install_copy_recursive')) {
  function jm_zip_install_copy_recursive($src, $dst, array $last = []) {
    jm_selfupdate_clean_stale_tmp($dst);
    $differes = [];
    $iterator = new RecursiveIteratorIterator(
      new RecursiveDirectoryIterator($src, RecursiveDirectoryIterator::SKIP_DOTS),
      RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($iterator as $item) {
      $sub = $iterator->getSubPathname();
      if (strpos($sub, '..') !== false || strpos($sub, "\0") !== false) {
        return ['ok' => false, 'error' => 'copy_failed'];
      }
      $target = $dst . '/' . $sub;
      if ($item->isDir()) {
        if (!is_dir($target) && !mkdir($target, 0755, true)) {
          return ['ok' => false, 'error' => 'copy_failed'];
        }
        continue;
      }
      if (in_array(str_replace('\\', '/', $sub), $last, true)) {
        $differes[str_replace('\\', '/', $sub)] = $item->getRealPath();
        continue;
      }
      $tmp_target = $target . '.jm-tmp';
      if (!copy($item->getRealPath(), $tmp_target)) {
        @unlink($tmp_target);
        return ['ok' => false, 'error' => 'copy_failed'];
      }
      if (!@rename($tmp_target, $target)) {
        @unlink($tmp_target);
        return ['ok' => false, 'error' => 'rename_failed'];
      }
    }
    $poses = [];
    $defaire = static function () use (&$poses, $dst) {
      foreach ($poses as $rel => $avant) {
        if ($avant === null) {
          @unlink($dst . '/' . $rel);
        } else {
          @file_put_contents($dst . '/' . $rel, $avant);
        }
      }
    };
    foreach ($last as $rel) {
      if (!isset($differes[$rel])) {
        continue;
      }
      $tmp_target = $dst . '/' . $rel . '.jm-tmp';
      if (!@copy($differes[$rel], $tmp_target)) {
        @unlink($tmp_target);
        $defaire();
        return ['ok' => false, 'error' => 'copy_failed'];
      }
      $avant = is_file($dst . '/' . $rel) ? @file_get_contents($dst . '/' . $rel) : null;
      if (!@rename($tmp_target, $dst . '/' . $rel)) {
        @unlink($tmp_target);
        $defaire();
        return ['ok' => false, 'error' => 'rename_failed'];
      }
      $poses[$rel] = $avant === false ? null : $avant;
    }
    return ['ok' => true, 'error' => null];
  }
}
if (!function_exists('jm_selfupdate_reset_opcache')) {
  function jm_selfupdate_reset_opcache($plugin_dir = null) {
    $lire_etat = static function () {
      if (!function_exists('opcache_get_status')) {
        return null;
      }
      $st = @opcache_get_status(false);
      return is_array($st) ? $st : null;
    };
    $scripts = static function ($st) {
      return (is_array($st) && isset($st['opcache_statistics']['num_cached_scripts']))
        ? (int) $st['opcache_statistics']['num_cached_scripts'] : null;
    };
    if ($plugin_dir !== null && function_exists('opcache_invalidate') && is_dir($plugin_dir)) {
      $avant = $lire_etat();
      $ok = 0;
      $hors = 0;
      $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($plugin_dir, FilesystemIterator::SKIP_DOTS)
      );
      foreach ($it as $f) {
        if (substr($f->getFilename(), -4) !== '.php') {
          continue;
        }
        if (@opcache_invalidate($f->getPathname(), true)) {
          $ok++;
        } else {
          $hors++;
        }
      }
      $apres = $lire_etat();
      error_log(sprintf(
        '[jm-selfupdate] opcache_invalidate ciblé : %d évincés du cache, %d hors cache '
        . '(normal) | scripts %s -> %s',
        $ok,
        $hors,
        $scripts($avant) === null ? '?' : $scripts($avant),
        $scripts($apres) === null ? '?' : $scripts($apres)
      ));
      return;
    }
    if (!function_exists('opcache_reset')) {
      error_log('[jm-selfupdate] opcache : ni opcache_invalidate() ni opcache_reset() '
              . 'disponibles — aucune invalidation (cf. piwigo_local#801).');
      return;
    }
    $avant = $lire_etat();
    $ret   = @opcache_reset();
    $apres = $lire_etat();
    error_log(sprintf(
      '[jm-selfupdate] REPLI opcache_reset() retour=%s | scripts %s -> %s | '
      . 'ne purge pas, planifie un redémarrage dans la limite de force_restart_timeout.',
      $ret ? 'true' : 'false',
      $scripts($avant) === null ? '?' : $scripts($avant),
      $scripts($apres) === null ? '?' : $scripts($apres)
    ));
  }
}
if (!function_exists('jm_selfupdate_flush_smarty_cache')) {
  function jm_selfupdate_flush_smarty_cache($plugin_dir) {
    if (!defined('PHPWG_ROOT_PATH')) return 0;
    $tpl_cache_dir = PHPWG_ROOT_PATH . '_data/templates_c/';
    if (!is_dir($tpl_cache_dir)) return 0;
    $needle  = '/' . basename($plugin_dir) . '/';
    $cleared = 0;
    $files   = glob($tpl_cache_dir . '*.tpl.php') ?: [];
    foreach ($files as $f) {
      $head = @file_get_contents($f, false, null, 0, 512);
      if ($head !== false && strpos($head, $needle) !== false) {
        if (@unlink($f)) $cleared++;
      }
    }
    return $cleared;
  }
}
if (!function_exists('jm_selfupdate_path_creatable')) {
  function jm_selfupdate_path_creatable($path) {
    if (is_dir($path)) {
      return is_writable($path);
    }
    if (is_file($path)) {
      return is_writable(dirname($path));
    }
    $parent = dirname($path);
    if ($parent === $path) {
      return false; 
    }
    return jm_selfupdate_path_creatable($parent);
  }
}
if (!function_exists('jm_selfupdate_check_write_plan')) {
  function jm_selfupdate_check_write_plan($source, $plugin_dir) {
    $iterator = new RecursiveIteratorIterator(
      new RecursiveDirectoryIterator($source, RecursiveDirectoryIterator::SKIP_DOTS),
      RecursiveIteratorIterator::SELF_FIRST
    );
    $needed = 0;
    foreach ($iterator as $item) {
      $target = $plugin_dir . '/' . $iterator->getSubPathname();
      if (!jm_selfupdate_path_creatable($target)) {
        return ['ok' => false, 'error' => 'target_not_writable', 'path' => $target];
      }
      if ($item->isFile()) {
        $needed += $item->getSize();
      }
    }
    if (php_sapi_name() === 'cli' && isset($GLOBALS['JM_TEST_DISK_FREE_OVERRIDE'])) {
      $free = $GLOBALS['JM_TEST_DISK_FREE_OVERRIDE'];
    } else {
      $free = @disk_free_space($plugin_dir);
    }
    if ($free !== false) {
      $margin = max($needed * 0.10, 5 * 1024 * 1024);
      if ($free < $needed + $margin) {
        return ['ok' => false, 'error' => 'disk_space_insufficient', 'path' => null];
      }
    }
    return ['ok' => true, 'error' => null, 'path' => null];
  }
}
if (!function_exists('jm_selfupdate_read_build_info')) {
  function jm_selfupdate_read_build_info($dir) {
    $path = rtrim($dir, '/\\') . '/include/jm-build-info.php';
    if (!is_readable($path)) return null;
    try {
      $data = @include $path;
    } catch (Throwable $e) {
      return null;
    }
    return is_array($data) ? $data : null;
  }
}
if (!function_exists('jm_selfupdate_inventory_path_safe')) {
  function jm_selfupdate_inventory_path_safe($path) {
    if (!is_string($path) || $path === '' || strpos($path, "\0") !== false) return false;
    if ($path[0] === '/' || $path[0] === '\\' || (isset($path[1]) && $path[1] === ':')) return false;
    foreach (preg_split('#[/\\\\]#', $path) as $segment) {
      if ($segment === '..') return false;
    }
    return true;
  }
}
if (!function_exists('jm_selfupdate_purge_empty_dirs')) {
  function jm_selfupdate_purge_empty_dirs($touched_dirs, $plugin_dir_norm) {
    $pruned = [];
    $dirs = array_keys($touched_dirs);
    usort($dirs, function ($a, $b) { return strlen($b) - strlen($a); });
    foreach ($dirs as $dir) {
      while ($dir !== $plugin_dir_norm && is_dir($dir)) {
        $entries = @scandir($dir);
        if ($entries === false) break;
        $real_entries = array_values(array_diff($entries, ['.', '..']));
        if (count($real_entries) > 1) break;
        if (count($real_entries) === 1) {
          if ($real_entries[0] !== 'index.php') break;
          @unlink($dir . '/index.php');
        }
        if (!@rmdir($dir)) break;
        $pruned[] = $dir;
        $dir = dirname($dir);
      }
    }
    return $pruned;
  }
}
if (!function_exists('jm_selfupdate_prune_removed_files')) {
  function jm_selfupdate_prune_removed_files($plugin_dir, $old_info, $new_info, array $exclude_prefixes = []) {
    $report = ['removed' => [], 'pruned_dirs' => []];
    if (!is_array($old_info) || !is_array($new_info)) return $report;
    if (!isset($old_info['edition'], $old_info['files'], $new_info['edition'], $new_info['files'])) {
      return $report;
    }
    if (!is_string($old_info['edition']) || !is_string($new_info['edition'])) return $report;
    if (!is_array($old_info['files']) || !is_array($new_info['files'])) return $report;
    if ($old_info['edition'] !== $new_info['edition']) return $report;
    $old_files = array_filter($old_info['files'], 'jm_selfupdate_inventory_path_safe');
    $new_files = array_filter($new_info['files'], 'jm_selfupdate_inventory_path_safe');
    $new_files_lc = array_map('strtolower', $new_files);
    $removed = array_filter(array_diff($old_files, $new_files), function ($f) use ($new_files_lc) {
      return !in_array(strtolower($f), $new_files_lc, true);
    });
    if ($exclude_prefixes) {
      $removed = array_filter($removed, function ($rel) use ($exclude_prefixes) {
        foreach ($exclude_prefixes as $prefix) {
          if ($prefix !== '' && strpos($rel, $prefix) === 0) return false;
        }
        return true;
      });
    }
    $plugin_dir_real = realpath($plugin_dir);
    if ($plugin_dir_real === false) return $report;
    $plugin_dir_norm = rtrim($plugin_dir, '/\\');
    $touched_dirs = [];
    foreach ($removed as $rel) {
      $target = $plugin_dir_norm . '/' . $rel;
      $real_parent = realpath(dirname($target));
      if ($real_parent === false
          || strpos($real_parent . DIRECTORY_SEPARATOR, $plugin_dir_real . DIRECTORY_SEPARATOR) !== 0) {
        continue;
      }
      if (is_file($target) && @unlink($target)) {
        $report['removed'][] = $rel;
        $touched_dirs[dirname($target)] = true;
      }
    }
    $report['pruned_dirs'] = jm_selfupdate_purge_empty_dirs($touched_dirs, $plugin_dir_norm);
    return $report;
  }
}
if (!function_exists('jm_selfupdate_preserve_newer')) {
  function jm_selfupdate_preserve_newer($staging_source, $plugin_dir, array $dirs) {
    $preserved = [];
    foreach ($dirs as $rel_container => $version_reader) {
      if (!is_callable($version_reader)) continue;
      $rel_container = trim((string) $rel_container, '/\\');
      if ($rel_container === '') continue;
      $staging_container = rtrim($staging_source, '/\\') . '/' . $rel_container;
      $local_container   = rtrim($plugin_dir, '/\\') . '/' . $rel_container;
      if (!is_dir($staging_container) || !is_dir($local_container)) continue;
      foreach (scandir($staging_container) as $entry) {
        if ($entry === '.' || $entry === '..') continue;
        $staging_child = $staging_container . '/' . $entry;
        $local_child   = $local_container . '/' . $entry;
        if (!is_dir($staging_child) || !is_dir($local_child)) continue;
        if (is_link($staging_child) || is_link($local_child)) continue;
        $v_local   = call_user_func($version_reader, $local_child);
        $v_staging = call_user_func($version_reader, $staging_child);
        if (!is_string($v_local) || !is_string($v_staging)) continue;
        if ($v_local === '' || $v_staging === '') continue;
        if (version_compare($v_local, $v_staging, '>')) {
          jm_selfupdate_rmdir($staging_child);
          if (is_dir($staging_child)) {
            error_log('[jm-selfupdate] preservation abandonnee (staging non retire) : '
              . $rel_container . '/' . $entry);
            continue;   
          }
          $preserved[] = $rel_container . '/' . $entry . '/';
        }
      }
    }
    return $preserved;
  }
}
if (!function_exists('jm_zip_install_extract')) {
  function jm_zip_install_extract($zip_path, $plugin_dir, $tmp_prefix, array $opts = []) {
    $sentinel = $opts['sentinel_file'] ?? 'main.inc.php';
    $staging_dir = sys_get_temp_dir() . '/' . $tmp_prefix . '_staging_' . jm_selfupdate_tmp_suffix();
    if (is_link($staging_dir)) {
      error_log('[jm-selfupdate] staging refuse : le chemin temporaire est un lien symbolique');
      return ['ok' => false, 'error' => 'staging_invalid'];
    }
    if (is_dir($staging_dir)) {
      jm_selfupdate_rmdir($staging_dir);
    }
    $zip = new ZipArchive();
    $open_flags = defined('ZipArchive::CHECKCONS') ? ZipArchive::CHECKCONS : 0;
    if ($zip->open($zip_path, $open_flags) !== true) {
      return ['ok' => false, 'error' => 'zip_open_failed'];
    }
    if (!jm_selfupdate_zip_entries_safe($zip)) {
      $zip->close();
      return ['ok' => false, 'error' => 'zip_entry_rejected'];
    }
    if (!$zip->extractTo($staging_dir)) {
      $zip->close();
      jm_selfupdate_rmdir($staging_dir);
      return ['ok' => false, 'error' => 'zip_extract_failed'];
    }
    $zip->close();
    $source   = $staging_dir;
    $wrap_dir = $staging_dir . '/' . basename($plugin_dir);
    if (!file_exists($staging_dir . '/' . $sentinel) && is_dir($wrap_dir)) {
      $source = $wrap_dir;
    }
    if (!file_exists($source . '/' . $sentinel)) {
      jm_selfupdate_rmdir($staging_dir);
      return ['ok' => false, 'error' => 'staging_invalid'];
    }
    $preserved_prefixes = [];
    if (!empty($opts['preserve_newer_dirs']) && is_array($opts['preserve_newer_dirs'])) {
      $preserved_prefixes = jm_selfupdate_preserve_newer($source, $plugin_dir, $opts['preserve_newer_dirs']);
      if ($preserved_prefixes) {
        error_log('[jm-selfupdate] preservation : ' . implode(', ', $preserved_prefixes));
      }
    }
    $plan = jm_selfupdate_check_write_plan($source, $plugin_dir);
    if (!$plan['ok']) {
      if (!empty($plan['path'])) {
        error_log('[jm-selfupdate] preflight refuse (' . $plan['error'] . ') : ' . $plan['path']);
      }
      jm_selfupdate_rmdir($staging_dir);
      return ['ok' => false, 'error' => $plan['error']];
    }
    if (function_exists('set_time_limit')) {
      @set_time_limit(0);
    }
    $old_build_info = jm_selfupdate_read_build_info($plugin_dir);
    $new_build_info = jm_selfupdate_read_build_info($source);
    $copy_last = (!empty($opts['copy_last']) && is_array($opts['copy_last'])) ? $opts['copy_last'] : [];
    $copy = jm_zip_install_copy_recursive($source, $plugin_dir, $copy_last);
    jm_selfupdate_rmdir($staging_dir);
    if (!$copy['ok']) {
      if ($copy_last !== []) {
        jm_selfupdate_reset_opcache($plugin_dir);
        jm_selfupdate_flush_smarty_cache($plugin_dir);
      }
      return ['ok' => false, 'error' => $copy['error'] ?: 'copy_failed'];
    }
    jm_selfupdate_prune_removed_files($plugin_dir, $old_build_info, $new_build_info, $preserved_prefixes);
    jm_selfupdate_reset_opcache($plugin_dir);
    jm_selfupdate_flush_smarty_cache($plugin_dir);
    return ['ok' => true, 'error' => null];
  }
}
if (!function_exists('jm_zip_install_assert_version')) {
  function jm_zip_install_assert_version(string $plugin_dir, ?string $version_before, ?string $target = null, ?string $version_regex = null, ?callable $version_reader = null): array {
    if ($version_reader === null && !function_exists('jm_pem_read_plugin_version')) {
      return ['ok' => true, 'error' => null, 'effective_version' => null];
    }
    $effective = $version_reader !== null
      ? call_user_func($version_reader, $plugin_dir)
      : jm_pem_read_plugin_version($plugin_dir . '/main.inc.php', $version_regex);
    if ($effective === null) {
      return ['ok' => false, 'error' => 'version_read_failed', 'effective_version' => null];
    }
    if ($target !== null) {
      if ($effective !== $target) {
        return ['ok' => false, 'error' => 'version_mismatch', 'effective_version' => $effective];
      }
      return ['ok' => true, 'error' => null, 'effective_version' => $effective];
    }
    if ($version_before !== null && version_compare($effective, $version_before, '<')) {
      return ['ok' => false, 'error' => 'version_downgraded', 'effective_version' => $effective];
    }
    return ['ok' => true, 'error' => null, 'effective_version' => $effective];
  }
}
if (!function_exists('jm_selfupdate_copy_recursive')) {
  function jm_selfupdate_copy_recursive($src, $dst, array $last = []) {
    return jm_zip_install_copy_recursive($src, $dst, $last);
  }
}
if (!function_exists('jm_selfupdate_extract')) {
  function jm_selfupdate_extract($zip_path, $plugin_dir, $tmp_prefix, array $opts = []) {
    return jm_zip_install_extract($zip_path, $plugin_dir, $tmp_prefix, $opts);
  }
}
if (!function_exists('jm_selfupdate_assert_version')) {
  function jm_selfupdate_assert_version(string $plugin_dir, ?string $version_before, ?string $target = null, ?string $version_regex = null, ?callable $version_reader = null) {
    return jm_zip_install_assert_version($plugin_dir, $version_before, $target, $version_regex, $version_reader);
  }
}
