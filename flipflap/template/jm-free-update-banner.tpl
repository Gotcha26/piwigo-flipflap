{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<div class="jm-content-col">
  
  {if $JM_FREE_UPDATE_STATE == 'site' || $JM_FREE_UPDATE_STATE == 'pem'}
  <div class="jm-banner jm-upgrade-banner jm-free-update-banner" role="status" data-jm-free-update-state="{$JM_FREE_UPDATE_STATE|escape:'html'}">
    <div class="jm-upgrade-fx" aria-hidden="true">{section name=jm_fx loop=17}<span class="jm-upgrade-arrow">&#x21D7;</span>{/section}</div>
    <span class="jm-banner-icon" aria-hidden="true">&#x21D7;</span>
  {elseif $JM_FREE_UPDATE_STATE == 'up_to_date'}
  <div class="jm-banner jm-banner--success jm-free-update-banner" role="status" data-jm-free-update-state="{$JM_FREE_UPDATE_STATE|escape:'html'}">
    <span class="jm-status-icon jm-status-icon--success" aria-hidden="true">{$JM_ICONS.success|default:'&#10003;'}</span>
  {elseif $JM_FREE_UPDATE_STATE == 'unreachable'}
  <div class="jm-banner jm-banner--warning jm-free-update-banner" role="status" data-jm-free-update-state="{$JM_FREE_UPDATE_STATE|escape:'html'}">
    <span class="jm-status-icon jm-status-icon--warning" aria-hidden="true">{$JM_ICONS.warning|default:'&#9888;'}</span>
  {else}
  <div class="jm-banner jm-banner--info jm-free-update-banner" role="status" data-jm-free-update-state="{$JM_FREE_UPDATE_STATE|escape:'html'}">
    <span class="jm-status-icon jm-status-icon--info" aria-hidden="true">{$JM_ICONS.info|default:'&#8505;'}</span>
  {/if}
    <div class="jm-banner-body">
      <strong class="jm-banner-title">{$JM_FREE_UPDATE_TITLE|escape:'html'}</strong>
      <p class="jm-banner-desc">{$JM_FREE_UPDATE_DESC|escape:'html'}</p>
      {if !empty($JM_FREE_UPDATE_NOTE)}<p class="jm-banner-desc">{$JM_FREE_UPDATE_NOTE|escape:'html'}</p>{/if}
    </div>
    <div class="jm-banner-actions">
      {if !empty($JM_FREE_UPDATE_CONFIRM_URL)}<a class="jm-btn jm-btn--primary" href="{$JM_FREE_UPDATE_CONFIRM_URL|escape:'html'}">{'jm_free_update_action_install'|@translate|escape:'html'}</a>{/if}
      {if !empty($JM_FREE_UPDATE_PEM_URL)}<a class="jm-btn jm-btn--primary" href="{$JM_FREE_UPDATE_PEM_URL|escape:'html'}">{'jm_free_update_action_pem'|@translate|escape:'html'}</a>{/if}
      {if !empty($JM_FREE_UPDATE_MANUAL_URL)}<a class="jm-btn jm-btn--primary" href="{$JM_FREE_UPDATE_MANUAL_URL|escape:'html'}" target="_blank" rel="noopener noreferrer">{'jm_free_update_action_manual'|@translate|escape:'html'}</a>{/if}
      {if !empty($JM_FREE_UPDATE_CHANGELOG_URL)}<a class="jm-btn jm-btn--secondary" href="{$JM_FREE_UPDATE_CHANGELOG_URL|escape:'html'}" target="_blank" rel="noopener noreferrer">{'jm_free_update_action_changelog'|@translate|escape:'html'}</a>{/if}
      {if !empty($JM_FREE_UPDATE_DISMISS_URL)}<a class="jm-btn jm-btn--secondary" href="{$JM_FREE_UPDATE_DISMISS_URL|escape:'html'}">{'jm_free_update_action_dismiss'|@translate|escape:'html'}</a>{/if}
    </div>
  </div>
</div>
