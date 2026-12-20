<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
if (!defined('JM_VENDOR_SUBDIR')) {
  define('JM_VENDOR_SUBDIR', 'local/jm-commons/');
}
if (!function_exists('jm_vendor_dir')) {
  function jm_vendor_dir() {
    return PHPWG_ROOT_PATH . JM_VENDOR_SUBDIR;
  }
}
if (!function_exists('jm_vendor_installed_revision')) {
  function jm_vendor_installed_revision() {
    static $rev = false;                      
    if (!empty($GLOBALS['jm_vendor_revision_oubliee'])) {
      unset($GLOBALS['jm_vendor_revision_oubliee']);
      $rev = false;
    }
    if ($rev === false) {
      $etat = jm_vendor_local_state();
      $rev  = (is_array($etat) && isset($etat['revision']) && is_int($etat['revision']))
            ? $etat['revision'] : null;
    }
    return $rev;
  }
}
if (!function_exists('jm_vendor_forget_revision')) {
  function jm_vendor_forget_revision() {
    $GLOBALS['jm_vendor_revision_oubliee'] = true;
    $GLOBALS['jm_vendor_fraicheur_oubliee'] = true;
  }
}
if (!function_exists('jm_vendor_url')) {
  function jm_vendor_url($rel) {
    $pins = jm_vendor_pins();
    if (!isset($pins[$rel])) {
      return null;
    }
    $revision = jm_vendor_installed_revision();
    if ($revision !== null && is_file(jm_vendor_dir() . $rel)) {
      return get_root_url() . JM_VENDOR_SUBDIR . $rel . '?v=' . $revision;
    }
    return $pins[$rel]['cdn'];
  }
}
if (!defined('JM_VENDOR_SIGNING_DOMAIN')) {
  define('JM_VENDOR_SIGNING_DOMAIN', 'jm-commons-v1');
}
if (!function_exists('jm_vendor_manifest_payload')) {
  function jm_vendor_manifest_payload($m) {
    $parts = array(JM_VENDOR_SIGNING_DOMAIN);
    foreach (array('revision', 'zip', 'sha256', 'kid') as $champ) {
      if (!isset($m[$champ])) {
        return null;
      }
      $parts[] = (string) $m[$champ];
    }
    return implode('|', $parts);
  }
}
if (!function_exists('jm_vendor_keyring')) {
  function jm_vendor_keyring() {
    if (php_sapi_name() === 'cli' && isset($GLOBALS['JM_TEST_VENDOR_KEYRING'])) {
      return $GLOBALS['JM_TEST_VENDOR_KEYRING'];
    }
    return function_exists('jm_cert_keyring') ? jm_cert_keyring() : array();
  }
}
if (!function_exists('jm_vendor_manifest_verify')) {
  function jm_vendor_manifest_verify($m) {
    if (!is_array($m) || empty($m['sig']) || empty($m['kid'])) {
      error_log('[jm-vendor] manifeste sans signature — dépôt refusé');
      return false;
    }
    if (!function_exists('jm_cert_signature_supported') || !jm_cert_signature_supported()) {
      error_log('[jm-vendor] libsodium indisponible — dépôt refusé, repli CDN');
      return false;
    }
    $keyring = jm_vendor_keyring();
    if (!isset($keyring[$m['kid']])) {
      error_log('[jm-vendor] kid hors trousseau : ' . $m['kid']);
      return false;
    }
    $pk = base64_decode($keyring[$m['kid']], true);
    if ($pk === false || strlen($pk) !== 32) {
      error_log('[jm-vendor] clé publique malformée pour kid ' . $m['kid']);
      return false;
    }
    $sig = base64_decode($m['sig'], true);
    if ($sig === false || strlen($sig) !== 64) {
      error_log('[jm-vendor] signature malformée');
      return false;
    }
    $payload = jm_vendor_manifest_payload($m);
    if ($payload === null) {
      error_log('[jm-vendor] champ requis manquant dans le manifeste');
      return false;
    }
    try {
      if (sodium_crypto_sign_verify_detached($sig, $payload, $pk) === true) {
        return true;
      }
      error_log('[jm-vendor] signature du manifeste invalide (kid ' . $m['kid']
        . ') — dépôt refusé, repli CDN');
      return false;
    } catch (Throwable $e) {
      error_log('[jm-vendor] verification impossible : ' . $e->getMessage());
      return false;
    }
  }
}
if (!function_exists('jm_vendor_local_state')) {
  function jm_vendor_local_state() {
    $chemin = jm_vendor_dir() . 'jm-commons.json';
    if (!is_file($chemin)) {
      return null;
    }
    $brut = @file_get_contents($chemin);
    if ($brut === false) {
      return null;
    }
    $etat = json_decode($brut, true);
    return is_array($etat) ? $etat : null;
  }
}
if (!function_exists('jm_vendor_is_complete')) {
  function jm_vendor_is_complete() {
    $dir = jm_vendor_dir();
    foreach (array_keys(jm_vendor_pins()) as $rel) {
      if (!is_file($dir . $rel)) {
        return false;
      }
    }
    return true;
  }
}
if (!function_exists('jm_vendor_is_fresh')) {
  function jm_vendor_is_fresh($etat, $attendue = null) {
    if (!is_array($etat) || !isset($etat['revision']) || !is_int($etat['revision'])) {
      return false;
    }
    $exigee = jm_vendor_revision();
    if (is_int($attendue) && $attendue > $exigee) {
      $exigee = $attendue;
    }
    if ($etat['revision'] < $exigee) {
      return false;
    }
    return jm_vendor_is_complete();
  }
}
if (!function_exists('jm_vendor_caller_include_dir')) {
  function jm_vendor_caller_include_dir($fichier) {
    if (!is_string($fichier) || $fichier === '') {
      return null;
    }
    $dossier = dirname($fichier);
    for ($cran = 0; $cran < 2; $cran++) {
      if (@is_file($dossier . '/include/jm-build-info.php')) {
        return $dossier . '/include';
      }
      $dossier = dirname($dossier);
    }
    return null;
  }
}
if (!function_exists('jm_vendor_caller_revision')) {
  function jm_vendor_caller_revision($include_dir) {
    if (!is_string($include_dir) || $include_dir === '') {
      return null;
    }
    $fichier = rtrim($include_dir, '/\\') . '/jm-build-info.php';
    if (!@is_file($fichier)) {
      return null;
    }
    try {
      $data = @include $fichier;
    } catch (Throwable $e) {
      error_log('[jm-vendor] manifeste de build illisible (' . $fichier . ') : ' . $e->getMessage());
      return null;
    }
    return (is_array($data) && isset($data['vendor_revision']) && is_int($data['vendor_revision']))
         ? $data['vendor_revision'] : null;
  }
}
if (!function_exists('jm_vendor_expected_revision')) {
  function jm_vendor_expected_revision($include_dir = null) {
    $catalogue = jm_vendor_revision();
    $appelant  = jm_vendor_caller_revision($include_dir);
    if ($appelant !== null && $appelant > $catalogue) {
      error_log('[jm-vendor] l\'extension appelante (' . $include_dir . ') attend la révision '
        . $appelant . ', le catalogue chargé (autre build) déclare ' . $catalogue
        . ' — révision ' . $appelant . ' retenue (#1243)');
      return $appelant;
    }
    return $catalogue;
  }
}
if (!defined('JM_VENDOR_MAX_ZIP')) {
  define('JM_VENDOR_MAX_ZIP', 32 * 1024 * 1024);
}
if (!function_exists('jm_vendor_index_php')) {
  function jm_vendor_index_php() {
    return "<?php\n"
         . "// Dépôt d'actifs tiers JM — anti-listing. Redirige vers la racine.\n"
         . "\$url = '../';\n"
         . "header('Request-URI: '.\$url);\n"
         . "header('Content-Location: '.\$url);\n"
         . "header('Location: '.\$url);\n"
         . "exit();\n";
  }
}
if (!function_exists('jm_vendor_require_hardened')) {
  function jm_vendor_require_hardened() {
    if (function_exists('jm_selfupdate_fetch_hardened')) {
      return true;
    }
    $voisin = __DIR__ . '/jm-download-hardened.php';
    if (is_readable($voisin)) {
      require_once $voisin;
    }
    return function_exists('jm_selfupdate_fetch_hardened');
  }
}
if (!function_exists('jm_vendor_require_http')) {
  function jm_vendor_require_http() {
    if (function_exists('jm_http_get')) {
      return true;
    }
    $voisin = __DIR__ . '/jm-http.php';
    if (is_readable($voisin)) {
      require_once $voisin;
    }
    return function_exists('jm_http_get');
  }
}
if (!function_exists('jm_vendor_require_cert')) {
  function jm_vendor_require_cert() {
    if (function_exists('jm_cert_signature_supported') && function_exists('jm_cert_keyring')) {
      return true;
    }
    $voisin = __DIR__ . '/jm-cert.php';
    if (is_readable($voisin)) {
      require_once $voisin;
    }
    return function_exists('jm_cert_signature_supported') && function_exists('jm_cert_keyring');
  }
}
if (!function_exists('jm_vendor_fetch')) {
  function jm_vendor_fetch($url) {
    if (php_sapi_name() === 'cli' && isset($GLOBALS['JM_TEST_VENDOR_FETCH'])) {
      return $GLOBALS['JM_TEST_VENDOR_FETCH'];
    }
    if (!jm_vendor_require_hardened()) {
      error_log('[jm-vendor] commun jm-download-hardened introuvable — téléchargement refusé');
      return null;
    }
    $tmp = sys_get_temp_dir() . '/jm-vendor-' . jm_selfupdate_tmp_suffix() . '.zip';
    $res = jm_selfupdate_fetch_hardened(
      $url, $tmp, JM_VENDOR_MAX_ZIP, parse_url($url, PHP_URL_HOST));
    if (!$res['ok']) {
      error_log('[jm-vendor] téléchargement du lot échoué : ' . $res['error']);
      return null;
    }
    return $tmp;
  }
}
if (!function_exists('jm_vendor_purge')) {
  function jm_vendor_purge(array $attendus) {
    $dir = jm_vendor_dir();
    if (!is_dir($dir)) {
      return 0;
    }
    $retires = 0;
    $it = new RecursiveIteratorIterator(
      new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
      RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $item) {
      $rel = str_replace('\\', '/', substr($item->getPathname(), strlen($dir)));
      if ($item->isDir()) {
        @rmdir($item->getPathname());          
        continue;
      }
      if (isset($attendus[$rel])) {
        continue;
      }
      if (@unlink($item->getPathname())) {
        $retires++;
      }
    }
    if ($retires) {
      error_log('[jm-vendor] purge : ' . $retires . ' actif(s) hors lot retiré(s)');
    }
    return $retires;
  }
}
if (!defined('JM_VENDOR_STATE_PARAM')) {
  define('JM_VENDOR_STATE_PARAM', 'jm_vendor_state');
}
if (!defined('JM_VENDOR_INTERRUPTED_AFTER')) {
  define('JM_VENDOR_INTERRUPTED_AFTER', 300);
}
if (!function_exists('jm_vendor_causes')) {
  function jm_vendor_causes() {
    return array('unreachable', 'manifest', 'prerequisite', 'not_writable',
      'signature', 'archive', 'extraction', 'missing_common', 'server_behind',
      'interrupted', 'internal');
  }
}
if (!function_exists('jm_vendor_state_write')) {
  function jm_vendor_state_write($cause) {
    try {
      if (!function_exists('conf_update_param')) {
        return;
      }
      $cause = preg_replace('/[^a-z_]/', '', (string) $cause);
      if ($cause === '') {
        $cause = 'internal';
      }
      conf_update_param(JM_VENDOR_STATE_PARAM, $cause . '|' . time(), true);
    } catch (Throwable $e) {
      error_log('[jm-vendor] état non enregistré : ' . $e->getMessage());
    }
  }
}
if (!function_exists('jm_vendor_fail')) {
  function jm_vendor_fail($code) {
    jm_vendor_state_write($code);
    return false;
  }
}
if (!function_exists('jm_vendor_state_clear')) {
  function jm_vendor_state_clear() {
    try {
      global $conf;
      if (!isset($conf[JM_VENDOR_STATE_PARAM]) || !function_exists('conf_delete_param')) {
        return;
      }
      conf_delete_param(JM_VENDOR_STATE_PARAM);
    } catch (Throwable $e) {
      error_log('[jm-vendor] état non effacé : ' . $e->getMessage());
    }
  }
}
if (!function_exists('jm_vendor_state_read')) {
  function jm_vendor_state_read() {
    global $conf;
    if (!isset($conf[JM_VENDOR_STATE_PARAM]) || !is_string($conf[JM_VENDOR_STATE_PARAM])) {
      return null;
    }
    if (!preg_match('/^([a-z_]{1,32})\|(\d{1,12})$/', $conf[JM_VENDOR_STATE_PARAM], $m)) {
      return null;
    }
    $cause = $m[1];
    $at    = (int) $m[2];
    if ($cause === 'in_progress') {
      if (time() - $at > JM_VENDOR_INTERRUPTED_AFTER) {
        $cause = 'interrupted';
      }
    } elseif (!in_array($cause, jm_vendor_causes(), true)) {
      $cause = 'generic';
    }
    return array('cause' => $cause, 'at' => $at);
  }
}
if (!function_exists('jm_vendor_succeed')) {
  function jm_vendor_succeed($include_appelant = null) {
    try {
      $frais = jm_vendor_is_fresh(jm_vendor_local_state(),
        jm_vendor_expected_revision($include_appelant));
    } catch (Throwable $e) {
      $frais = false;
    }
    if (!$frais) {
      return jm_vendor_fail('server_behind');
    }
    jm_vendor_state_clear();
    return true;
  }
}
if (!function_exists('jm_vendor_ensure')) {
  function jm_vendor_ensure($include_appelant = null) {
    try {
      if ($include_appelant === null) {
        $pile = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1);
        $include_appelant = isset($pile[0]['file'])
                          ? jm_vendor_caller_include_dir($pile[0]['file']) : null;
      }
      $attendue = jm_vendor_expected_revision($include_appelant);
      $etat = jm_vendor_local_state();
      if (jm_vendor_is_fresh($etat, $attendue)) {
        return jm_vendor_succeed($include_appelant);   
      }
      $dir = jm_vendor_dir();
      if (!mkgetdir(rtrim($dir, '/'), MKGETDIR_RECURSIVE)) {
        error_log('[jm-vendor] local/jm-commons/ non créable — repli CDN');
        return jm_vendor_fail('not_writable');
      }
      if (!is_file($dir . 'index.php')) {
        @file_put_contents($dir . 'index.php', jm_vendor_index_php());
      }
      if (!jm_vendor_require_hardened()) {
        error_log('[jm-vendor] commun jm-download-hardened introuvable — repli CDN');
        return jm_vendor_fail('missing_common');
      }
      $prereq = jm_selfupdate_check_prerequisites($dir);
      if (!$prereq['ok']) {
        error_log('[jm-vendor] prérequis absent (' . $prereq['error'] . ') — repli CDN');
        if ($prereq['error'] === 'no_write') {
          return jm_vendor_fail('not_writable');
        }
        return jm_vendor_fail('prerequisite');
      }
      if (!jm_vendor_require_http()) {
        error_log('[jm-vendor] commun jm-http introuvable — repli CDN');
        return jm_vendor_fail('missing_common');
      }
      if (!jm_vendor_require_cert()) {
        error_log('[jm-vendor] commun jm-cert introuvable — dépôt refusé, repli CDN');
        return jm_vendor_fail('missing_common');
      }
      if (!jm_cert_signature_supported()) {
        error_log('[jm-vendor] libsodium indisponible — dépôt refusé, repli CDN');
        return jm_vendor_fail('prerequisite');
      }
      jm_vendor_state_write('in_progress');
      $rep = jm_http_get(JM_VENDOR_MANIFEST_URL, 5);
      if (empty($rep['response']) || $rep['http_code'] !== 200) {
        error_log('[jm-vendor] manifeste distant injoignable — dépôt inchangé');
        return jm_vendor_fail('unreachable');
      }
      $distant = json_decode($rep['response'], true);
      if (!is_array($distant)) {
        error_log('[jm-vendor] manifeste distant illisible — dépôt inchangé');
        return jm_vendor_fail('manifest');
      }
      if (!jm_vendor_manifest_verify($distant)) {
        return jm_vendor_fail('signature');   
      }
      $rev_locale = (is_array($etat) && isset($etat['revision']) && is_int($etat['revision']))
                  ? $etat['revision'] : null;
      $rev_distante = isset($distant['revision']) ? (int) $distant['revision'] : 0;
      if ($rev_distante < $attendue) {
        error_log('[jm-vendor] révision ' . $attendue . ' attendue, serveur en '
                . $rev_distante . ' — lot non publié ?');
      }
      if ($rev_locale !== null && $rev_distante <= $rev_locale) {
        if (jm_vendor_is_complete()) {
          return jm_vendor_succeed($include_appelant);
        }
        if ($rev_distante < $rev_locale) {
          error_log('[jm-vendor] dépôt mutilé en révision ' . $rev_locale
                  . ', serveur en ' . $rev_distante
                  . ' — réparation impossible sans régression, repli CDN');
          return jm_vendor_fail('server_behind');
        }
      }
      $tmp = jm_vendor_fetch(JM_VENDOR_BASE_URL . $distant['zip']);
      if ($tmp === null) {
        return jm_vendor_fail('unreachable');   
      }
      if (!jm_selfupdate_verify_zip_hash($tmp, $distant['sha256'])) {
        @unlink($tmp);
        error_log('[jm-vendor] sha256 du lot non conforme — dépôt inchangé');
        return jm_vendor_fail('signature');
      }
      $zip = new ZipArchive();
      if ($zip->open($tmp) !== true) {
        @unlink($tmp);
        error_log('[jm-vendor] archive illisible — dépôt inchangé');
        return jm_vendor_fail('archive');
      }
      if (!jm_selfupdate_zip_entries_safe($zip)) {
        $zip->close();
        @unlink($tmp);
        error_log('[jm-vendor] entrées d\'archive refusées (zip-slip) — dépôt inchangé');
        return jm_vendor_fail('archive');
      }
      $attendus = array();
      for ($i = 0; $i < $zip->numFiles; $i++) {
        $nom = $zip->getNameIndex($i);
        if (is_string($nom) && $nom !== '' && substr($nom, -1) !== '/') {
          $attendus[$nom] = true;
        }
      }
      $extrait = $zip->extractTo($dir);
      $zip->close();
      @unlink($tmp);
      if (!$extrait) {
        error_log('[jm-vendor] extraction échouée — dépôt possiblement partiel');
        return jm_vendor_fail('extraction');
      }
      jm_vendor_purge($attendus);
      $ecrit = @file_put_contents($dir . 'jm-commons.json', json_encode($distant));
      jm_vendor_forget_revision();
      if ($ecrit === false) {
        error_log('[jm-vendor] jm-commons.json non inscriptible — lot non déclaré');
        return jm_vendor_fail('extraction');
      }
      return jm_vendor_succeed($include_appelant);
    } catch (Throwable $e) {
      error_log('[jm-vendor] erreur interne : ' . $e->getMessage());
      return jm_vendor_fail('internal');
    }
  }
}
if (!function_exists('jm_vendor_tpl_var')) {
  function jm_vendor_tpl_var($rel) {
    $base = $rel;
    if (substr($base, -7) === '.min.js') {
      $base = substr($base, 0, -7);
    } elseif (substr($base, -8) === '.min.css') {
      $base = substr($base, 0, -8) . '_css';
    }
    $base = preg_replace('/[^A-Za-z0-9]+/', '_', $base);
    return 'JM_VENDOR_' . strtoupper(trim($base, '_'));
  }
}
if (!defined('JM_VENDOR_ALERT_MANUAL_URL')) {
  define('JM_VENDOR_ALERT_MANUAL_URL', 'https://pro.julien-moreau.fr/legal/faq.php');
}
if (!function_exists('jm_vendor_alert_label')) {
  function jm_vendor_alert_label($key) {
    global $lang;
    return (is_array($lang) && isset($lang[$key]) && is_string($lang[$key])) ? $lang[$key] : $key;
  }
}
if (!function_exists('jm_vendor_alert_cause_code')) {
  function jm_vendor_alert_cause_code($state) {
    if (!is_array($state) || !isset($state['cause']) || !is_string($state['cause'])) {
      return 'generic';
    }
    $cause = $state['cause'];
    if ($cause === 'in_progress' || in_array($cause, jm_vendor_causes(), true)) {
      return $cause;
    }
    return 'generic';
  }
}
if (!function_exists('jm_vendor_alert_vars')) {
  function jm_vendor_alert_vars($fresh, $state, $in_admin_webmaster, $dismissed = null, $versions = null) {
    if ($fresh || !$in_admin_webmaster) {
      return array();
    }
    $code = jm_vendor_alert_cause_code($state);
    if (is_string($dismissed) && $dismissed === $code) {
      return array();
    }
    $ligne_versions = '';
    if (is_array($versions) && isset($versions['required']) && is_int($versions['required'])) {
      if (isset($versions['installed']) && is_int($versions['installed'])) {
        $ligne_versions = sprintf(jm_vendor_alert_label('jm_vendor_alert_versions'),
          (string) $versions['required'], (string) $versions['installed']);
      } else {
        $ligne_versions = sprintf(jm_vendor_alert_label('jm_vendor_alert_versions_none'),
          (string) $versions['required']);
      }
    }
    return array(
      'JM_VENDOR_ALERT_SHOW'         => true,
      'JM_VENDOR_ALERT_TITLE'        => jm_vendor_alert_label('jm_vendor_alert_title'),
      'JM_VENDOR_ALERT_BODY'         => jm_vendor_alert_label('jm_vendor_alert_body'),
      'JM_VENDOR_ALERT_CAUSE_CODE'   => $code,
      'JM_VENDOR_ALERT_CAUSE'        => jm_vendor_alert_label('jm_vendor_alert_cause_' . $code),
      'JM_VENDOR_ALERT_MANUAL_URL'   => JM_VENDOR_ALERT_MANUAL_URL,
      'JM_VENDOR_ALERT_MANUAL_FIRST' => in_array($code, array('prerequisite', 'not_writable'), true),
      'JM_VENDOR_ALERT_VERSIONS'     => $ligne_versions,
      'JM_VENDOR_ALERT_ICON'         => function_exists('jm_icon') ? jm_icon('info') : '&#8505;',
    );
  }
}
if (!function_exists('jm_vendor_request_fresh')) {
  function jm_vendor_request_fresh() {
    static $frais = null;
    if (!empty($GLOBALS['jm_vendor_fraicheur_oubliee'])) {
      unset($GLOBALS['jm_vendor_fraicheur_oubliee']);
      $frais = null;
    }
    if ($frais === null) {
      try {
        $frais = (bool) jm_vendor_is_fresh(jm_vendor_local_state());
      } catch (Throwable $e) {
        $frais = true;
        error_log('[jm-vendor] fraîcheur indécidable : ' . get_class($e));
      }
    }
    return $frais;
  }
}
if (!function_exists('jm_vendor_lang_load')) {
  function jm_vendor_lang_load() {
    $lang_file = function_exists('jm_boot_resolve_one')
      ? jm_boot_resolve_one('jm-vendor.lang.php', __DIR__)
      : __DIR__ . '/jm-vendor.lang.php';
    if ($lang_file === '' || !is_readable($lang_file)) {
      return false;
    }
    include $lang_file;
    if (!defined('JM_VENDOR_LANG_LOADED')) {
      define('JM_VENDOR_LANG_LOADED', true);
      if (function_exists('add_event_handler')) {
        add_event_handler('loading_lang', 'jm_vendor_lang_load');
      }
    }
    return true;
  }
}
if (!function_exists('jm_vendor_assign_alert')) {
  function jm_vendor_assign_alert($template) {
    $contexte = defined('IN_ADMIN') && IN_ADMIN
      && function_exists('is_webmaster') && is_webmaster();
    if (!$contexte || jm_vendor_request_fresh()) {
      return;
    }
    if (!defined('JM_VENDOR_LANG_LOADED')) {
      jm_vendor_lang_load();
    }
    if (function_exists('jm_boot_require_one')) {
      jm_boot_require_one('jm-icons.php', dirname(__FILE__));
    } elseif (is_readable(dirname(__FILE__) . '/jm-icons.php')) {
      require_once dirname(__FILE__) . '/jm-icons.php';
    }
    $masquee = function_exists('pwg_get_session_var')
      ? pwg_get_session_var('jm_vendor_alert_dismissed') : null;
    $locale = jm_vendor_local_state();
    $versions = array(
      'required'  => jm_vendor_revision(),
      'installed' => (is_array($locale) && isset($locale['revision']) && is_int($locale['revision']))
                   ? $locale['revision'] : null,
    );
    $vars = jm_vendor_alert_vars(false, jm_vendor_state_read(), true, $masquee, $versions);
    if ($vars !== array()) {
      $template->assign($vars);
    }
  }
}
if (!function_exists('jm_vendor_assign')) {
  function jm_vendor_assign($template) {
    $vars = array();
    foreach (array_keys(jm_vendor_pins()) as $rel) {
      $url = jm_vendor_url($rel);
      if ($url === null || $url === '') {
        continue;
      }
      $vars[jm_vendor_tpl_var($rel)] = $url;
    }
    $template->assign($vars);
    jm_vendor_register_functions($template);
    try {
      jm_vendor_assign_alert($template);
    } catch (Throwable $e) {
      error_log('[jm-vendor] alerte non posée : ' . get_class($e));
    }
  }
}
if (!function_exists('jm_vendor_reset_emissions')) {
  function jm_vendor_reset_emissions() {
    $GLOBALS['jm_vendor_emissions'] = array();
  }
}
if (!function_exists('jm_vendor_tag')) {
  function jm_vendor_tag($rel) {
    if (!isset($GLOBALS['jm_vendor_emissions'])) {
      $GLOBALS['jm_vendor_emissions'] = array();
    }
    if (!is_string($rel) || $rel === '' || isset($GLOBALS['jm_vendor_emissions'][$rel])) {
      return '';
    }
    $url = jm_vendor_url($rel);
    if ($url === null || $url === '') {
      return '';
    }
    $GLOBALS['jm_vendor_emissions'][$rel] = true;
    $href = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    if (substr($rel, -4) === '.css') {
      return '<link rel="stylesheet" href="' . $href . '">';
    }
    if (substr($rel, -3) === '.js') {
      return '<script src="' . $href . '"></script>';
    }
    return '';
  }
}
if (!function_exists('jm_vendor_font_url')) {
  function jm_vendor_font_url($rel) {
    if (!is_string($rel) || !function_exists('jm_vendor_font_catalog')) {
      return null;
    }
    $connue = false;
    foreach (jm_vendor_font_catalog() as $def) {
      foreach ($def['faces'] as $face) {
        if ($face['rel'] === $rel) {
          $connue = true;
          break 2;
        }
      }
    }
    if (!$connue) {
      return null;
    }
    $revision = jm_vendor_installed_revision();
    if ($revision !== null && is_file(jm_vendor_dir() . $rel)) {
      return get_root_url() . JM_VENDOR_SUBDIR . $rel . '?v=' . $revision;
    }
    return null;
  }
}
if (!function_exists('jm_vendor_font_face_css')) {
  function jm_vendor_font_face_css(array $families) {
    $catalog = jm_vendor_font_catalog();
    $css = '';
    foreach ($families as $family) {
      if (!is_string($family) || !isset($catalog[$family])) {
        continue;
      }
      foreach ($catalog[$family]['faces'] as $face) {
        $url = jm_vendor_font_url($face['rel']);
        if ($url === null || $url === '') {
          continue;
        }
        $css .= '@font-face{font-family:"' . $family . '";src:url("'
          . str_replace(array('"', '\\', "\n", "\r"), '', $url) . '") format("woff2");'
          . 'font-weight:' . $face['weight'] . ';font-style:' . $face['style']
          . (isset($face['size_adjust']) && preg_match('/^\d{1,3}(\.\d+)?%$/', $face['size_adjust'])
              ? ';size-adjust:' . $face['size_adjust'] : '')
          . ';font-display:swap}' . "\n";
      }
    }
    return $css;
  }
}
if (!function_exists('jm_vendor_font_preload_tags')) {
  function jm_vendor_font_preload_tags(array $rels) {
    $out = '';
    foreach ($rels as $rel) {
      $url = is_string($rel) ? jm_vendor_font_url($rel) : null;
      if ($url === null || $url === '' || substr($rel, -6) !== '.woff2') {
        continue;
      }
      $out .= '<link rel="preload" as="font" type="font/woff2" crossorigin href="'
        . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">' . "\n";
    }
    return $out;
  }
}
if (!function_exists('jm_vendor_smarty_asset')) {
  function jm_vendor_smarty_asset($params, $smarty = null) {
    if (!isset($params['key'])) {
      trigger_error('{jm_vendor_asset} : paramètre "key" manquant', E_USER_WARNING);
      return '';
    }
    return jm_vendor_tag($params['key']);
  }
}
if (!function_exists('jm_vendor_register_functions')) {
  function jm_vendor_register_functions($template) {
    static $registered_on = array();
    if (is_object($template) && isset($template->smarty) && is_object($template->smarty)) {
      $hash = spl_object_hash($template->smarty);
      if (isset($registered_on[$hash])) {
        return;
      }
      $template->smarty->registerPlugin('function', 'jm_vendor_asset', 'jm_vendor_smarty_asset');
      $registered_on[$hash] = true;
    }
  }
}
if (!defined('JM_VENDOR_RETRY_MIN_DELAY')) {
  define('JM_VENDOR_RETRY_MIN_DELAY', 10);
}
if (!defined('JM_VENDOR_RETRY_LOCK')) {
  define('JM_VENDOR_RETRY_LOCK', 120);
}
if (!function_exists('jm_vendor_retry_verdict')) {
  function jm_vendor_retry_verdict($etat, $now) {
    if (!is_array($etat) || !isset($etat['at'], $etat['cause'])) {
      return null;
    }
    $age = (int) $now - (int) $etat['at'];
    if ($age < 0) {
      return null;
    }
    if ($etat['cause'] === 'in_progress' && $age < JM_VENDOR_RETRY_LOCK) {
      return 409;
    }
    if ($age < JM_VENDOR_RETRY_MIN_DELAY) {
      return 429;
    }
    return null;
  }
}
if (!function_exists('jm_vendor_ws_guards_available')) {
  function jm_vendor_ws_guards_available($installation = false) {
    return function_exists('jm_ws_guard_token')
      && (!$installation || function_exists('jm_ws_extension_install_denied'));
  }
}
if (!function_exists('jm_vendor_unlocked_denied')) {
  function jm_vendor_unlocked_denied() {
    if (function_exists('jm_access_enforced') && jm_access_enforced()) {
      return '';
    }
    return (function_exists('is_webmaster') && !is_webmaster()) ? 'forbidden_not_webmaster' : '';
  }
}
if (!function_exists('jm_ws_methods_vendor_retry')) {
  function jm_ws_methods_vendor_retry(array $cfg) {
    return array(
      'vendorRetry' => array(
        'description' => 'Relance l\'installation du lot d\'actifs tiers.',
        'callback'    => function ($params, &$service) {
          if (!jm_vendor_ws_guards_available(true)) {
            return new PwgError(500, 'vendor_ws_guards_missing');
          }
          $refus = jm_vendor_unlocked_denied();
          if ($refus !== '') {
            return new PwgError(403, $refus);
          }
          if ($err = jm_ws_guard_token($params)) {
            return $err;
          }
          $refus = jm_ws_extension_install_denied();
          if ($refus !== '') {
            return new PwgError(403, $refus);
          }
          if (!function_exists('jm_vendor_pins') || !function_exists('jm_vendor_revision')) {
            jm_boot_require_one('jm-vendor-pins.php', dirname(__FILE__));
          }
          if (!function_exists('jm_vendor_pins') || !function_exists('jm_vendor_revision')) {
            return new PwgError(500, 'vendor_catalog_missing');
          }
          $refus_http = jm_vendor_retry_verdict(jm_vendor_state_read(), time());
          if ($refus_http === 409) {
            return new PwgError(409, 'vendor_install_in_progress');
          }
          if ($refus_http === 429) {
            return new PwgError(429, 'vendor_retry_too_soon');
          }
          try {
            jm_vendor_ensure(dirname(__FILE__));
            jm_vendor_forget_revision();
            $frais = (bool) jm_vendor_is_fresh(jm_vendor_local_state(),
              jm_vendor_expected_revision(dirname(__FILE__)));
          } catch (Throwable $e) {
            error_log('[jm-vendor] réessai en erreur : ' . get_class($e));
            return array('success' => false, 'fresh' => false, 'cause' => 'internal');
          }
          return array(
            'success' => $frais,
            'fresh'   => $frais,
            'cause'   => $frais ? null : jm_vendor_alert_cause_code(jm_vendor_state_read()),
          );
        },
      ),
      'vendorDismiss' => array(
        'description' => 'Masque l\'alerte du lot absent pour la session.',
        'params'      => array('cause' => array('default' => '')),
        'callback'    => function ($params, &$service) {
          if (!jm_vendor_ws_guards_available()) {
            return new PwgError(500, 'vendor_ws_guards_missing');
          }
          $refus = jm_vendor_unlocked_denied();
          if ($refus !== '') {
            return new PwgError(403, $refus);
          }
          if ($err = jm_ws_guard_token($params)) {
            return $err;
          }
          if (!function_exists('jm_unslash')) {
            return new PwgError(500, 'vendor_unslash_missing');
          }
          $recue = (isset($params['cause']) && is_string($params['cause']))
            ? jm_unslash($params['cause']) : '';
          $code = jm_vendor_alert_cause_code(array('cause' => $recue));
          $pose = function_exists('pwg_set_session_var')
            && pwg_set_session_var('jm_vendor_alert_dismissed', $code) === true;
          return array('success' => $pose);
        },
      ),
    );
  }
}
