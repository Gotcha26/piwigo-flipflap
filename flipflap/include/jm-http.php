<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('jm_license_api_lang')) {
  function jm_license_api_lang() {
    global $user;
    return (isset($user['language']) && substr((string) $user['language'], 0, 2) === 'fr') ? 'fr' : 'en';
  }
}
if (!function_exists('jm_http_user_agent')) {
  function jm_http_user_agent() {
    $piwigo = defined('PHPWG_VERSION') ? PHPWG_VERSION : '?';
    return 'JM-Plugin-Commons (Piwigo ' . $piwigo . '; +https://pro.julien-moreau.fr)';
  }
}
if (!function_exists('jm_http_post_json')) {
  function jm_http_post_json($url, $payload, $timeout = 5) {
    if (php_sapi_name() === 'cli' && isset($GLOBALS['JM_TEST_HTTP_OVERRIDE'])) {
      return $GLOBALS['JM_TEST_HTTP_OVERRIDE'];
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POST           => true,
      CURLOPT_POSTFIELDS     => $payload,
      CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
      CURLOPT_USERAGENT      => jm_http_user_agent(),
      CURLOPT_TIMEOUT        => $timeout,
      CURLOPT_CONNECTTIMEOUT => max(2, intval($timeout / 2)),
      CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $response  = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    return ['response' => $response, 'http_code' => $http_code];
  }
}
if (!function_exists('jm_http_get')) {
  function jm_http_get($url, $timeout = 5) {
    if (php_sapi_name() === 'cli' && isset($GLOBALS['JM_TEST_HTTP_OVERRIDE'])) {
      return $GLOBALS['JM_TEST_HTTP_OVERRIDE'];
    }
    $ch = curl_init($url);
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_USERAGENT      => jm_http_user_agent(),
      CURLOPT_TIMEOUT        => $timeout,
      CURLOPT_CONNECTTIMEOUT => max(2, intval($timeout / 2)),
      CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $response  = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    return ['response' => $response, 'http_code' => $http_code];
  }
}
