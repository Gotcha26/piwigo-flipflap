<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!defined('JM_SELFUPDATE_MAX_ZIP_ENTRIES')) {
  define('JM_SELFUPDATE_MAX_ZIP_ENTRIES', 5000);
}
if (!defined('JM_SELFUPDATE_MAX_UNCOMPRESSED_BYTES')) {
  define('JM_SELFUPDATE_MAX_UNCOMPRESSED_BYTES', 256 * 1024 * 1024);
}
if (!defined('JM_SELFUPDATE_MAX_ENTRY_NAME_LEN')) {
  define('JM_SELFUPDATE_MAX_ENTRY_NAME_LEN', 512);
}
if (!function_exists('jm_selfupdate_tmp_suffix')) {
  function jm_selfupdate_tmp_suffix() {
    if (function_exists('random_bytes')) {
      try {
        return bin2hex(random_bytes(8));
      } catch (Throwable $e) {
      }
    }
    return str_replace('.', '', uniqid('', true));
  }
}
if (!function_exists('jm_selfupdate_verify_zip_hash')) {
  function jm_selfupdate_verify_zip_hash($file_path, $expected) {
    if (!is_string($expected) || strlen($expected) !== 64) {
      return false;
    }
    if (!preg_match('/^[a-f0-9]{64}$/', $expected)) {
      return false;
    }
    if (!file_exists($file_path)) {
      return false;
    }
    $actual = hash_file('sha256', $file_path);
    return hash_equals($expected, $actual);
  }
}
if (!function_exists('jm_selfupdate_check_prerequisites')) {
  function jm_selfupdate_check_prerequisites($plugin_dir) {
    if (!function_exists('curl_init')) {
      return ['ok' => false, 'error' => 'no_curl'];
    }
    if (!class_exists('ZipArchive')) {
      return ['ok' => false, 'error' => 'no_zip'];
    }
    if (!is_writable($plugin_dir)) {
      return ['ok' => false, 'error' => 'no_write'];
    }
    return ['ok' => true, 'error' => null];
  }
}
if (!function_exists('jm_download_transport')) {
  function jm_download_transport($url, $fp, $max_bytes, $timeout) {
    if (php_sapi_name() === 'cli' && isset($GLOBALS['JM_TEST_SELFUPDATE_TRANSPORT'])) {
      $r = call_user_func($GLOBALS['JM_TEST_SELFUPDATE_TRANSPORT'], $url, $fp, $max_bytes, $timeout);
      return array_merge(array(
        'exec_ok'       => true,
        'errno'         => 0,
        'http_code'     => 200,
        'effective_url' => $url,
      ), is_array($r) ? $r : array());
    }
    $ch = curl_init($url);
    $opts = [
      CURLOPT_FILE           => $fp,
      CURLOPT_USERAGENT      => function_exists('jm_http_user_agent')
        ? jm_http_user_agent()
        : 'JM-Plugin-Commons (Piwigo ' . (defined('PHPWG_VERSION') ? PHPWG_VERSION : '?') . '; +https://pro.julien-moreau.fr)',
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_MAXREDIRS      => 3,
      CURLOPT_TIMEOUT        => $timeout,
      CURLOPT_CONNECTTIMEOUT => 10,
      CURLOPT_SSL_VERIFYPEER => true,
      CURLOPT_SSL_VERIFYHOST => 2,
      CURLOPT_MAXFILESIZE    => $max_bytes,
      CURLOPT_NOPROGRESS     => false,
      CURLOPT_PROGRESSFUNCTION => function ($ch, $dltotal, $dlnow, $ultotal, $ulnow) use ($max_bytes) {
        return ($dltotal > $max_bytes || $dlnow > $max_bytes) ? 1 : 0;
      },
    ];
    if (defined('CURLOPT_PROTOCOLS_STR')) {
      $opts[CURLOPT_PROTOCOLS_STR]       = 'https';
      $opts[CURLOPT_REDIR_PROTOCOLS_STR] = 'https';
    } elseif (defined('CURLPROTO_HTTPS')) {
      $opts[CURLOPT_PROTOCOLS]       = CURLPROTO_HTTPS;
      $opts[CURLOPT_REDIR_PROTOCOLS] = CURLPROTO_HTTPS;
    }
    curl_setopt_array($ch, $opts);
    $exec_ok       = curl_exec($ch);
    $errno         = curl_errno($ch);
    $http_code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $effective_url = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    if (PHP_VERSION_ID < 80000) {
      curl_close($ch);
    }
    return array(
      'exec_ok'       => ($exec_ok !== false),
      'errno'         => $errno,
      'http_code'     => $http_code,
      'effective_url' => $effective_url,
    );
  }
}
if (!function_exists('jm_download_fetch')) {
  function jm_download_fetch($url, $dest, $max_bytes, $expected_host = null, $timeout = 120) {
    $fp = @fopen($dest, 'xb');
    if (!$fp) {
      return ['ok' => false, 'error' => 'tmp_write_failed'];
    }
    @chmod($dest, 0600);
    $t = jm_download_transport($url, $fp, $max_bytes, $timeout);
    fclose($fp);
    if ($t['exec_ok'] === false || $t['errno'] !== 0) {
      $too_large = (defined('CURLE_ABORTED_BY_CALLBACK') && $t['errno'] === CURLE_ABORTED_BY_CALLBACK)
                || (defined('CURLE_FILESIZE_EXCEEDED')   && $t['errno'] === CURLE_FILESIZE_EXCEEDED);
      @unlink($dest);
      return ['ok' => false, 'error' => $too_large ? 'download_too_large' : 'download_failed'];
    }
    if ($t['http_code'] !== 200) {
      @unlink($dest);
      return ['ok' => false, 'error' => 'download_http_' . $t['http_code']];
    }
    if (is_string($expected_host) && $expected_host !== '') {
      $actual = is_string($t['effective_url']) ? parse_url($t['effective_url'], PHP_URL_HOST) : null;
      if (!is_string($actual) || strcasecmp($actual, $expected_host) !== 0) {
        @unlink($dest);
        error_log('[jm-selfupdate] hote final inattendu apres redirection — telechargement refuse');
        return ['ok' => false, 'error' => 'download_host_mismatch'];
      }
    }
    $fh    = @fopen($dest, 'rb');
    $magic = $fh ? fread($fh, 4) : '';
    if ($fh) {
      fclose($fh);
    }
    if (substr($magic, 0, 4) !== "PK") {
      @unlink($dest);
      return ['ok' => false, 'error' => 'invalid_zip'];
    }
    return ['ok' => true, 'error' => null];
  }
}
if (!function_exists('jm_selfupdate_zip_entries_safe')) {
  function jm_selfupdate_zip_entries_safe($zip) {
    $count = $zip->numFiles;
    if (!is_int($count) || $count < 0) {
      error_log('[jm-selfupdate] archive refusee : inventaire illisible');
      return false;
    }
    if ($count > JM_SELFUPDATE_MAX_ZIP_ENTRIES) {
      error_log('[jm-selfupdate] archive refusee : ' . $count . ' entrees (plafond '
              . JM_SELFUPDATE_MAX_ZIP_ENTRIES . ')');
      return false;
    }
    $total = 0;
    for ($i = 0; $i < $count; $i++) {
      $name = $zip->getNameIndex($i);
      if (!is_string($name) || $name === '') {
        error_log('[jm-selfupdate] archive refusee : entree #' . $i . ' sans nom exploitable');
        return false;
      }
      if (strlen($name) > JM_SELFUPDATE_MAX_ENTRY_NAME_LEN) {
        error_log('[jm-selfupdate] archive refusee : nom d\'entree trop long (#' . $i . ')');
        return false;
      }
      if (strpos($name, "\0") !== false) {
        error_log('[jm-selfupdate] archive refusee : octet nul dans un nom d\'entree (#' . $i . ')');
        return false;
      }
      if ($name[0] === '/' || $name[0] === '\\' || (isset($name[1]) && $name[1] === ':')) {
        error_log('[jm-selfupdate] archive refusee : chemin absolu (#' . $i . ')');
        return false;
      }
      foreach (preg_split('#[/\\\\]#', $name) as $segment) {
        if ($segment === '..') {
          error_log('[jm-selfupdate] archive refusee : traversee de chemin (#' . $i . ')');
          return false;
        }
      }
      $stat = $zip->statIndex($i);
      if (!is_array($stat)) {
        error_log('[jm-selfupdate] archive refusee : statIndex illisible (#' . $i . ')');
        return false;
      }
      $total += isset($stat['size']) ? (int) $stat['size'] : 0;
      if ($total > JM_SELFUPDATE_MAX_UNCOMPRESSED_BYTES) {
        error_log('[jm-selfupdate] archive refusee : taille decompressee au-dela du plafond');
        return false;
      }
    }
    return true;
  }
}
if (!function_exists('jm_selfupdate_transport')) {
  function jm_selfupdate_transport($url, $fp, $max_bytes, $timeout) {
    return jm_download_transport($url, $fp, $max_bytes, $timeout);
  }
}
if (!function_exists('jm_selfupdate_fetch_hardened')) {
  function jm_selfupdate_fetch_hardened($url, $dest, $max_bytes, $expected_host = null, $timeout = 120) {
    return jm_download_fetch($url, $dest, $max_bytes, $expected_host, $timeout);
  }
}
