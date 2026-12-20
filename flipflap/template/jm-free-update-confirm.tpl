{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<div class="jm-section is-open" data-jm-free-update-confirm data-ws-method="{$JM_FREE_UPDATE_WS_METHOD|escape:'html'}" data-ws-url="{$JM_FREE_UPDATE_WS_URL|escape:'html'}" data-pwg-token="{$JM_FREE_UPDATE_TOKEN|escape:'html'}" data-success-url="{$JM_FREE_UPDATE_CANCEL_URL|escape:'html'}">
  <div class="jm-section-header">
    <h3 class="jm-section-title">
      <span class="icon-download"></span> {'jm_free_update_confirm_title'|@translate|escape:'html'}
    </h3>
  </div>
  <div class="jm-section-body">
    <p>{'jm_free_update_confirm_intro'|@translate|escape:'html'}</p>

    <table class="jm-debug-table">
      <tr>
        <td>{'jm_free_update_confirm_extension'|@translate|escape:'html'}</td>
        <td><strong>{$JM_FREE_UPDATE_NAME|escape:'html'}</strong></td>
      </tr>
      <tr>
        <td>{'jm_free_update_confirm_current'|@translate|escape:'html'}</td>
        <td><span class="jm-debug-badge jm-debug-badge--warn">{$JM_FREE_UPDATE_CURRENT|escape:'html'}</span></td>
      </tr>
      <tr>
        <td>{'jm_free_update_confirm_new'|@translate|escape:'html'}</td>
        <td><span class="jm-debug-badge jm-debug-badge--success">{$JM_FREE_UPDATE_VERSION|escape:'html'}</span></td>
      </tr>
      <tr>
        <td>{'jm_free_update_confirm_source'|@translate|escape:'html'}</td>
        <td><code>{$JM_FREE_UPDATE_SOURCE|escape:'html'}</code></td>
      </tr>
    </table>

    <div class="jm-actions">
      <button type="button" class="jm-btn jm-btn--primary" data-action="jm-free-update-install">{'jm_free_update_confirm_button'|@translate|escape:'html'}</button>
      {if !empty($JM_FREE_UPDATE_MANUAL_URL)}<a class="jm-btn jm-btn--secondary" href="{$JM_FREE_UPDATE_MANUAL_URL|escape:'html'}" target="_blank" rel="noopener noreferrer">{'jm_free_update_action_manual'|@translate|escape:'html'}</a>{/if}
      <a class="jm-btn jm-btn--secondary" href="{$JM_FREE_UPDATE_CANCEL_URL|escape:'html'}">{'jm_free_update_confirm_cancel'|@translate|escape:'html'}</a>
    </div>

    <div hidden>
      <span data-jm-free-update-label="installing">{'jm_free_update_confirm_installing'|@translate|escape:'html'}</span>
      <span data-jm-free-update-label="success">{'jm_free_update_confirm_success'|@translate|escape:'html'}</span>
      {foreach from=['generic', 'forbidden_not_webmaster', 'extensions_install_disabled', 'edition_excluded', 'edition_unknown', 'signature_unsupported', 'manifest_unavailable', 'version_not_newer', 'hash_mismatch', 'version_mismatch', 'version_read_failed', 'archive_not_free', 'archive_name_mismatch', 'commons_missing', 'download_host_mismatch', 'download_too_large', 'download_failed', 'download_http_429', 'invalid_zip', 'tmp_write_failed', 'no_curl', 'no_zip', 'no_write', 'zip_open_failed', 'zip_entry_rejected', 'zip_extract_failed', 'staging_invalid', 'copy_failed', 'rename_failed', 'target_not_writable', 'disk_space_insufficient'] item=jm_free_update_code}
      <span data-jm-free-update-label="{$jm_free_update_code}">{('jm_free_update_error_'|cat:$jm_free_update_code)|@translate|escape:'html'}</span>
      {/foreach}
    </div>
  </div>
</div>
