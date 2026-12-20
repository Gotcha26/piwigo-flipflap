<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
if (!function_exists('jm_credits_compiled_at')) :
  function jm_credits_compiled_at($dir) {
    $manifest = jm_credits_build_manifest($dir);
    return (is_array($manifest) && isset($manifest['compiled_at'])) ? $manifest['compiled_at'] : null;
  }
endif;
if (!function_exists('jm_credits_build_manifest')) :
  function jm_credits_build_manifest($dir) {
    static $cache = array();
    $manifest_path = rtrim($dir, '/\\') . '/jm-build-info.php';
    if (!array_key_exists($manifest_path, $cache)) {
      $manifest = is_readable($manifest_path) ? include $manifest_path : null;
      $cache[$manifest_path] = is_array($manifest) ? $manifest : null;
    }
    return $cache[$manifest_path];
  }
endif;
if (!function_exists('jm_credits_site_url')) :
  function jm_credits_site_url(array $descriptor) {
    if (!isset($descriptor['slug']) || !is_string($descriptor['slug']) || $descriptor['slug'] === '') {
      return '';
    }
    $base = defined('JM_LICENSE_SERVER') ? JM_LICENSE_SERVER : 'https://pro.julien-moreau.fr';
    return $base . '/products/' . $descriptor['slug'] . '/';
  }
endif;
if (!function_exists('jm_book_cover_data')) :
  function jm_book_cover_data(array $descriptor, $include_dir) {
    $include_dir = rtrim($include_dir, '/\\');
    $ext_dir = dirname($include_dir);
    $header  = isset($descriptor['header']) && is_array($descriptor['header']) ? $descriptor['header'] : array();
    $credits = isset($descriptor['credits']) && is_array($descriptor['credits']) ? $descriptor['credits'] : array();
    $is_theme = isset($credits['kind']) && $credits['kind'] === 'theme';
    $pem = '';
    $head = @file_get_contents(
      $ext_dir . '/' . ($is_theme ? 'themeconf.inc.php' : 'main.inc.php'), false, null, 0, 4096
    );
    if (is_string($head)
        && preg_match('/^[ \t\/*#]*' . ($is_theme ? 'Theme' : 'Plugin') . ' URI:[ \t]*(\S+)/mi', $head, $m)
        && preg_match('#^https?://(www\.)?piwigo\.org/ext/#i', $m[1])) {
      $pem = $m[1];
    }
    $official = (isset($credits['product_page']) && $credits['product_page'] === false)
      ? '' : jm_credits_site_url($descriptor);
    $repo = (isset($descriptor['support']['repo']) && is_string($descriptor['support']['repo']))
      ? trim($descriptor['support']['repo']) : '';
    $links = array(array('id' => 'official', 'url' => $official));
    if ($pem !== '') {
      $links[] = array('id' => 'pem',    'url' => $pem);
    }
    if ($repo !== '') {
      $links[] = array('id' => 'github', 'url' => $repo);
    }
    $manifest = jm_credits_build_manifest($include_dir);
    $logo = (is_array($manifest) && isset($manifest['logo_slug']) && is_string($manifest['logo_slug']))
      ? $manifest['logo_slug'] : '';
    $banners = array('fr' => '', 'en' => '');
    if ($logo !== '') {
      foreach ($banners as $lg => $_) {
        $file = $logo . '-banner.' . $lg . '-2x.webp';
        if (is_file($ext_dir . '/assets/logos/' . $file)) {
          $banners[$lg] = get_root_url() . ($is_theme ? 'themes/' : 'plugins/')
            . basename($ext_dir) . '/assets/logos/' . $file;
        }
      }
    }
    return array(
      'version' => isset($header['version']) ? (string)$header['version'] : '',
      'author'  => l10n('jm_credits_author_name'),
      'alt'     => isset($header['title']) ? (string)$header['title'] : '',
      'labels'  => array(
        'version'  => l10n('jm_credits_cover_version'),
        'official' => l10n('jm_credits_cover_official'),
        'pem'      => l10n('jm_credits_cover_pem'),
        'github'   => l10n('jm_credits_cover_github'),
      ),
      'banners' => $banners,
      'links'   => $links,
    );
  }
