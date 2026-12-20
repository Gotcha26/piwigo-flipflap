<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
global $lang, $user;
$jm_vendor_loc = (isset($user['language']) && substr($user['language'], 0, 2) === 'fr') ? 'fr' : 'en';
$jm_vendor_str = array(
  'fr' => array(
    'jm_vendor_alert_title'        => 'Composants tiers absents ou incomplets',
    'jm_vendor_alert_body'         => 'Le lot de composants tiers utilisé par cette extension n\'est pas installé, ou n\'est pas à jour, sur ce serveur. Certains composants sont donc chargés depuis un service externe, ou indisponibles.',
    'jm_vendor_alert_versions'     => 'Le lot (version %1$s) n\'a pas pu être installé. Vous utilisez la version %2$s.',
    'jm_vendor_alert_versions_none' => 'Le lot (version %1$s) n\'a pas pu être installé. Aucune version n\'est installée sur ce serveur.',
    'jm_vendor_alert_cause_intro'  => "Cause probable\u{00A0}:",
    'jm_vendor_alert_success'      => 'Lot de composants installé.',
    'jm_vendor_alert_retry'        => 'Réessayer l\'installation',
    'jm_vendor_alert_dismiss'      => 'Masquer pour cette session',
    'jm_vendor_alert_manual'       => 'Installer le lot manuellement (procédure de la FAQ)',
    'jm_vendor_alert_cause_unreachable'    => 'Le serveur qui fournit les composants n\'a pas pu être joint depuis cette galerie.',
    'jm_vendor_alert_cause_manifest'       => 'La liste des composants reçue du serveur est illisible.',
    'jm_vendor_alert_cause_prerequisite'   => 'Une fonction PHP nécessaire (zip, curl, ou sodium pour la vérification d\'authenticité) n\'est pas activée sur ce serveur. Demandez à votre hébergeur de l\'activer.',
    'jm_vendor_alert_cause_not_writable'   => 'La galerie n\'a pas le droit d\'écrire dans son dossier local. Demandez à votre hébergeur d\'en corriger les droits.',
    'jm_vendor_alert_cause_signature'      => 'La vérification d\'intégrité des composants a échoué : ils n\'ont pas été installés.',
    'jm_vendor_alert_cause_archive'        => 'Le fichier des composants reçu du serveur a été refusé.',
    'jm_vendor_alert_cause_extraction'     => 'L\'installation du lot est restée incomplète.',
    'jm_vendor_alert_cause_missing_common' => 'Un élément de l\'extension est manquant. Mettez l\'extension à jour, puis réessayez.',
    'jm_vendor_alert_cause_server_behind'  => 'Une mise à jour du lot est attendue de la part de l\'auteur de l\'extension.',
    'jm_vendor_alert_cause_interrupted'    => 'Une installation précédente s\'est arrêtée avant la fin. Réessayez ; si le problème persiste, suivez la procédure manuelle.',
    'jm_vendor_alert_cause_in_progress'    => 'Une installation est en cours.',
    'jm_vendor_alert_cause_internal'       => 'Un incident est survenu pendant l\'installation. Réessayez ; si le problème persiste, suivez la procédure manuelle.',
    'jm_vendor_alert_cause_generic'        => 'La cause n\'est pas identifiée. Veuillez contacter le support si le problème persiste.',
    'jm_vendor_alert_error_in_progress'    => 'Une installation est déjà en cours. Patientez, puis rechargez la page.',
    'jm_vendor_alert_error_too_soon'       => 'Un essai vient d\'avoir lieu. Patientez quelques secondes avant de réessayer.',
    'jm_vendor_alert_error_install_disabled' => 'L\'installation d\'extensions est désactivée sur cette galerie. Suivez la procédure manuelle.',
    'jm_vendor_alert_error_failed'         => 'La demande n\'a pas abouti. Réessayez dans un instant.',
  ),
  'en' => array(
    'jm_vendor_alert_title'        => 'Third-party components missing or incomplete',
    'jm_vendor_alert_body'         => 'The bundle of third-party components used by this extension is not installed, or is out of date, on this server. Some components are therefore loaded from an external service, or unavailable.',
    'jm_vendor_alert_versions'     => 'The bundle (version %1$s) could not be installed. You are using version %2$s.',
    'jm_vendor_alert_versions_none' => 'The bundle (version %1$s) could not be installed. No version is installed on this server.',
    'jm_vendor_alert_cause_intro'  => 'Likely cause:',
    'jm_vendor_alert_success'      => 'Component bundle installed.',
    'jm_vendor_alert_retry'        => 'Retry the installation',
    'jm_vendor_alert_dismiss'      => 'Hide for this session',
    'jm_vendor_alert_manual'       => 'Install the bundle manually (FAQ procedure)',
    'jm_vendor_alert_cause_unreachable'    => 'The server that provides the components could not be reached from this gallery.',
    'jm_vendor_alert_cause_manifest'       => 'The list of components received from the server is unreadable.',
    'jm_vendor_alert_cause_prerequisite'   => 'A required PHP feature (zip, curl, or sodium for the authenticity check) is not enabled on this server. Ask your host to enable it.',
    'jm_vendor_alert_cause_not_writable'   => 'The gallery is not allowed to write to its local folder. Ask your host to fix its permissions.',
    'jm_vendor_alert_cause_signature'      => 'The integrity check of the components failed: they were not installed.',
    'jm_vendor_alert_cause_archive'        => 'The components file received from the server was rejected.',
    'jm_vendor_alert_cause_extraction'     => 'The installation of the bundle was left incomplete.',
    'jm_vendor_alert_cause_missing_common' => 'A part of the extension is missing. Update the extension, then try again.',
    'jm_vendor_alert_cause_server_behind'  => 'An update of the bundle is expected from the extension\'s author.',
    'jm_vendor_alert_cause_interrupted'    => 'A previous installation stopped before it finished. Try again; if the problem persists, follow the manual procedure.',
    'jm_vendor_alert_cause_in_progress'    => 'An installation is in progress.',
    'jm_vendor_alert_cause_internal'       => 'An incident occurred during the installation. Try again; if the problem persists, follow the manual procedure.',
    'jm_vendor_alert_cause_generic'        => 'The cause is not identified. Please contact support if the problem persists.',
    'jm_vendor_alert_error_in_progress'    => 'An installation is already in progress. Please wait, then reload the page.',
    'jm_vendor_alert_error_too_soon'       => 'An attempt has just been made. Please wait a few seconds before trying again.',
    'jm_vendor_alert_error_install_disabled' => 'Installing extensions is disabled on this gallery. Follow the manual procedure.',
    'jm_vendor_alert_error_failed'         => 'The request did not succeed. Please try again in a moment.',
  ),
);
foreach ($jm_vendor_str[$jm_vendor_loc] as $jm_vendor_k => $jm_vendor_v) {
  $lang[$jm_vendor_k] = $jm_vendor_v;
}
