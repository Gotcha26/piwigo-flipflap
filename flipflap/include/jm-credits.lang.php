<?php
/* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) */
if (!defined('PHPWG_ROOT_PATH')) { die('Hacking attempt!'); }
global $lang, $user;
$jm_credits_loc = (isset($user['language']) && substr($user['language'], 0, 2) === 'fr') ? 'fr' : 'en';
$jm_credits_cat = array(
  'fr' => array(
    'jm_credits_label'            => 'Crédits : Gotcha',
    'jm_savebar_save_btn'         => 'Enregistrer',
    'jm_savebar_reset_btn'        => 'Réinitialiser',
    'jm_savebar_reset_confirm'    => "Réinitialiser les réglages de ce plugin à leurs valeurs par défaut ?\n"
                                    . 'Votre contenu personnel (ex. CSS personnalisé) et les modules complémentaires ne sont pas concernés.',
    'jm_savebar_reset_confirm_theme' => "Réinitialiser les réglages de ce thème à leurs valeurs par défaut ?\n"
                                    . 'Votre contenu personnel (ex. CSS personnalisé) et les modules complémentaires ne sont pas concernés.',
    'jm_credits_kind_plugin'      => 'Plugin Piwigo',
    'jm_credits_kind_theme'       => 'Thème Piwigo',
    'jm_credits_notes_title'      => 'Notes',
    'jm_credits_author_title'     => 'Auteur',
    'jm_credits_author_name'      => 'Gotcha (Julien Moreau)',
    'jm_credits_cover_version'    => 'Version %s',
    'jm_credits_cover_official'   => 'Page officielle',
    'jm_credits_cover_pem'        => 'Piwigo',
    'jm_credits_cover_github'     => 'GitHub',
    'jm_credits_site_link'        => 'Consultez la page officielle de %s',
    'jm_credits_upstream_line'    => 'Fork de %s, créé par %s',
    'jm_credits_repo_link'        => 'Dépôt %s',
    'jm_credits_repo_word'        => 'public',
    'jm_credits_tech_title'       => 'Technologies',
    'jm_credits_license_title'    => 'Licence',
    'jm_credits_license_text'     => 'Distribué sous licence GPL v2 ou ultérieure.',
    'jm_credits_copyright'        => 'Copyright © %s Julien Moreau (Gotcha).',
    'jm_credits_no_warranty'      => 'Ce programme est fourni sans aucune garantie.',
    'jm_credits_redistribute'     => 'Vous pouvez le redistribuer et le modifier selon les termes de la licence ci-dessous.',
    'jm_credits_components_title' => 'Composants tiers',
    'jm_credits_col_component'    => 'Composant',
    'jm_credits_col_author'       => 'Auteur',
    'jm_credits_col_license'      => 'Licence',
    'jm_credits_thanks_title'     => 'Remerciements',
    'jm_credits_thanks'           => 'Claude — Anthropic',
    'jm_credits_footer'           => "Développé avec ❤️ en France 🇫🇷 dans le sud de la Drôme provençale, baigné par le soleil et décoiffé par le Mistral, entre champs de lavandes, cigales et parfum de nougat.",
    'jm_credits_build_label'      => 'build',
    'jm_savebar_hint_gated'       => "Licence Pro inactive : les réglages Pro ne sont plus affichés. Les réglages restants s'enregistrent normalement.",
  ),
  'en' => array(
    'jm_credits_label'            => 'Credits: Gotcha',
    'jm_savebar_save_btn'         => 'Save',
    'jm_savebar_reset_btn'        => 'Reset',
    'jm_savebar_reset_confirm'    => "Reset this plugin's settings to their default values?\n"
                                    . 'Your personal content (e.g. custom CSS) and any additional modules are not affected.',
    'jm_savebar_reset_confirm_theme' => "Reset this theme's settings to their default values?\n"
                                    . 'Your personal content (e.g. custom CSS) and any additional modules are not affected.',
    'jm_credits_kind_plugin'      => 'Piwigo Plugin',
    'jm_credits_kind_theme'       => 'Piwigo Theme',
    'jm_credits_notes_title'      => 'Notes',
    'jm_credits_author_title'     => 'Author',
    'jm_credits_author_name'      => 'Gotcha (Julien Moreau)',
    'jm_credits_cover_version'    => 'Version %s',
    'jm_credits_cover_official'   => 'Official page',
    'jm_credits_cover_pem'        => 'Piwigo',
    'jm_credits_cover_github'     => 'GitHub',
    'jm_credits_site_link'        => 'Visit the official %s page',
    'jm_credits_upstream_line'    => 'Fork of %s, created by %s',
    'jm_credits_repo_link'        => 'Public %s',
    'jm_credits_repo_word'        => 'repository',
    'jm_credits_tech_title'       => 'Technologies',
    'jm_credits_license_title'    => 'License',
    'jm_credits_license_text'     => 'Distributed under the GPL v2 license or later.',
    'jm_credits_copyright'        => 'Copyright © %s Julien Moreau (Gotcha).',
    'jm_credits_no_warranty'      => 'This program comes with absolutely no warranty.',
    'jm_credits_redistribute'     => 'You may redistribute and modify it under the terms of the license below.',
    'jm_credits_components_title' => 'Third-party components',
    'jm_credits_col_component'    => 'Component',
    'jm_credits_col_author'       => 'Author',
    'jm_credits_col_license'      => 'License',
    'jm_credits_thanks_title'     => 'Thanks',
    'jm_credits_thanks'           => 'Claude — Anthropic',
    'jm_credits_footer'           => "Made with ❤️ in France 🇫🇷 in the south of Drôme Provençale, bathed in sunshine and blown by the Mistral, among lavender fields, cicadas and the scent of nougat.",
    'jm_credits_build_label'      => 'build',
    'jm_savebar_hint_gated'       => 'Pro licence inactive: Pro settings are no longer shown. The remaining settings save normally.',
  ),
);
foreach ($jm_credits_cat[$jm_credits_loc] as $jm_credits_k => $jm_credits_v) {
  $lang[$jm_credits_k] = $jm_credits_v;
}
unset($jm_credits_cat, $jm_credits_loc, $jm_credits_k, $jm_credits_v);
