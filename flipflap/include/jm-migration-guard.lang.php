<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
global $lang, $user;
$jm_migration_guard_loc = (isset($user['language']) && substr((string) $user['language'], 0, 2) === 'fr') ? 'fr' : 'en';
$jm_migration_guard_cat = array(
  'fr' => array(
    'jm_migration_pending_link'   => 'Procédure de résolution',
    'jm_migration_pending_banner' => '⚠️ Migration de configuration en retard (schéma en base v%1$d < code v%2$d), non résorbée automatiquement. Tu peux réactiver le plugin %3$s (%4$s → Désactiver puis Activer) pour retenter le rattrapage ; si le bandeau persiste, consulte l\'error_log du serveur pour en identifier la cause.',
  ),
  'en' => array(
    'jm_migration_pending_link'   => 'Resolution procedure',
    'jm_migration_pending_banner' => '⚠️ Configuration migration is late (DB schema v%1$d < code v%2$d) and wasn\'t resolved automatically. You can reactivate the %3$s plugin (%4$s → Deactivate then Activate) to retry the catch-up; if the banner persists, check the server\'s error_log to find the cause.',
  ),
);
foreach ($jm_migration_guard_cat[$jm_migration_guard_loc] as $jm_migration_guard_k => $jm_migration_guard_v) {
  $lang[$jm_migration_guard_k] = $jm_migration_guard_v;
}
unset($jm_migration_guard_cat, $jm_migration_guard_loc, $jm_migration_guard_k, $jm_migration_guard_v);
