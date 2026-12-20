<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
require_once dirname(__FILE__) . '/repository.php';
if (!function_exists('flipflap_lock_notice_html')) {
  function flipflap_lock_notice_html($text, $link_label, $url) {
    return $text
      . ' <a class="ff-lock-notice__link" href="' . htmlspecialchars($url, ENT_QUOTES) . '">'
      . htmlspecialchars($link_label, ENT_QUOTES)
      . '</a>';
  }
}
if (!function_exists('flipflap_lock_notice_url')) {
  function flipflap_lock_notice_url() {
    return get_root_url()
      . 'admin.php?page=maintenance&action=unlock_gallery&pwg_token=' . get_pwg_token();
  }
}
if (!function_exists('flipflap_lock_notice_push')) {
  function flipflap_lock_notice_push(&$page) {
    if (!flipflap_gallery_is_locked()) {
      return false;
    }
    load_language('plugin.lang', FLIPFLAP_PATH, array('force_fallback' => 'en_UK'));
    $page['warnings'][] = flipflap_lock_notice_html(
      l10n('flipflap_notice_locked'),
      l10n('flipflap_notice_unlock'),
      flipflap_lock_notice_url()
    );
    return true;
  }
}
if (!function_exists('flipflap_lock_notice_inject_assets')) {
  function flipflap_lock_notice_inject_assets($template) {
    require_once dirname(__FILE__) . '/descriptor.php';
    jm_boot_require_one('jm-asset.php', dirname(__FILE__));
    if (!function_exists('flipflap_asset')) {
      return;   
    }
    $template->append('head_elements',
      '<script src="' . flipflap_asset('assets/js/flipflap-notice.js')
      . '" id="flipflap-notice-js"></script>'
    );
  }
}
if (!function_exists('flipflap_lock_notice_core_text')) {
  function flipflap_lock_notice_core_text() {
    return l10n('The gallery is locked for maintenance. Please, come back later.');
  }
}
if (!function_exists('flipflap_lock_notice_filter')) {
  function flipflap_lock_notice_filter(array $messages, $needle) {
    $out = array();
    foreach ($messages as $message) {
      if ($message !== $needle) {
        $out[] = $message;
      }
    }
    return $out;
  }
}
if (!function_exists('flipflap_lock_notice_suppress_core')) {
  function flipflap_lock_notice_suppress_core($template) {
    if (!method_exists($template, 'get_template_vars')) {
      return false;   
    }
    $messages = $template->get_template_vars('header_msgs');
    if (!is_array($messages) || empty($messages)) {
      return false;
    }
    $filtered = flipflap_lock_notice_filter($messages, flipflap_lock_notice_core_text());
    if (count($filtered) === count($messages)) {
      return false;   
    }
    $template->assign('header_msgs', $filtered);
    return true;
  }
}
