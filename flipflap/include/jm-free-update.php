<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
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
jm_boot_require_one('jm-http.php', dirname(__FILE__));
jm_boot_require_one('jm-cert.php', dirname(__FILE__));
jm_boot_require_one('jm-download-hardened.php', dirname(__FILE__));
jm_boot_require_one('jm-zip-install.php', dirname(__FILE__));
jm_boot_require_one('jm-ws.php', dirname(__FILE__));
if (!function_exists('jm_download_fetch') && is_readable(dirname(__FILE__) . '/jm-download-hardened.php')) {
  require_once dirname(__FILE__) . '/jm-download-hardened.php';
}
if (!function_exists('jm_zip_install_extract') && is_readable(dirname(__FILE__) . '/jm-zip-install.php')) {
  require_once dirname(__FILE__) . '/jm-zip-install.php';
}
if (!defined('JM_FREE_UPDATE_MAX_ZIP_BYTES')) {
  define('JM_FREE_UPDATE_MAX_ZIP_BYTES', 64 * 1024 * 1024);
}
if (!defined('JM_FREE_UPDATE_CACHE_TTL')) {
  define('JM_FREE_UPDATE_CACHE_TTL', 86400);
}
if (!defined('JM_FREE_UPDATE_UNREACHABLE_TTL')) {
  define('JM_FREE_UPDATE_UNREACHABLE_TTL', 3600);
}
if (!defined('JM_FREE_UPDATE_DISMISS_TTL')) {
  define('JM_FREE_UPDATE_DISMISS_TTL', 7 * 86400);
}
if (!defined('JM_FREE_UPDATE_SIGNING_DOMAIN')) {
  define('JM_FREE_UPDATE_SIGNING_DOMAIN', 'jm-free-update-v1');
}
if (!function_exists('jm_free_update_server')) {
  function jm_free_update_server() {
    return rtrim(defined('JM_LICENSE_SERVER') ? JM_LICENSE_SERVER : 'https://pro.julien-moreau.fr', '/');
  }
}
if (!function_exists('jm_free_update_http')) {
  function jm_free_update_http($url, $timeout) {
    if (php_sapi_name() === 'cli' && isset($GLOBALS['JM_TEST_FREE_UPDATE_FETCH'])) {
      return call_user_func($GLOBALS['JM_TEST_FREE_UPDATE_FETCH'], $url, $timeout);
    }
    if (!function_exists('jm_http_get') || !function_exists('curl_init')) {
      error_log('[jm-free-update] jm-http ou curl absent — découverte impossible');
      return array('response' => false, 'http_code' => 0);
    }
    return jm_http_get($url, $timeout);
  }
}
if (!function_exists('jm_free_update_payload')) {
  function jm_free_update_payload(array $m) {
    $parts = array(JM_FREE_UPDATE_SIGNING_DOMAIN);
    foreach (array('slug', 'version', 'sha256', 'size', 'url', 'issued_at', 'kid') as $champ) {
      if (!isset($m[$champ]) || !(is_string($m[$champ]) || is_int($m[$champ]))) {
        return null;
      }
      $parts[] = (string) $m[$champ];
    }
    return implode('|', $parts);
  }
}
if (!function_exists('jm_free_update_verify')) {
  function jm_free_update_verify(array $m, $slug) {
    if (empty($m['sig']) || !is_string($m['sig']) || empty($m['kid']) || !is_string($m['kid'])) {
      error_log('[jm-free-update] manifeste sans signature — refusé');
      return false;
    }
    if (!isset($m['slug']) || !is_string($m['slug']) || $m['slug'] !== $slug) {
      error_log('[jm-free-update] manifeste signé pour une autre extension — refusé');
      return false;
    }
    if (!function_exists('jm_cert_signature_supported') || !jm_cert_signature_supported()
        || !function_exists('jm_cert_keyring')) {
      error_log('[jm-free-update] libsodium ou trousseau indisponible — refusé');
      return false;
    }
    $keyring = jm_cert_keyring();
    if (!isset($keyring[$m['kid']])) {
      error_log('[jm-free-update] kid hors trousseau — refusé');
      return false;
    }
    $pk  = base64_decode($keyring[$m['kid']], true);
    $sig = base64_decode($m['sig'], true);
    if ($pk === false || strlen($pk) !== 32 || $sig === false || strlen($sig) !== 64) {
      error_log('[jm-free-update] clé ou signature malformée — refusé');
      return false;
    }
    $payload = jm_free_update_payload($m);
    if ($payload === null) {
      error_log('[jm-free-update] champ requis manquant dans le manifeste');
      return false;
    }
    try {
      if (sodium_crypto_sign_verify_detached($sig, $payload, $pk) === true) {
        return true;
      }
    } catch (Throwable $e) {
      error_log('[jm-free-update] vérification impossible : ' . $e->getMessage());
      return false;
    }
    error_log('[jm-free-update] signature du manifeste invalide — refusé');
    return false;
  }
}
if (!function_exists('jm_free_update_fetch')) {
  function jm_free_update_fetch($slug, $timeout = 5) {
    $muet = array('status' => 'unreachable');
    $rep  = jm_free_update_http(
      jm_free_update_server() . '/api/free-update.php?slug=' . rawurlencode((string) $slug), $timeout);
    if (!is_array($rep) || empty($rep['response']) || !is_string($rep['response'])
        || !isset($rep['http_code']) || (int) $rep['http_code'] !== 200) {
      return $muet;
    }
    $corps = json_decode($rep['response'], true);
    if (!is_array($corps) || !isset($corps['available'])) {
      return $muet;
    }
    if ($corps['available'] === false) {
      return array('status' => 'none');
    }
    if ($corps['available'] === true && isset($corps['manifest']) && is_array($corps['manifest'])
        && jm_free_update_verify($corps['manifest'], (string) $slug)) {
      return array('status' => 'available', 'manifest' => $corps['manifest']);
    }
    return $muet;
  }
}
if (!function_exists('jm_free_update_pem_decode')) {
  function jm_free_update_pem_decode($rep) {
    if (!is_array($rep) || empty($rep['response']) || !is_string($rep['response'])
        || !isset($rep['http_code']) || (int) $rep['http_code'] !== 200) {
      return null;
    }
    $data = @unserialize($rep['response'], array('allowed_classes' => false));
    return is_array($data) ? $data : null;
  }
}
if (!function_exists('jm_free_update_pem_latest')) {
  function jm_free_update_pem_latest($eid, $type) {
    global $conf;
    $cles = array('plugin' => 'pem_plugins_category', 'theme' => 'pem_themes_category');
    if (!isset($cles[$type]) || !isset($conf[$cles[$type]]) || (int) $eid <= 0) {
      return null;
    }
    $base = defined('PEM_URL') ? PEM_URL : 'https://piwigo.org/ext';
    $cat  = (int) $conf[$cles[$type]];
    $versions = jm_free_update_pem_decode(jm_free_update_http(
      $base . '/api/get_version_list.php?' . http_build_query(array('category_id' => $cat, 'format' => 'php')), 5));
    if ($versions === null || !isset($versions[0]['name']) || !defined('PHPWG_VERSION')) {
      return null;
    }
    $version = preg_match('/^\d+\.\d+\.\d+$/', PHPWG_VERSION) ? PHPWG_VERSION : (string) $versions[0]['name'];
    $branche = function_exists('get_branch_from_version')
      ? get_branch_from_version($version)
      : implode('.', array_slice(explode('.', $version), 0, 1));
    $ids = array();
    foreach ($versions as $v) {
      if (is_array($v) && isset($v['id'], $v['name'])
          && ((string) $v['name'] === $branche || strpos((string) $v['name'], $branche . '.') === 0)) {
        $ids[] = (int) $v['id'];
      }
    }
    if ($ids === array()) {
      return null;
    }
    $revisions = jm_free_update_pem_decode(jm_free_update_http(
      $base . '/api/get_revision_list.php?' . http_build_query(array(
        'category_id'        => $cat,
        'format'             => 'php',
        'last_revision_only' => 'true',
        'version'            => implode(',', $ids),
        'extension_include'  => (int) $eid,
      )), 5));
    if ($revisions === null) {
      return null;
    }
    $meilleure = null;
    foreach ($revisions as $r) {
      if (!is_array($r) || !isset($r['extension_id'], $r['revision_name'])
          || (int) $r['extension_id'] !== (int) $eid || !is_string($r['revision_name'])) {
        continue;
      }
      if (preg_match('/^[\w.-]+\z/', $r['revision_name']) !== 1) {
        continue;
      }
      if ($meilleure === null || jm_free_update_is_newer($r['revision_name'], $meilleure)) {
        $meilleure = $r['revision_name'];
      }
    }
    return $meilleure;
  }
}
if (!function_exists('jm_free_update_is_newer')) {
  function jm_free_update_is_newer($candidate, $reference) {
    return function_exists('safe_version_compare')
      ? (bool) safe_version_compare((string) $candidate, (string) $reference, '>')
      : version_compare((string) $candidate, (string) $reference, '>');
  }
}
if (!function_exists('jm_free_update_decide')) {
  function jm_free_update_decide($installed, array $site, $pem_latest) {
    $status = isset($site['status']) ? $site['status'] : '';
    if ($status === 'available' && isset($site['manifest']['version'])) {
      $version = (string) $site['manifest']['version'];
      if (jm_free_update_is_newer($version, $installed)) {
        return array('state' => 'site', 'version' => $version, 'manifest' => $site['manifest']);
      }
      return array('state' => 'up_to_date', 'version' => $version);
    }
    if (is_callable($pem_latest)) {
      $pem = call_user_func($pem_latest);
      if (is_string($pem) && $pem !== '' && jm_free_update_is_newer($pem, $installed)) {
        return array('state' => 'pem', 'version' => $pem);
      }
    }
    return array('state' => $status === 'none' ? 'none' : 'unreachable');
  }
}
if (!function_exists('jm_free_update_cfg')) {
  function jm_free_update_cfg(array $descriptor) {
    $u = (isset($descriptor['update']) && is_array($descriptor['update'])) ? $descriptor['update'] : null;
    if ($u === null || empty($u['slug']) || empty($u['dir']) || empty($u['type'])
        || empty($descriptor['conf_prefix']) || empty($descriptor['header']['version'])) {
      return null;
    }
    if (!is_string($u['slug']) || preg_match('/^[a-z0-9-]{1,64}\z/', $u['slug']) !== 1) {
      return null;
    }
    if (!is_string($u['dir']) || !in_array($u['type'], array('plugin', 'theme'), true)) {
      return null;
    }
    if (!is_string($descriptor['conf_prefix']) || preg_match('/^[a-z0-9_]+\z/', $descriptor['conf_prefix']) !== 1) {
      return null;
    }
    if (strlen($descriptor['conf_prefix'] . '_free_update_dismissed_until') > 40) {
      return null;
    }
    $racine = $u['type'] === 'theme'
      ? (defined('PHPWG_THEMES_PATH') ? PHPWG_THEMES_PATH : PHPWG_ROOT_PATH . 'themes/')
      : (defined('PHPWG_PLUGINS_PATH') ? PHPWG_PLUGINS_PATH : PHPWG_ROOT_PATH . 'plugins/');
    $racine = realpath($racine);
    $dir    = realpath($u['dir']);
    if ($racine === false || $dir === false || !is_dir($dir) || dirname($dir) !== $racine) {
      if (jm_free_update_in_admin()) {
        error_log('[jm-free-update] dossier hors de la racine des ' . $u['type'] . 's — canal éteint : '
          . preg_replace('/[^\w.-]/', '_', basename(str_replace('\\', '/', $u['dir']))));
      }
      return null;
    }
    $id = basename($dir);
    return array(
      'slug'    => $u['slug'],
      'eid'     => (isset($u['eid']) && (int) $u['eid'] > 0) ? (int) $u['eid'] : null,
      'dir'     => $dir,
      'id'      => $id,
      'ws_id'   => (!empty($u['ws_id']) && is_string($u['ws_id'])) ? $u['ws_id'] : $id,
      'type'    => $u['type'],
      'prefix'  => $descriptor['conf_prefix'],
      'version' => (string) $descriptor['header']['version'],
    );
  }
}
if (!function_exists('jm_free_update_edition')) {
  function jm_free_update_edition($dir) {
    $info = function_exists('jm_selfupdate_read_build_info') ? jm_selfupdate_read_build_info($dir) : null;
    if (!is_array($info) || empty($info['edition']) || !is_string($info['edition'])) {
      return 'unknown';
    }
    return $info['edition'] === 'free' ? 'free' : 'other';
  }
}
if (!function_exists('jm_free_update_in_admin')) {
  function jm_free_update_in_admin() {
    return defined('IN_ADMIN') && IN_ADMIN && function_exists('is_admin') && is_admin();
  }
}
if (!function_exists('jm_free_update_request_ok')) {
  function jm_free_update_request_ok($param) {
    if (!jm_free_update_in_admin() || empty($_GET[$param]) || empty($_GET['pwg_token'])
        || !is_string($_GET['pwg_token']) || !function_exists('get_pwg_token')) {
      return false;
    }
    return hash_equals((string) get_pwg_token(), $_GET['pwg_token']);
  }
}
if (!function_exists('jm_free_update_cache_read')) {
  function jm_free_update_cache_read(array $cfg) {
    global $conf;
    $brut = isset($conf[$cfg['prefix'] . '_free_update_state']) ? $conf[$cfg['prefix'] . '_free_update_state'] : null;
    if (is_string($brut)) {
      $brut = @unserialize($brut, array('allowed_classes' => false));
    }
    if (!is_array($brut) || !isset($brut['state'], $brut['checked_at'])
        || !in_array($brut['state'], array('site', 'pem', 'up_to_date', 'none', 'unreachable'), true)) {
      return null;
    }
    return $brut;
  }
}
if (!function_exists('jm_free_update_against_installed')) {
  function jm_free_update_against_installed(array $etat, array $cfg) {
    if (!isset($etat['version'])) {
      return $etat;
    }
    $plus_recente = jm_free_update_is_newer($etat['version'], $cfg['version']);
    if ($etat['state'] === 'site' || $etat['state'] === 'up_to_date') {
      $etat['state'] = $plus_recente ? 'site' : 'up_to_date';
    } elseif ($etat['state'] === 'pem' && !$plus_recente) {
      $etat['state'] = (isset($etat['site_status']) && $etat['site_status'] === 'none') ? 'none' : 'unreachable';
    }
    return $etat;
  }
}
if (!function_exists('jm_free_update_state')) {
  function jm_free_update_state(array $cfg, $force = false, $precedent = null) {
    if (jm_free_update_edition($cfg['dir']) === 'other') {
      return array('state' => 'edition_excluded');
    }
    if (!jm_free_update_in_admin()) {
      return array('state' => 'unreachable');
    }
    $cache = is_array($precedent) ? $precedent : jm_free_update_cache_read($cfg);
    if (!$force && $cache !== null) {
      $age = time() - (int) $cache['checked_at'];
      $ttl = $cache['state'] === 'unreachable' ? JM_FREE_UPDATE_UNREACHABLE_TTL : JM_FREE_UPDATE_CACHE_TTL;
      if ($age >= 0 && $age < $ttl) {
        return jm_free_update_against_installed($cache, $cfg);
      }
    }
    $site = jm_free_update_fetch($cfg['slug']);
    if ($site['status'] === 'unreachable' && $cache !== null && $cache['state'] === 'site'
        && isset($cache['version']) && jm_free_update_is_newer($cache['version'], $cfg['version'])) {
      $cache['last_error'] = 'unreachable';
      $cache['checked_at'] = time();
      jm_free_update_cache_write($cfg, $cache);
      return $cache;
    }
    $pem_vu = null;
    $pem    = null;
    if ($cfg['eid'] !== null) {
      $pem = function () use ($cfg, &$pem_vu) {
        $pem_vu = jm_free_update_pem_latest($cfg['eid'], $cfg['type']);
        return $pem_vu;
      };
    }
    $decision = jm_free_update_decide($cfg['version'], $site, $pem);
    if ($decision['state'] === 'unreachable' && $pem !== null && $pem_vu === null
        && $cache !== null && $cache['state'] === 'pem'
        && isset($cache['version']) && jm_free_update_is_newer($cache['version'], $cfg['version'])) {
      $cache['last_error'] = 'unreachable';
      $cache['checked_at'] = time();
      jm_free_update_cache_write($cfg, $cache);
      return $cache;
    }
    $etat = array('state' => $decision['state'], 'site_status' => $site['status'], 'checked_at' => time());
    if (isset($decision['version'])) {
      $etat['version'] = $decision['version'];
    }
    jm_free_update_cache_write($cfg, $etat);
    return $etat;
  }
}
if (!function_exists('jm_free_update_cache_write')) {
  function jm_free_update_cache_write(array $cfg, array $etat) {
    if (function_exists('conf_update_param')) {
      conf_update_param($cfg['prefix'] . '_free_update_state', $etat, true);
    }
  }
}
if (!function_exists('jm_free_update_cache_clear')) {
  function jm_free_update_cache_clear(array $cfg) {
    if (function_exists('conf_delete_param')) {
      conf_delete_param($cfg['prefix'] . '_free_update_state');
    }
  }
}
if (!function_exists('jm_free_update_recheck')) {
  function jm_free_update_recheck(array $cfg) {
    if (!jm_free_update_request_ok($cfg['prefix'] . '_free_recheck')) {
      return false;
    }
    $precedent = jm_free_update_cache_read($cfg);
    jm_free_update_cache_clear($cfg);
    if (function_exists('conf_delete_param')) {
      conf_delete_param($cfg['prefix'] . '_free_update_dismissed_until');
    }
    unset($_SESSION['extensions_need_update']);
    jm_free_update_state($cfg, true, $precedent);
    return true;
  }
}
if (!function_exists('jm_free_update_dismiss')) {
  function jm_free_update_dismiss(array $cfg) {
    if (!jm_free_update_request_ok($cfg['prefix'] . '_free_dismiss') || !function_exists('conf_update_param')) {
      return false;
    }
    conf_update_param($cfg['prefix'] . '_free_update_dismissed_until', time() + JM_FREE_UPDATE_DISMISS_TTL, true);
    return true;
  }
}
if (!function_exists('jm_free_update_is_dismissed')) {
  function jm_free_update_is_dismissed(array $cfg) {
    global $conf;
    $cle = $cfg['prefix'] . '_free_update_dismissed_until';
    return isset($conf[$cle]) && (int) $conf[$cle] > time();
  }
}
if (!function_exists('jm_free_update_sentinel')) {
  function jm_free_update_sentinel($type) {
    return $type === 'theme' ? 'themeconf.inc.php' : 'main.inc.php';
  }
}
if (!function_exists('jm_free_update_parse_version')) {
  function jm_free_update_parse_version($source) {
    return (is_string($source) && preg_match('|Version:\s*([\w.-]+)|', $source, $m)) ? $m[1] : null;
  }
}
if (!function_exists('jm_free_update_version_reader')) {
  function jm_free_update_version_reader($type) {
    $sentinelle = jm_free_update_sentinel($type);
    return function ($dir) use ($sentinelle) {
      $chemin = rtrim($dir, '/\\') . '/' . $sentinelle;
      return is_readable($chemin) ? jm_free_update_parse_version((string) @file_get_contents($chemin)) : null;
    };
  }
}
if (!function_exists('jm_free_update_parse_name')) {
  function jm_free_update_parse_name($source, $type) {
    $motif = $type === 'theme' ? '|Theme Name:\s*(.+)|' : '|Plugin Name:\s*(.+)|';
    return (is_string($source) && preg_match($motif, $source, $m)) ? trim($m[1]) : null;
  }
}
if (!function_exists('jm_free_update_zip_version_ok')) {
  function jm_free_update_zip_version_ok($zip_path, array $cfg, $version) {
    $zip = new ZipArchive();
    if ($zip->open($zip_path) !== true) {
      return '';   
    }
    $sentinelle = jm_free_update_sentinel($cfg['type']);
    $prefixe = '';
    $source  = $zip->getFromName($sentinelle);
    if ($source === false) {
      $prefixe = $cfg['id'] . '/';
      $source  = $zip->getFromName($prefixe . $sentinelle);
    }
    $inventaire = $source === false ? false : $zip->getFromName($prefixe . 'include/jm-build-info.php');
    $zip->close();
    if ($source === false) {
      return '';
    }
    $lue = jm_free_update_parse_version($source);
    if ($lue === null) {
      return 'version_read_failed';
    }
    if ($lue !== $version) {
      return 'version_mismatch';
    }
    if ($inventaire === false
        || preg_match('/[\'"]edition[\'"]\s*=>\s*[\'"]([^\'"]*)[\'"]/', $inventaire, $m) !== 1 || $m[1] !== 'free') {
      return 'archive_not_free';
    }
    $chemin = $cfg['dir'] . '/' . $sentinelle;
    $local  = is_readable($chemin) ? jm_free_update_parse_name((string) @file_get_contents($chemin), $cfg['type']) : null;
    $recu   = jm_free_update_parse_name($source, $cfg['type']);
    if ($local !== null && $recu !== null && $local !== $recu) {
      return 'archive_name_mismatch';
    }
    return '';
  }
}
if (!function_exists('jm_free_update_installer_ready')) {
  function jm_free_update_installer_ready() {
    return function_exists('jm_download_fetch') && function_exists('jm_zip_install_extract')
      && function_exists('jm_zip_install_copy_recursive') && function_exists('jm_zip_install_assert_version');
  }
}
if (!function_exists('jm_free_update_install')) {
  function jm_free_update_install(array $cfg) {
    $refus = function ($code) {
      return array('ok' => false, 'error' => $code);
    };
    if (!function_exists('jm_ws_extension_install_denied')) {
      return $refus('forbidden_not_webmaster');
    }
    $interdit = jm_ws_extension_install_denied();
    if ($interdit !== '') {
      return $refus($interdit);
    }
    $edition = jm_free_update_edition($cfg['dir']);
    if ($edition !== 'free') {
      return $refus($edition === 'other' ? 'edition_excluded' : 'edition_unknown');
    }
    if (!function_exists('jm_cert_signature_supported') || !jm_cert_signature_supported()
        || !function_exists('jm_cert_keyring')) {
      return $refus('signature_unsupported');
    }
    if (!jm_free_update_installer_ready()) {
      error_log('[jm-free-update] commun d\'installation introuvable ou périmé — installation refusée');
      return $refus('commons_missing');
    }
    $prerequis = jm_selfupdate_check_prerequisites($cfg['dir']);
    if (!$prerequis['ok']) {
      return $refus($prerequis['error']);
    }
    $site = jm_free_update_fetch($cfg['slug']);
    if ($site['status'] !== 'available') {
      return $refus('manifest_unavailable');
    }
    $m = $site['manifest'];
    $lecteur   = jm_free_update_version_reader($cfg['type']);
    $posee     = call_user_func($lecteur, $cfg['dir']);
    $installee = $posee !== null ? $posee : $cfg['version'];
    if (!jm_free_update_is_newer($m['version'], $installee)) {
      return $refus('version_not_newer');
    }
    $hote = parse_url(jm_free_update_server(), PHP_URL_HOST);
    $port = is_string($m['url']) ? parse_url($m['url'], PHP_URL_PORT) : null;
    if (!is_string($m['url']) || parse_url($m['url'], PHP_URL_SCHEME) !== 'https'
        || ($port !== null && (int) $port !== 443)
        || !is_string(parse_url($m['url'], PHP_URL_HOST))
        || strcasecmp((string) parse_url($m['url'], PHP_URL_HOST), (string) $hote) !== 0) {
      error_log('[jm-free-update] URL de livraison hors du site — téléchargement refusé');
      return $refus('download_host_mismatch');
    }
    if ((int) $m['size'] > JM_FREE_UPDATE_MAX_ZIP_BYTES) {
      return $refus('download_too_large');
    }
    $tmp = sys_get_temp_dir() . '/jm-free-update-' . jm_selfupdate_tmp_suffix() . '.zip';
    try {
      $dl = jm_download_fetch($m['url'], $tmp, JM_FREE_UPDATE_MAX_ZIP_BYTES, $hote, 60);
      if (!$dl['ok']) {
        return $refus($dl['error']);
      }
      if (!jm_selfupdate_verify_zip_hash($tmp, $m['sha256'])) {
        error_log('[jm-free-update] SHA-256 de l\'archive non conforme au manifeste — refusé');
        return $refus('hash_mismatch');
      }
      $ecart = jm_free_update_zip_version_ok($tmp, $cfg, (string) $m['version']);
      if ($ecart !== '') {
        error_log('[jm-free-update] version de l\'archive non conforme au manifeste : ' . $ecart);
        return $refus($ecart);
      }
      $ex = jm_zip_install_extract($tmp, $cfg['dir'], 'jm_free_update',
        array(
          'sentinel_file' => jm_free_update_sentinel($cfg['type']),
          'copy_last'     => array('include/jm-build-info.php', jm_free_update_sentinel($cfg['type'])),
        ));
      if (!$ex['ok']) {
        return $refus($ex['error']);
      }
    } finally {
      if (is_file($tmp)) {
        @unlink($tmp);
      }
    }
    jm_free_update_cache_clear($cfg);
    unset($_SESSION['extensions_need_update']);
    $av = jm_zip_install_assert_version($cfg['dir'], $posee, (string) $m['version'], null, $lecteur);
    if (!$av['ok']) {
      return $refus($av['error']);
    }
    return array('ok' => true, 'error' => null, 'version' => (string) $m['version']);
  }
}
if (!function_exists('jm_ws_methods_free_update')) {
  function jm_ws_methods_free_update(array $cfg) {
    if (empty($cfg['cfg'])) {
      return array();
    }
    $cfg_fn = $cfg['cfg'];
    return array('freeUpdateInstall' => array(
      'description' => 'Installe la version gratuite annoncée par le site de livraison.',
      'callback'    => function ($params, &$service) use ($cfg_fn) {
        if ($err = jm_ws_guard_token($params)) {
          return $err;
        }
        $resolu = is_callable($cfg_fn) ? call_user_func($cfg_fn) : null;
        if (!is_array($resolu) || empty($resolu)) {
          return new PwgError(500, 'commons_missing');
        }
        return jm_free_update_install($resolu);
      },
    ));
  }
}
if (!function_exists('jm_free_update_label')) {
  function jm_free_update_label($key) {
    global $lang;
    return (is_array($lang) && isset($lang[$key]) && is_string($lang[$key])) ? $lang[$key] : $key;
  }
}
if (!function_exists('jm_free_update_panel_url')) {
  function jm_free_update_panel_url(array $cfg) {
    return $cfg['type'] === 'theme'
      ? 'admin.php?page=theme&theme=' . rawurlencode($cfg['id'])
      : 'admin.php?page=plugin-' . rawurlencode($cfg['id']);
  }
}
if (!function_exists('jm_free_update_partial')) {
  function jm_free_update_partial(array $descriptor, $nom) {
    $dossier = !empty($descriptor['header']['partial'])
      ? dirname($descriptor['header']['partial'])
      : dirname(__DIR__) . '/template';
    $chemin = rtrim($dossier, '/\\') . '/' . $nom;
    return is_file($chemin) ? $chemin : null;
  }
}
if (!function_exists('jm_free_update_blocker')) {
  function jm_free_update_blocker(array $cfg) {
    if (!function_exists('is_webmaster') || !function_exists('jm_ws_extension_install_denied')) {
      return 'forbidden_not_webmaster';
    }
    $interdit = jm_ws_extension_install_denied();
    if ($interdit !== '') {
      return $interdit;
    }
    if (jm_free_update_edition($cfg['dir']) !== 'free') {
      return 'edition_unknown';
    }
    if (!function_exists('jm_cert_signature_supported') || !jm_cert_signature_supported()
        || !function_exists('jm_cert_keyring')) {
      return 'signature_unsupported';
    }
    if (!jm_free_update_installer_ready()) {
      return 'commons_missing';
    }
    return '';
  }
}
if (!function_exists('jm_free_update_lang_load')) {
  function jm_free_update_lang_load() {
    $lang_file = function_exists('jm_boot_resolve_one')
      ? jm_boot_resolve_one('jm-free-update.lang.php', __DIR__)
      : __DIR__ . '/jm-free-update.lang.php';
    if (!is_readable($lang_file)) {
      return false;
    }
    include $lang_file;
    if (!defined('JM_FREE_UPDATE_LANG_LOADED')) {
      define('JM_FREE_UPDATE_LANG_LOADED', true);
      if (function_exists('add_event_handler')) {
        add_event_handler('loading_lang', 'jm_free_update_lang_load');
      }
    }
    return true;
  }
}
if (!function_exists('jm_free_update_boot')) {
  function jm_free_update_boot($template, array $descriptor) {
    $cfg = jm_free_update_cfg($descriptor);
    if ($cfg === null || !jm_free_update_in_admin() || !function_exists('get_pwg_token')) {
      return $descriptor;
    }
    if (jm_free_update_edition($cfg['dir']) === 'other') {
      return $descriptor;
    }
    if (!defined('JM_FREE_UPDATE_LANG_LOADED')) {
      jm_free_update_lang_load();
    }
    $panneau = jm_free_update_panel_url($cfg);
    $jeton   = '&pwg_token=' . rawurlencode((string) get_pwg_token());
    $prefix  = $cfg['prefix'];
    $drapeau = 'jm_free_update_rechecked_' . $prefix;
    $descriptor['support'] = (isset($descriptor['support']) && is_array($descriptor['support'])) ? $descriptor['support'] : array();
    $descriptor['support']['recheck_url'] = $panneau . '&' . $prefix . '_free_recheck=1' . $jeton;
    if (jm_free_update_recheck($cfg)) {
      $_SESSION[$drapeau] = 1;
      if (function_exists('redirect')) {
        redirect($panneau);
      }
      return $descriptor;
    }
    if (jm_free_update_dismiss($cfg)) {
      if (function_exists('redirect')) {
        redirect($panneau);
      }
      return $descriptor;
    }
    $juste_verifie = !empty($_SESSION[$drapeau]);
    unset($_SESSION[$drapeau]);
    $etat    = jm_free_update_state($cfg);
    $state   = $etat['state'];
    $version = isset($etat['version']) ? (string) $etat['version'] : '';
    $vars = array(
      'JM_FREE_UPDATE_STATE'       => $state,
      'JM_FREE_UPDATE_CAN_INSTALL' => false,
    );
    if ($version !== '') {
      $vars['JM_FREE_UPDATE_VERSION'] = $version;
    }
    $titre = jm_free_update_label('jm_free_update_title_' . $state);
    $vars['JM_FREE_UPDATE_TITLE'] = $version !== '' && strpos($titre, '%s') !== false ? sprintf($titre, $version) : $titre;
    $vars['JM_FREE_UPDATE_DESC']  = jm_free_update_label('jm_free_update_desc_' . $state);
    if (!empty($etat['last_error'])) {
      $vars['JM_FREE_UPDATE_NOTE'] = jm_free_update_label('jm_free_update_note_last_error');
    }
    $manuel = jm_free_update_server() . '/download-free.php?product=' . rawurlencode($cfg['slug']);
    $racine = !empty($descriptor['support']['repo']) ? rtrim((string) $descriptor['support']['repo'], '/') : '';
    if ($racine !== '') {
      $vars['JM_FREE_UPDATE_CHANGELOG_URL'] = $racine . '/blob/main/CHANGELOG.md';
    }
    if ($state === 'site') {
      $obstacle = jm_free_update_blocker($cfg);
      if ($obstacle === '') {
        $vars['JM_FREE_UPDATE_CAN_INSTALL'] = true;
        $vars['JM_FREE_UPDATE_CONFIRM_URL'] = $panneau . '&' . $prefix . '_free_confirm=1' . $jeton;
      } elseif ($obstacle === 'forbidden_not_webmaster') {
        $vars['JM_FREE_UPDATE_DESC'] = jm_free_update_label('jm_free_update_desc_not_webmaster');
      } else {
        $vars['JM_FREE_UPDATE_MANUAL_URL'] = $manuel;
        $cles = array(
          'extensions_install_disabled' => 'jm_free_update_desc_install_disabled',
          'edition_unknown'             => 'jm_free_update_desc_edition_unknown',
          'signature_unsupported'       => 'jm_free_update_desc_signature_unsupported',
          'commons_missing'             => 'jm_free_update_desc_commons_missing',
        );
        if (isset($cles[$obstacle])) {
          $vars['JM_FREE_UPDATE_DESC'] = jm_free_update_label($cles[$obstacle]);
        }
      }
    } elseif ($state === 'pem' && function_exists('is_webmaster') && is_webmaster()) {
      $vars['JM_FREE_UPDATE_PEM_URL'] = 'admin.php?page=updates&tab=ext';
    }
    if (!empty($vars['JM_FREE_UPDATE_CAN_INSTALL']) && jm_free_update_request_ok($prefix . '_free_confirm')) {
      $carte = jm_free_update_partial($descriptor, 'jm-free-update-confirm.tpl');
      $relu = $carte !== null ? jm_free_update_fetch($cfg['slug']) : array('status' => 'none');
      $relue = $relu['status'] === 'available' ? (string) $relu['manifest']['version'] : '';
      if ($carte !== null && ($relue === '' || !jm_free_update_is_newer($relue, $cfg['version']))) {
        $carte = null;
        $vars['JM_FREE_UPDATE_NOTE'] = jm_free_update_label('jm_free_update_note_last_error');
      }
      if ($carte !== null) {
        $vars['JM_FREE_UPDATE_VERSION']        = $relue;
        $vars['JM_SHELL_INTERSTITIAL_PARTIAL'] = $carte;
        $vars['JM_FREE_UPDATE_CONFIRM']        = true;
        $vars['JM_SHELL_SAVE_PARTIALS']        = array();
        $vars['JM_FREE_UPDATE_NAME']           = isset($descriptor['header']['title']) ? (string) $descriptor['header']['title'] : $cfg['id'];
        $vars['JM_FREE_UPDATE_CURRENT']        = $cfg['version'];
        $vars['JM_FREE_UPDATE_SOURCE']         = (string) parse_url(jm_free_update_server(), PHP_URL_HOST);
        $vars['JM_FREE_UPDATE_WS_METHOD']      = $cfg['ws_id'] . '.freeUpdateInstall';
        $vars['JM_FREE_UPDATE_WS_URL']         = $cfg['type'] === 'theme' ? $panneau : '';
        $vars['JM_FREE_UPDATE_TOKEN']          = (string) get_pwg_token();
        $vars['JM_FREE_UPDATE_CANCEL_URL']     = $panneau;
        $vars['JM_FREE_UPDATE_MANUAL_URL']     = $manuel;
        $template->assign($vars);
        return $descriptor;
      }
    }
    $ponctuel = in_array($state, array('none', 'up_to_date'), true);
    $visible  = $juste_verifie || (!$ponctuel && !jm_free_update_is_dismissed($cfg));
    if (!$ponctuel) {
      $vars['JM_FREE_UPDATE_DISMISS_URL'] = $panneau . '&' . $prefix . '_free_dismiss=1' . $jeton;
    }
    if ($visible) {
      $bandeau = jm_free_update_partial($descriptor, 'jm-free-update-banner.tpl');
      if ($bandeau !== null) {
        $vars['JM_FREE_UPDATE_BANNER_PARTIAL'] = $bandeau;
      }
    }
    $template->assign($vars);
    return $descriptor;
  }
}