endif;
if (!function_exists('jm_credits_component_catalog')) :
  function jm_credits_component_catalog() {
    return array(
        'simple-icons' => array('name' => 'Simple Icons', 'url' => 'https://simpleicons.org', 'author' => 'Simple Icons Contributors', 'license' => 'CC0 1.0'),
        'outfit'        => array('name' => 'Outfit', 'url' => 'https://fonts.google.com/specimen/Outfit', 'author' => 'Rodrigo Fuenzalida', 'license' => 'SIL OFL 1.1'),
        'source-sans-3' => array('name' => 'Source Sans 3', 'url' => 'https://fonts.google.com/specimen/Source+Sans+3', 'author' => 'Paul D. Hunt (Adobe)', 'license' => 'SIL OFL 1.1'),
        'roboto-condensed' => array('name' => 'Roboto Condensed', 'url' => 'https://fonts.google.com/specimen/Roboto+Condensed', 'author' => 'The Roboto Project Authors', 'license' => 'SIL OFL 1.1'),
        'playwrite-fr-moderne' => array('name' => 'Playwrite FR Moderne', 'url' => 'https://fonts.google.com/specimen/Playwrite+FR+Moderne', 'author' => 'TypeTogether', 'license' => 'SIL OFL 1.1'),
        'marked-js'  => array('name' => 'marked.js',  'url' => 'https://marked.js.org',  'author' => 'MarkedJS & Christopher Jeffrey', 'license' => 'MIT'),
        'mermaid'    => array('name' => 'Mermaid', 'url' => 'https://mermaid.js.org', 'author' => 'Knut Sveidqvist & contributeurs', 'license' => 'MIT'),
        'codemirror' => array('name' => 'CodeMirror', 'url' => 'https://codemirror.net/5/', 'author' => 'Marijn Haverbeke & contributeurs', 'license' => 'MIT'),
        'echarts'    => array('name' => 'Apache ECharts', 'url' => 'https://echarts.apache.org', 'author' => 'Apache Software Foundation', 'license' => 'Apache 2.0'),
        'qrcode-generator' => array('name' => 'QR Code Generator', 'url' => 'https://github.com/kazuhikoarase/qrcode-generator', 'author' => 'Kazuhiko Arase', 'license' => 'MIT'),
        'katex'      => array('name' => 'KaTeX', 'url' => 'https://katex.org', 'author' => 'Khan Academy & contributeurs', 'license' => 'MIT'),
        'openseadragon' => array('name' => 'OpenSeadragon', 'url' => 'https://openseadragon.github.io', 'author' => 'CodePlex Foundation & OpenSeadragon contributors', 'license' => 'BSD 3-Clause'),
        'pagedjs'    => array('name' => 'Paged.js', 'url' => 'https://pagedjs.org', 'author' => 'Coko Foundation & contributeurs', 'license' => 'MIT'),
        'leaflet'               => array('name' => 'Leaflet', 'url' => 'https://leafletjs.com', 'author' => 'Volodymyr Agafonkin & contributeurs', 'license' => 'BSD 2-Clause'),
        'leaflet-markercluster' => array('name' => 'Leaflet.markercluster', 'url' => 'https://github.com/Leaflet/Leaflet.markercluster', 'author' => 'David Leaver & contributeurs', 'license' => 'MIT'),
        'leaflet-search'        => array('name' => 'Leaflet.Search', 'url' => 'https://github.com/stefanocudini/leaflet-search', 'author' => 'Stefano Cudini', 'license' => 'MIT'),
        'leaflet-omnivore'      => array('name' => 'leaflet-omnivore', 'url' => 'https://github.com/mapbox/leaflet-omnivore', 'author' => 'Mapbox', 'license' => 'BSD 2-Clause'),
        'leaflet-contextmenu'   => array('name' => 'Leaflet.contextmenu', 'url' => 'https://github.com/aratcliffe/Leaflet.contextmenu', 'author' => 'Adam Ratcliffe', 'license' => 'MIT'),
        'leaflet-minimap'       => array('name' => 'Leaflet-MiniMap', 'url' => 'https://github.com/Norkart/Leaflet-MiniMap', 'author' => 'Norkart AS & contributeurs', 'license' => 'BSD 2-Clause'),
        'jcarousel'             => array('name' => 'jCarousel', 'url' => 'https://sorgalla.com/jcarousel/', 'author' => 'Jan Sorgalla', 'license' => 'MIT'),
        'maplibre-gl'           => array('name' => 'MapLibre GL JS', 'url' => 'https://maplibre.org', 'author' => 'MapLibre contributors (dérivé de Mapbox GL JS v1)', 'license' => 'BSD 3-Clause'),
        'ckeditor5'             => array('name' => 'CKEditor 5', 'url' => 'https://ckeditor.com/ckeditor-5/', 'author' => 'CKSource Holding sp. z o.o.', 'license' => 'GPL v2+'),
        'fullcalendar'          => array('name' => 'FullCalendar', 'url' => 'https://fullcalendar.io', 'author' => 'Adam Shaw & contributeurs', 'license' => 'MIT'),
        'maplibre-gl-leaflet'   => array('name' => 'MapLibre GL Leaflet', 'url' => 'https://github.com/maplibre/maplibre-gl-leaflet', 'author' => 'MapLibre contributors', 'license' => 'ISC'),
    );
  }
