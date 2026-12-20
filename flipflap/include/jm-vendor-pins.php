<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('JM_VENDOR_JSDELIVR')) {
  define('JM_VENDOR_JSDELIVR', 'https://cdn.jsdelivr.net/npm/');
}
if (!defined('JM_VENDOR_BASE_URL')) {
  define('JM_VENDOR_BASE_URL', 'https://pro.julien-moreau.fr/commons/');
}
if (!defined('JM_VENDOR_MANIFEST_URL')) {
  define('JM_VENDOR_MANIFEST_URL', JM_VENDOR_BASE_URL . 'jm-commons.json');
}
if (!function_exists('jm_vendor_revision')) {
  function jm_vendor_revision() {
    return 18;
  }
}
if (!function_exists('jm_vendor_pins')) {
  function jm_vendor_pins() {
    $cm  = JM_VENDOR_JSDELIVR . 'codemirror@5.65.21/';
    $pins = array();
    $pins['mermaid.min.js'] = array(
      'upstream' => JM_VENDOR_JSDELIVR . 'mermaid@13.0.0/dist/mermaid.min.js',
      'cdn'      => JM_VENDOR_JSDELIVR . 'mermaid@13.0.0/dist/mermaid.min.js',
      'local'    => null,
      'credit'   => 'mermaid',
    );
    $pins['marked.min.js'] = array(
      'upstream' => JM_VENDOR_JSDELIVR . 'marked@15.0.12/marked.min.js',
      'cdn'      => JM_VENDOR_JSDELIVR . 'marked@15.0.12/marked.min.js',
      'local'    => null,
      'credit'   => 'marked-js',
    );
    $pins['paged.polyfill.min.js'] = array(
      'upstream' => JM_VENDOR_JSDELIVR . 'pagedjs@0.4.3/dist/paged.polyfill.min.js',
      'cdn'      => JM_VENDOR_JSDELIVR . 'pagedjs@0.4.3/dist/paged.polyfill.min.js',
      'local'    => null,
      'credit'   => 'pagedjs',
    );
    $pins['echarts.min.js'] = array(
      'upstream' => JM_VENDOR_JSDELIVR . 'echarts@6.1.0/dist/echarts.min.js',
      'cdn'      => JM_VENDOR_JSDELIVR . 'echarts@6.1.0/dist/echarts.min.js',
      'local'    => null,
      'credit'   => 'echarts',
    );
    $pins['qrcode.js'] = array(
      'upstream' => JM_VENDOR_JSDELIVR . 'qrcode-generator@2.0.4/dist/qrcode.js',
      'cdn'      => JM_VENDOR_JSDELIVR . 'qrcode-generator@2.0.4/dist/qrcode.js',
      'local'    => null,
      'credit'   => 'qrcode-generator',
    );
    $pins['codemirror/codemirror.min.css'] = array(
      'upstream' => $cm . 'lib/codemirror.min.css',
      'cdn'      => $cm . 'lib/codemirror.min.css',
      'local'    => null,
      'credit'   => 'codemirror',
    );
    $pins['codemirror/codemirror.min.js'] = array(
      'upstream' => $cm . 'lib/codemirror.min.js',
      'cdn'      => $cm . 'lib/codemirror.min.js',
      'local'    => null,
      'credit'   => 'codemirror',
    );
    foreach (array('css', 'xml', 'javascript', 'clike', 'htmlmixed', 'php') as $mode) {
      $pins['codemirror/mode/' . $mode . '.min.js'] = array(
        'upstream' => $cm . 'mode/' . $mode . '/' . $mode . '.min.js',
        'cdn'      => $cm . 'mode/' . $mode . '/' . $mode . '.min.js',
        'local'    => null,
        'credit'   => 'codemirror',
      );
    }
    $katex = JM_VENDOR_JSDELIVR . 'katex@0.19.0/';
    $pins['katex/katex.min.js'] = array(
      'upstream' => $katex . 'dist/katex.min.js',
      'cdn'      => $katex . 'dist/katex.min.js',
      'local'    => null,
      'credit'   => 'katex',
    );
    $pins['katex/katex.min.css'] = array(
      'upstream' => $katex . 'dist/katex.min.css',
      'cdn'      => $katex . 'dist/katex.min.css',
      'local'    => null,
      'credit'   => 'katex',
    );
    foreach (array(
      'KaTeX_AMS-Regular', 'KaTeX_Caligraphic-Bold', 'KaTeX_Caligraphic-Regular',
      'KaTeX_Fraktur-Bold', 'KaTeX_Fraktur-Regular', 'KaTeX_Main-Bold',
      'KaTeX_Main-BoldItalic', 'KaTeX_Main-Italic', 'KaTeX_Main-Regular',
      'KaTeX_Math-BoldItalic', 'KaTeX_Math-Italic', 'KaTeX_SansSerif-Bold',
      'KaTeX_SansSerif-Italic', 'KaTeX_SansSerif-Regular', 'KaTeX_Script-Regular',
      'KaTeX_Size1-Regular', 'KaTeX_Size2-Regular', 'KaTeX_Size3-Regular',
      'KaTeX_Size4-Regular', 'KaTeX_Typewriter-Regular',
    ) as $font) {
      $pins['katex/fonts/' . $font . '.woff2'] = array(
        'upstream' => $katex . 'dist/fonts/' . $font . '.woff2',
        'cdn'      => $katex . 'dist/fonts/' . $font . '.woff2',
        'local'    => null,
        'credit'   => 'katex',
      );
    }
    $osd = JM_VENDOR_JSDELIVR . 'openseadragon@6.1.1/';
    $pins['openseadragon/openseadragon.min.js'] = array(
      'upstream' => $osd . 'build/openseadragon/openseadragon.min.js',
      'cdn'      => $osd . 'build/openseadragon/openseadragon.min.js',
      'local'    => null,
      'credit'   => 'openseadragon',
    );
    $lf = JM_VENDOR_JSDELIVR . 'leaflet@1.9.4/';
    foreach (array(
      'leaflet/leaflet.js'                 => 'dist/leaflet.js',
      'leaflet/leaflet.css'                => 'dist/leaflet.css',
      'leaflet/images/layers.png'          => 'dist/images/layers.png',
      'leaflet/images/layers-2x.png'       => 'dist/images/layers-2x.png',
      'leaflet/images/marker-icon.png'     => 'dist/images/marker-icon.png',
      'leaflet/images/marker-icon-2x.png'  => 'dist/images/marker-icon-2x.png',
      'leaflet/images/marker-shadow.png'   => 'dist/images/marker-shadow.png',
    ) as $rel => $chemin) {
      $pins[$rel] = array(
        'upstream' => $lf . $chemin,
        'cdn'      => $lf . $chemin,
        'local'    => null,
        'credit'   => 'leaflet',
      );
    }
    $mc = JM_VENDOR_JSDELIVR . 'leaflet.markercluster@1.5.3/dist/';
    foreach (array('leaflet.markercluster.js', 'MarkerCluster.css', 'MarkerCluster.Default.css') as $f) {
      $pins['leaflet.markercluster/' . $f] = array(
        'upstream' => $mc . $f,
        'cdn'      => $mc . $f,
        'local'    => null,
        'credit'   => 'leaflet-markercluster',
      );
    }
    $ls = JM_VENDOR_JSDELIVR . 'leaflet-search@4.0.0/';
    foreach (array(
      'leaflet-search/dist/leaflet-search.min.js'  => 'dist/leaflet-search.min.js',
      'leaflet-search/dist/leaflet-search.min.css' => 'dist/leaflet-search.min.css',
      'leaflet-search/images/search-icon.png'      => 'images/search-icon.png',
      'leaflet-search/images/loader.gif'           => 'images/loader.gif',
    ) as $rel => $chemin) {
      $pins[$rel] = array(
        'upstream' => $ls . $chemin,
        'cdn'      => $ls . $chemin,
        'local'    => null,
        'credit'   => 'leaflet-search',
      );
    }
    $om = JM_VENDOR_JSDELIVR . '@mapbox/leaflet-omnivore@0.3.4/';
    $pins['leaflet-omnivore/leaflet-omnivore.min.js'] = array(
      'upstream' => $om . 'leaflet-omnivore.min.js',
      'cdn'      => $om . 'leaflet-omnivore.min.js',
      'local'    => null,
      'credit'   => 'leaflet-omnivore',
    );
    $cx = JM_VENDOR_JSDELIVR . 'leaflet-contextmenu@1.4.0/dist/';
    foreach (array('leaflet.contextmenu.min.js', 'leaflet.contextmenu.min.css') as $f) {
      $pins['leaflet-contextmenu/' . $f] = array(
        'upstream' => $cx . $f,
        'cdn'      => $cx . $f,
        'local'    => null,
        'credit'   => 'leaflet-contextmenu',
      );
    }
    $mm = JM_VENDOR_JSDELIVR . 'leaflet-minimap@3.6.1/dist/';
    foreach (array(
      'Control.MiniMap.min.js', 'Control.MiniMap.min.css', 'images/toggle.png', 'images/toggle.svg',
    ) as $f) {
      $pins['leaflet-minimap/' . $f] = array(
        'upstream' => $mm . $f,
        'cdn'      => $mm . $f,
        'local'    => null,
        'credit'   => 'leaflet-minimap',
      );
    }
    $jc = JM_VENDOR_JSDELIVR . 'jcarousel@0.3.9/';
    $pins['jcarousel/jquery.jcarousel.min.js'] = array(
      'upstream' => $jc . 'dist/jquery.jcarousel.min.js',
      'cdn'      => $jc . 'dist/jquery.jcarousel.min.js',
      'local'    => null,
      'credit'   => 'jcarousel',
    );
    $ml = JM_VENDOR_JSDELIVR . 'maplibre-gl@5.24.0/dist/';
    foreach (array('maplibre-gl.js', 'maplibre-gl.css') as $f) {
      $pins['maplibre-gl/' . $f] = array(
        'upstream' => $ml . $f,
        'cdn'      => $ml . $f,
        'local'    => null,
        'credit'   => 'maplibre-gl',
      );
    }
    $mlb = JM_VENDOR_JSDELIVR . '@maplibre/maplibre-gl-leaflet@0.1.4/';
    $pins['maplibre-gl-leaflet/leaflet-maplibre-gl.js'] = array(
      'upstream' => $mlb . 'dist/leaflet-maplibre-gl.js',
      'cdn'      => $mlb . 'dist/leaflet-maplibre-gl.js',
      'local'    => null,
      'credit'   => 'maplibre-gl-leaflet',
    );
    $ck = JM_VENDOR_JSDELIVR . 'ckeditor5@49.0.1/';
    foreach (array(
      'ckeditor5/ckeditor5.umd.js'     => 'dist/browser/ckeditor5.umd.js',
      'ckeditor5/ckeditor5.css'        => 'dist/browser/ckeditor5.css',
      'ckeditor5/translations/fr.umd.js' => 'dist/translations/fr.umd.js',
    ) as $rel => $chemin) {
      $pins[$rel] = array(
        'upstream' => $ck . $chemin,
        'cdn'      => $ck . $chemin,
        'local'    => null,
        'credit'   => 'ckeditor5',
      );
    }
    foreach (array(
      'LICENSE-mermaid.txt'           => JM_VENDOR_JSDELIVR . 'mermaid@13.0.0/LICENSE',
      'LICENSE-marked.txt'            => JM_VENDOR_JSDELIVR . 'marked@15.0.12/LICENSE.md',
      'LICENSE-paged.txt'             => JM_VENDOR_JSDELIVR . 'pagedjs@0.4.3/LICENSE.md',
      'LICENSE-echarts.txt'           => JM_VENDOR_JSDELIVR . 'echarts@6.1.0/LICENSE',
      'NOTICE-echarts.txt'            => JM_VENDOR_JSDELIVR . 'echarts@6.1.0/NOTICE',
      'LICENSE-qrcode.txt'            => 'https://cdn.jsdelivr.net/gh/kazuhikoarase/qrcode-generator@js2.0.4/LICENSE',
      'codemirror/LICENSE-CodeMirror.txt' => $cm . 'LICENSE',
      'katex/LICENSE-KaTeX.txt'       => JM_VENDOR_JSDELIVR . 'katex@0.19.0/LICENSE',
      'openseadragon/LICENSE-OpenSeadragon.txt' => JM_VENDOR_JSDELIVR . 'openseadragon@6.1.1/LICENSE.txt',
      'leaflet/LICENSE-Leaflet.txt'                            => $lf . 'LICENSE',
      'leaflet.markercluster/LICENSE-Leaflet.markercluster.txt' => JM_VENDOR_JSDELIVR . 'leaflet.markercluster@1.5.3/MIT-LICENCE.txt',
      'leaflet-search/LICENSE-leaflet-search.txt'              => $ls . 'license.txt',
      'leaflet-omnivore/LICENSE-leaflet-omnivore.txt'          => $om . 'LICENSE',
      'leaflet-contextmenu/LICENSE-leaflet-contextmenu.txt'    => JM_VENDOR_JSDELIVR . 'leaflet-contextmenu@1.4.0/LICENSE.md',
      'leaflet-minimap/LICENSE-leaflet-minimap.txt'            => JM_VENDOR_JSDELIVR . 'leaflet-minimap@3.6.1/LICENSE.txt',
      'jcarousel/LICENSE-jcarousel.txt'                        => $jc . 'LICENSE',
      'maplibre-gl/LICENSE-maplibre-gl.txt'                    => $ml . 'LICENSE.txt',
      'maplibre-gl-leaflet/LICENSE-maplibre-gl-leaflet.txt'    => $mlb . 'LICENSE',
      'ckeditor5/LICENSE-ckeditor5.txt' => $ck . 'LICENSE.md',
      'ckeditor5/COPYING-ckeditor5.txt' => $ck . 'COPYING.GPL',
    ) as $rel => $url) {
      $pins[$rel] = array(
        'upstream' => $url,
        'cdn'      => null,
        'local'    => null,
        'credit'   => null,   
      );
    }
    $pins['ckeditor5/SOURCE-ckeditor5.txt'] = array(
      'upstream' => null,
      'cdn'      => null,
      'local'    => 'assets/vendor/ckeditor5/SOURCE-ckeditor5.txt',
      'credit'   => null,
    );
    $fc = JM_VENDOR_JSDELIVR . 'fullcalendar@7.1.4/';
    $fc_files = array('all/global.min.js', 'skeleton.css', 'locales/fr/global.min.js', 'themes/classic/palette.css');
    foreach (array(
      'monarch' => array('blue', 'green', 'purple', 'red', 'yellow'),
      'forma'   => array('blue', 'green', 'purple', 'red'),
      'breezy'  => array('amber', 'emerald', 'indigo', 'rose'),
      'pulse'   => array('blue', 'green', 'purple', 'red'),
      'classic' => array(),
    ) as $fc_theme => $fc_palettes) {
      $fc_files[] = 'themes/' . $fc_theme . '/theme.css';
      $fc_files[] = 'themes/' . $fc_theme . '/global.min.js';
      foreach ($fc_palettes as $fc_palette) {
        $fc_files[] = 'themes/' . $fc_theme . '/palettes/' . $fc_palette . '.css';
      }
    }
    $fc_urls = array();
    foreach ($fc_files as $fc_file) {
      $fc_urls['fullcalendar/' . $fc_file] = $fc . $fc_file;
    }
    unset($fc_files, $fc_theme, $fc_palettes, $fc_palette, $fc_file);
    foreach ($fc_urls as $rel => $url) {
      $pins[$rel] = array(
        'upstream' => $url,
        'cdn'      => $url,
        'local'    => null,
        'credit'   => 'fullcalendar',
      );
    }
    $pins['fullcalendar/LICENSE-fullcalendar.txt'] = array(
      'upstream' => $fc . 'LICENSE.md',
      'cdn'      => null,
      'local'    => null,
      'credit'   => null,   
    );
    foreach (array(
      'fonts/Outfit-latin-var.woff2'      => array('assets/fonts/Outfit-latin-var.woff2', 'outfit'),
      'fonts/SourceSans3-latin-var.woff2' => array('assets/fonts/SourceSans3-latin-var.woff2', 'source-sans-3'),
      'fonts/PlaywriteFRModerne-var.woff2'       => array('assets/fonts/PlaywriteFRModerne-var.woff2', 'playwrite-fr-moderne'),
      'fonts/RobotoCondensed-latin-var.woff2'        => array('assets/fonts/RobotoCondensed-latin-var.woff2', 'roboto-condensed'),
      'fonts/RobotoCondensed-Italic-latin-var.woff2' => array('assets/fonts/RobotoCondensed-Italic-latin-var.woff2', 'roboto-condensed'),
      'fonts/OFL-Outfit.txt'              => array('assets/fonts/OFL-Outfit.txt', null),
      'fonts/OFL-RobotoCondensed.txt'     => array('assets/fonts/OFL-RobotoCondensed.txt', null),
      'fonts/OFL-SourceSans3.txt'         => array('assets/fonts/OFL-SourceSans3.txt', null),
      'fonts/OFL-PlaywriteFRModerne.txt'  => array('assets/fonts/OFL-PlaywriteFRModerne.txt', null),
    ) as $rel => $spec) {
      $pins[$rel] = array(
        'upstream' => null,
        'cdn'      => null,
        'local'    => $spec[0],
        'credit'   => $spec[1],
      );
    }
    return $pins;
  }
}
if (!function_exists('jm_vendor_font_catalog')) {
  function jm_vendor_font_catalog() {
    return array(
      'Outfit' => array('scope' => 'common', 'faces' => array(
        array('rel' => 'fonts/Outfit-latin-var.woff2', 'style' => 'normal', 'weight' => '100 900'),
      )),
      'Source Sans 3' => array('scope' => 'common', 'faces' => array(
        array('rel' => 'fonts/SourceSans3-latin-var.woff2', 'style' => 'normal', 'weight' => '200 900'),
      )),
      'Playwrite FR Moderne' => array('scope' => 'on_demand', 'faces' => array(
        array('rel' => 'fonts/PlaywriteFRModerne-var.woff2', 'style' => 'normal', 'weight' => '100 400', 'size_adjust' => '86%'),
      )),
      'Roboto Condensed' => array('scope' => 'on_demand', 'faces' => array(
        array('rel' => 'fonts/RobotoCondensed-latin-var.woff2',        'style' => 'normal', 'weight' => '100 900'),
        array('rel' => 'fonts/RobotoCondensed-Italic-latin-var.woff2', 'style' => 'italic', 'weight' => '100 900'),
      )),
    );
  }
}
