<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('jm_asset_path')) {
  function jm_asset_path($root, $rel, $opts = array()) {
    $css_family    = !empty($opts['css_family']);
    $scss_fallback = !empty($opts['scss_fallback']);
    $with_version  = !empty($opts['with_version']);
    $restrict      = isset($opts['restrict_extensions']) ? $opts['restrict_extensions'] : null;
    $info = pathinfo($rel);
    $ext  = isset($info['extension']) ? $info['extension'] : '';
    if ($ext === '' || ($restrict !== null && !in_array($ext, $restrict))) {
      return $rel;
    }
    $dir  = ($info['dirname'] === '.' ? '' : $info['dirname'] . '/');
    $base = $dir . $info['filename'];
    if ($css_family && ($ext === 'css' || $ext === 'scss')) {
      $candidates = array($base . '.min.css', $base . '.css');
      if ($scss_fallback) {
        $candidates[] = $base . '.scss';
      }
    } else {
      $candidates = array($base . '.min.' . $ext, $base . '.' . $ext);
    }
    $root = rtrim($root, '/\\') . '/';
    foreach ($candidates as $candidate) {
      $full = $root . $candidate;
      if (is_file($full)) {
        return $with_version ? $candidate . '?v=' . filemtime($full) : $candidate;
      }
    }
    error_log(
      "jm_asset_path() : aucun candidat trouvé pour '$rel' sous '$root' — asset "
      . "absent, ou fenêtre de remplacement d'une mise à jour (cf. piwigo_local#801)."
    );
    return $rel;
  }
}
if (!function_exists('jm_asset_url')) {
  function jm_asset_url($url_base, $root, $rel, $opts = array()) {
    return rtrim($url_base, '/') . '/' . jm_asset_path($root, $rel, $opts);
  }
}
if (!function_exists('jm_css_bundle')) {
  function jm_css_bundle($template, $common_url, $delta_url = null, $extra_urls = array()) {
    $urls = array($common_url);
    if ($delta_url !== null && $delta_url !== '') {
      $urls[] = $delta_url;
    }
    foreach ($extra_urls as $extra) {
      if ($extra !== null && $extra !== '') {
        $urls[] = $extra;
      }
    }
    foreach ($urls as $url) {
      $template->append(
        'head_elements',
        '<link rel="stylesheet" href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">'
      );
    }
  }
}
if (!function_exists('jm_asset_version')) {
  function jm_asset_version($path) {
    $full = PHPWG_ROOT_PATH . $path;
    return is_file($full) ? filemtime($full) : 0;
  }
}
if (!function_exists('jm_combine_css')) {
  function jm_combine_css($template, $params) {
    if (!array_key_exists('version', $params) && isset($params['path'])) {
      $params['version'] = jm_asset_version($params['path']);
    }
    $template->func_combine_css($params);
  }
}
if (!function_exists('jm_combine_script')) {
  function jm_combine_script($template, $params) {
    if (!array_key_exists('version', $params) && isset($params['path'])) {
      $params['version'] = jm_asset_version($params['path']);
    }
    $template->func_combine_script($params);
  }
}