endif;
if (!function_exists('jm_credits_retired_components')) :
  function jm_credits_retired_components() {
    return array(
        'piwigo' => 'Piwigo',
    );
  }
endif;
if (!function_exists('jm_credits_lang_load')) :
  function jm_credits_lang_load() {
    $lang_file = function_exists('jm_boot_resolve_one')
      ? jm_boot_resolve_one('jm-credits.lang.php', __DIR__)
      : __DIR__ . '/jm-credits.lang.php';
    if (!is_readable($lang_file)) {
      return false;
    }
    include $lang_file;
    if (!defined('JM_CREDITS_LANG_LOADED')) {
      define('JM_CREDITS_LANG_LOADED', true);
      if (function_exists('add_event_handler')) {
        add_event_handler('loading_lang', 'jm_credits_lang_load');
      }
    }
    return true;
  }
endif;
if (!function_exists('jm_credits_boot')) :
  function jm_credits_boot($template, array $descriptor, $consumer_include_dir = null, $consumer_tpl_dir = null) {
    if (!defined('JM_CREDITS_LANG_LOADED')) {
      jm_credits_lang_load();
    }
    $include_dir = $consumer_include_dir !== null ? rtrim($consumer_include_dir, '/\\') : dirname(__FILE__);
    $tpl_dir = $consumer_tpl_dir !== null
      ? rtrim($consumer_tpl_dir, '/\\') . '/'
      : dirname($include_dir) . '/template/';
    $tech_labels = array(
        'php'       => 'PHP',
        'js'        => 'JavaScript',
        'sass'      => 'Sass',
        'scss'      => 'SCSS',
        'jquery'    => 'jQuery',
        'smarty'    => 'Smarty',
        'node'      => 'Node.js',
        'git'       => 'Git',
        'vscode'    => 'VS Code',
        'anthropic' => 'Claude — Anthropic',
        'skyline'   => 'Skyline bin-packing',
    );
    $component_catalog = jm_credits_component_catalog();
    $retired = jm_credits_retired_components();
    $credits = isset($descriptor['credits']) ? $descriptor['credits'] : array();
    $components = array();
    foreach ((array)(isset($credits['components']) ? $credits['components'] : array()) as $c) {
      if (is_string($c)) {
        if (isset($component_catalog[$c])) {
          $components[] = $component_catalog[$c];
          continue;
        }
        if (isset($retired[$c])) {
          continue;
        }
        error_log(
          "jm_credits_boot() : slug de composant non résolu \"$c\" — absent du "
          . "catalogue jm_credits_component_catalog(). L'entrée est ABSENTE de la "
          . "modale de crédits (cf. piwigo_local#853)."
        );
        continue;
      }
      $components[] = $c;
    }
    $grouped = array();
    foreach ($components as $i => $c) {
      if (is_array($c) && isset($c['group'])) {
        $next = isset($components[$i + 1]) ? $components[$i + 1] : null;
        if ($next === null || (is_array($next) && isset($next['group']))) {
          continue;
        }
      }
      $grouped[] = $c;
    }
    $components = $grouped;
    $header  = isset($descriptor['header'])  ? $descriptor['header']  : array();
    $technologies = array();
    foreach ((array)(isset($credits['technologies']) ? $credits['technologies'] : array()) as $s) {
      $technologies[] = array(
          'slug'  => $s,
          'label' => isset($tech_labels[$s]) ? $tech_labels[$s] : strtoupper($s),
      );
    }
    $site_url = jm_credits_site_url($descriptor);
    $name     = isset($header['title']) ? $header['title'] : '';
    $version    = isset($header['version']) ? $header['version'] : '';
    $build_line = '';
    if ($version !== '') {
      $build_line = 'v' . $version;
      $compiled_at = jm_credits_compiled_at($include_dir);
      if ($compiled_at !== null) {
        $build_line .= ' · ' . l10n('jm_credits_build_label') . ' ' . $compiled_at;
      }
    }
    $kind_key = (isset($credits['kind']) && $credits['kind'] === 'theme')
        ? 'jm_credits_kind_theme' : 'jm_credits_kind_plugin';
    $plugin_url  = isset($credits['plugin_url']) ? $credits['plugin_url'] : '';
    $license_url = (isset($credits['license_url']) && is_string($credits['license_url'])
                    && trim($credits['license_url']) !== '')
        ? $credits['license_url'] : $plugin_url . 'LICENCE.md';
    $product_page = !(isset($credits['product_page']) && $credits['product_page'] === false)
      && $site_url !== '';
    $notes = array();
    if (isset($credits['notes']) && is_array($credits['notes'])) {
      foreach ($credits['notes'] as $note) {
        if (is_string($note) && trim($note) !== '') {
          $notes[] = $note;
        }
      }
    }
    $license_label = (isset($credits['license_label']) && is_string($credits['license_label'])
                      && trim($credits['license_label']) !== '')
        ? $credits['license_label'] : l10n('jm_credits_license_text');
    $year_now = (int) date('Y');
    $since = isset($credits['since']) ? $credits['since'] : null;
    if (is_string($since) && preg_match('/^\d{4}$/', $since)) {
      $since = (int) $since;
    }
    $copyright_years = (is_int($since) && $since >= 1990 && $since < $year_now)
        ? $since . '-' . $year_now : (string) $year_now;
    $upstream = null;
    if (isset($credits['upstream']) && is_array($credits['upstream'])) {
      $u = $credits['upstream'];
      $complete = true;
      foreach (array('name', 'url', 'author') as $k) {
        $complete = $complete && isset($u[$k]) && is_string($u[$k]) && trim($u[$k]) !== '';
      }
      if ($complete && preg_match('#^https?://#i', $u['url'])) {
        $upstream = array(
          'name'   => htmlspecialchars($u['name'], ENT_QUOTES, 'UTF-8'),
          'url'    => htmlspecialchars($u['url'], ENT_QUOTES, 'UTF-8'),
          'author' => htmlspecialchars($u['author'], ENT_QUOTES, 'UTF-8'),
        );
      }
    }
    $template->assign(array(
        'JM_CREDITS_LICENSE_LABEL'   => $license_label,
        'JM_CREDITS_COPYRIGHT_YEARS' => $copyright_years,
        'JM_CREDITS_UPSTREAM'        => $upstream,
        'JM_CREDITS_KIND_LABEL'      => l10n($kind_key),
        'JM_CREDITS_LICENSE_URL'     => $license_url,
        'JM_CREDITS_PRODUCT_PAGE'    => $product_page,
        'JM_CREDITS_NOTES'           => $notes,
        'JM_CREDITS_NOTES_TITLE'     => l10n('jm_credits_notes_title'),
        'JM_CREDITS_PARTIAL'       => $tpl_dir . 'jm-credits-modal.tpl',
        'JM_MODAL_PARTIAL'           => $tpl_dir . 'jm-modal.tpl',
        'JM_CREDITS_CONTENT_PARTIAL' => $tpl_dir . 'jm-credits-content.tpl',
        'JM_CREDITS_LABEL'           => l10n('jm_credits_label'),
        'JM_SAVEBAR_SAVE_LABEL'      => l10n('jm_savebar_save_btn'),
        'JM_SAVEBAR_RESET_LABEL'     => l10n('jm_savebar_reset_btn'),
        'JM_SAVEBAR_RESET_CONFIRM'   => l10n($kind_key === 'jm_credits_kind_theme'
            ? 'jm_savebar_reset_confirm_theme' : 'jm_savebar_reset_confirm'),
        'JM_CREDITS_PLUGIN_NAME'     => $name,
        'JM_CREDITS_PLUGIN_ICON'     => isset($header['icon'])     ? $header['icon']     : '',
        'JM_CREDITS_PLUGIN_DESC'     => isset($header['subtitle']) ? $header['subtitle'] : '',
        'JM_CREDITS_PLUGIN_URL'      => isset($credits['plugin_url']) ? $credits['plugin_url'] : '',
        'JM_CREDITS_SITE_URL'        => $site_url,
        'JM_CREDITS_REPO_URL'        => isset($descriptor['support']['repo'])
            ? $descriptor['support']['repo'] : '',
        'JM_CREDITS_TECHNOLOGIES'    => $technologies,
        'JM_CREDITS_COMPONENTS'      => $components,
        'JM_CREDITS_BUILD_LINE'      => $build_line,
        'JM_BOOK_COVER_JSON'         => json_encode(
          jm_book_cover_data($descriptor, $include_dir),
          JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE
        ),
    ));
  }
endif;
