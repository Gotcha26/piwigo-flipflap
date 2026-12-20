<?php
/*
Plugin Name: flipflap
Version: 1.0.0
Description: Interrupteur de secours : mémorise les plugins actifs, les désactive tous, et sait les rallumer.
Plugin URI: https://piwigo.org/ext/extension_view.php?eid=1108
GitHub URI: https://github.com/Gotcha26/piwigo-flipflap
Author: Gotcha
Author URI: https://julien-moreau.fr
Has Settings: webmaster
*/
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
require_once dirname(__FILE__) . '/include/constants.php';
jm_boot_require_one('jm-ws.php', dirname(__FILE__) . '/include');
jm_boot_require_one('jm-access.php', dirname(__FILE__) . '/include');
jm_access_declare(basename(dirname(__FILE__)), 'webmaster', array('flipflap'));
add_event_handler('ws_add_methods', 'flipflap_ws_add_methods');
function flipflap_ws_add_methods($arr) {
  $file = dirname(__FILE__) . '/include/ws-methods.php';
  if (!is_readable($file)) {
    return $arr;
  }
  if (!function_exists('jm_ws_register')) {
    return $arr;
  }
  require_once $file;
  flipflap_ws_register($arr);
  return $arr;
}
add_event_handler('get_admin_plugin_menu_links', 'flipflap_admin_menu');
function flipflap_admin_menu($menu) {
  $menu[] = array(
    'NAME' => FLIPFLAP_NAME,
    'URL'  => get_admin_plugin_menu_link(dirname(__FILE__) . '/admin.php'),
  );
  return $menu;
}
jm_boot_require_one('jm-plugin-icon.php', dirname(__FILE__) . '/include');  
add_event_handler('admin_menubar_plugin_links', 'flipflap_menubar_link');
function flipflap_menubar_link($items) {
  require_once dirname(__FILE__) . '/include/descriptor.php';
  $items[] = array(
    'ID'   => FLIPFLAP_ID,
    'NAME' => FLIPFLAP_NAME,
    'URL'  => get_root_url() . 'admin.php?page=plugin-' . FLIPFLAP_ID,
    'ICON' => jm_plugin_icon_classes(flipflap_descriptor()['header']),  
  );
  return $items;
}
add_event_handler('loc_begin_admin_page', 'flipflap_inject_menubar_css');
function flipflap_inject_menubar_css() {
  global $template;
  jm_boot_require_one('jm-asset.php', dirname(__FILE__) . '/include');
  require_once dirname(__FILE__) . '/include/descriptor.php';
  $template->append('head_elements',
    '<link rel="stylesheet" href="' . flipflap_asset('assets/css/flipflap-menubar.css')
    . '" id="flipflap-menubar-css">'
  );
}
add_event_handler('loc_begin_admin_page', 'flipflap_lock_notice_hook');
function flipflap_lock_notice_hook() {
  $file = dirname(__FILE__) . '/include/notice.php';
  if (!is_readable($file)) {
    return;
  }
  require_once $file;
  global $page, $template;
  if (flipflap_lock_notice_push($page)) {
    flipflap_lock_notice_suppress_core($template);
    flipflap_lock_notice_inject_assets($template);
  }
}
add_event_handler('loc_begin_admin_page', 'flipflap_dashboard_assets_hook');
function flipflap_dashboard_assets_hook() {
  $file = dirname(__FILE__) . '/include/dashboard.php';
  if (!is_readable($file)) {
    return;
  }
  require_once $file;
  if (!flipflap_dashboard_is_home_page(isset($_GET['page']) ? $_GET['page'] : null)) {
    return;
  }
  global $template;
  flipflap_dashboard_inject_assets($template);
}
add_event_handler('loc_end_admin', 'flipflap_dashboard_content_hook');
function flipflap_dashboard_content_hook() {
  $file = dirname(__FILE__) . '/include/dashboard.php';
  if (!is_readable($file)) {
    return;
  }
  require_once $file;
  if (!flipflap_dashboard_is_home_page(isset($_GET['page']) ? $_GET['page'] : null)) {
    return;
  }
  global $template;
  flipflap_dashboard_boot($template);
}
add_event_handler('jmdiag_register', 'flipflap_jmdiag_descriptor');
function flipflap_jmdiag_descriptor($list) {
  if (!is_array($list)) {
    $list = array();
  }
  $list[] = array(
    'id'      => FLIPFLAP_ID,
    'name'    => FLIPFLAP_NAME,
    'version' => FLIPFLAP_VERSION,
    'repo'    => FLIPFLAP_REPO_URL,
    'config'  => null,
  );
  return $list;
}
