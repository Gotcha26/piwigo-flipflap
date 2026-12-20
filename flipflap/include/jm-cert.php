<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) die('Hacking attempt!');
if (!function_exists('jm_cert_site_key')) {
  function jm_cert_site_key($secret_key, $salt) {
    return hash('sha256', $secret_key . '_' . $salt);
  }
}
if (!function_exists('jm_cert_mac')) {
  function jm_cert_mac($cert_json, $secret_key, $salt) {
    return hash_hmac('sha256', $cert_json, jm_cert_site_key($secret_key, $salt));
  }
}
if (!function_exists('jm_cert_verify')) {
  function jm_cert_verify($cert_json, $stored_mac, $secret_key, $salt) {
    if (empty($cert_json) || empty($stored_mac) || empty($secret_key)) return false;
    return hash_equals(jm_cert_mac($cert_json, $secret_key, $salt), (string) $stored_mac);
  }
}
if (!function_exists('jm_cert_keyring')) {
  function jm_cert_keyring() {
    return array(
      'k1' => 'EfFMiWC9LIrsY0wAhoRJYqJ85YxLtoPsi+0cU4Zb9bc=',
    );
  }
}
if (!function_exists('jm_cert_signature_supported')) {
  function jm_cert_signature_supported() {
    return function_exists('sodium_crypto_sign_verify_detached');
  }
}
if (!function_exists('jm_cert_signing_payload')) {
  function jm_cert_signing_payload($cert) {
    if (is_string($cert)) $cert = json_decode($cert, true);
    if (!is_array($cert)) return null;
    $fields = array('key', 'domain', 'plan', 'lid', 'valid_until', 'issued_at', 'zip_sha256', 'kid', 'downgrade');
    $parts  = array();
    foreach ($fields as $f) {
      if (!isset($cert[$f]) || $cert[$f] === '') return null;
      if (is_array($cert[$f]) || is_object($cert[$f])) return null;
      $parts[] = (string) $cert[$f];
    }
    return implode('|', $parts);
  }
}
if (!function_exists('jm_cert_verify_signature')) {
  function jm_cert_verify_signature($cert, $keyring) {
    if (!jm_cert_signature_supported()) return false;
    if (!is_array($keyring) || empty($keyring)) return false;
    if (is_string($cert)) $cert = json_decode($cert, true);
    if (!is_array($cert)) return false;
    if (empty($cert['sig_ed']) || !is_string($cert['sig_ed'])) return false;
    $kid = isset($cert['kid']) ? (string) $cert['kid'] : '';
    if ($kid === '' || !isset($keyring[$kid]) || !is_string($keyring[$kid])) return false;
    $pk = base64_decode($keyring[$kid], true);
    if ($pk === false || strlen($pk) !== 32) return false;
    $sig = base64_decode($cert['sig_ed'], true);
    if ($sig === false || strlen($sig) !== 64) return false;
    $payload = jm_cert_signing_payload($cert);
    if ($payload === null) return false;
    try {
      return sodium_crypto_sign_verify_detached($sig, $payload, $pk) === true;
    } catch (Throwable $e) {
      error_log('[jm-cert] verification de signature impossible : ' . $e->getMessage());
      return false;
    }
  }
}
if (!function_exists('jm_cert_signature_verdict')) {
  function jm_cert_signature_verdict($cert) {
    if (!jm_cert_signature_supported()) return 'unsupported';
    return jm_cert_verify_signature($cert, jm_cert_keyring()) ? 'ok' : 'invalid';
  }
}
