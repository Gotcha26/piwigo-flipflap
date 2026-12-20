{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
{if isset($JM_VENDOR_ALERT_SHOW) && $JM_VENDOR_ALERT_SHOW}
<div class="jm-content-col" data-jm-vendor-alert data-cause="{$JM_VENDOR_ALERT_CAUSE_CODE|escape:'html'}">
  <div class="jm-banner jm-banner--info jm-vendor-alert" role="status">
    <span class="jm-status-icon jm-status-icon--info" aria-hidden="true">{$JM_VENDOR_ALERT_ICON|default:'&#8505;'}</span>
    <div class="jm-banner-body">
      <strong class="jm-banner-title">{$JM_VENDOR_ALERT_TITLE|escape:'html'}</strong>
      <p class="jm-banner-desc">{$JM_VENDOR_ALERT_BODY|escape:'html'}</p>
      <p class="jm-banner-desc jm-vendor-alert-cause"><span class="jm-vendor-alert-cause-intro">{'jm_vendor_alert_cause_intro'|@translate|escape:'html'}</span>{if isset($JM_VENDOR_ALERT_VERSIONS) && $JM_VENDOR_ALERT_VERSIONS} <span data-jm-vendor-versions>{$JM_VENDOR_ALERT_VERSIONS|escape:'html'}</span>{/if} <span data-jm-vendor-cause>{$JM_VENDOR_ALERT_CAUSE|escape:'html'}</span></p>
      <p class="jm-banner-desc jm-vendor-alert-error" hidden data-jm-vendor-error></p>
    </div>
    <div class="jm-banner-actions jm-vendor-alert-actions">
      {capture name=jm_vendor_manual}{if isset($JM_VENDOR_ALERT_MANUAL_URL) && $JM_VENDOR_ALERT_MANUAL_URL}<a class="jm-vendor-alert-manual" data-jm-vendor-manual href="{$JM_VENDOR_ALERT_MANUAL_URL|escape:'html'}" target="_blank" rel="noopener noreferrer">{'jm_vendor_alert_manual'|@translate|escape:'html'}</a>{/if}{/capture}
      {if isset($JM_VENDOR_ALERT_MANUAL_FIRST) && $JM_VENDOR_ALERT_MANUAL_FIRST}{$smarty.capture.jm_vendor_manual nofilter}{/if}
      <button type="button" class="jm-btn jm-btn--primary" data-action="jm-vendor-retry">{'jm_vendor_alert_retry'|@translate|escape:'html'}</button>
      {if !isset($JM_VENDOR_ALERT_MANUAL_FIRST) || !$JM_VENDOR_ALERT_MANUAL_FIRST}{$smarty.capture.jm_vendor_manual nofilter}{/if}
      <button type="button" class="jm-btn jm-btn--secondary" data-action="jm-vendor-dismiss">{'jm_vendor_alert_dismiss'|@translate|escape:'html'}</button>
    </div>
    
    <div hidden data-jm-vendor-labels>
      {foreach from=['unreachable', 'manifest', 'prerequisite', 'not_writable', 'signature', 'archive', 'extraction', 'missing_common', 'server_behind', 'interrupted', 'internal', 'in_progress', 'generic'] item=jm_vendor_code}
      <span data-jm-vendor-label="{$jm_vendor_code}">{('jm_vendor_alert_cause_'|cat:$jm_vendor_code)|@translate|escape:'html'}</span>
      {/foreach}
      {foreach from=['in_progress', 'too_soon', 'install_disabled', 'failed'] item=jm_vendor_err}
      <span data-jm-vendor-label="error_{$jm_vendor_err}">{('jm_vendor_alert_error_'|cat:$jm_vendor_err)|@translate|escape:'html'}</span>
      {/foreach}
      <span data-jm-vendor-label="success">{'jm_vendor_alert_success'|@translate|escape:'html'}</span>
    </div>
  </div>
</div>
{/if}
