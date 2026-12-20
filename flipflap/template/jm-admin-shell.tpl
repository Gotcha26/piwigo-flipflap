{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
{include file=$JM_ADMIN_SHELL_PARTIAL|replace:'jm-admin-shell.tpl':'jm-fonts.tpl'}


<noscript><style>{literal}
.jm-shell-body .jm-tab-panel { display: block; }
.jm-shell-body .jm-section-body {
  max-height: none; opacity: 1; overflow: visible; visibility: visible;
  padding: 16px; transition: none;
}
.jm-shell-body .jm-toggle,
.jm-tabs-wrap .jm-tab-btn:not(.jm-tab-link) { display: none; }
{/literal}</style></noscript>


{if isset($JM_HEADER_PARTIAL) && $JM_HEADER_PARTIAL}{include file=$JM_HEADER_PARTIAL}{/if}



{if isset($JM_SHELL_BANNER_PARTIALS)}
  {foreach from=$JM_SHELL_BANNER_PARTIALS item=jm_shell_banner}
    {if $jm_shell_banner}{include file=$jm_shell_banner}{/if}
  {/foreach}
{/if}


{if isset($JM_VENDOR_ALERT_SHOW) && $JM_VENDOR_ALERT_SHOW && isset($JM_ADMIN_SHELL_PARTIAL)}
  {assign var=jm_vendor_alert_tpl value=$JM_ADMIN_SHELL_PARTIAL|replace:'jm-admin-shell.tpl':'jm-vendor-alert.tpl'}
  {if $jm_vendor_alert_tpl|file_exists}{include file=$jm_vendor_alert_tpl}{/if}
{/if}


{if isset($JM_FREE_UPDATE_BANNER_PARTIAL) && $JM_FREE_UPDATE_BANNER_PARTIAL}{include file=$JM_FREE_UPDATE_BANNER_PARTIAL}{/if}


{if !isset($JM_FREE_UPDATE_CONFIRM) || !$JM_FREE_UPDATE_CONFIRM}
{if isset($JM_TABS_NAV_PARTIAL) && $JM_TABS_NAV_PARTIAL}{include file=$JM_TABS_NAV_PARTIAL}{/if}
{/if}



<div class="jm-shell-body jm-content-col{if isset($JM_STUB_PARTIAL) && $JM_STUB_PARTIAL && !(isset($JM_STUB_SECTION_PARTIAL) && $JM_STUB_SECTION_PARTIAL)} jm-stub-page{/if}" data-jm-icons="{$JM_ICONS_JSON|default:'{}'|escape:'html'}">
  
  {if isset($JM_SHELL_INTERSTITIAL_PARTIAL) && $JM_SHELL_INTERSTITIAL_PARTIAL}{include file=$JM_SHELL_INTERSTITIAL_PARTIAL}{/if}

  {if !isset($JM_FREE_UPDATE_CONFIRM) || !$JM_FREE_UPDATE_CONFIRM}
  
  {if isset($JM_PLUGIN_CONFLICT_NOTICES) && $JM_PLUGIN_CONFLICT_NOTICES && isset($JM_ADMIN_SHELL_PARTIAL)}
    {assign var=jm_pc_callout_tpl value=$JM_ADMIN_SHELL_PARTIAL|replace:'jm-admin-shell.tpl':'jm-plugin-conflict-callout.tpl'}
    {if $jm_pc_callout_tpl|file_exists}{include file=$jm_pc_callout_tpl}{/if}
  {/if}
  {include file=$JM_SHELL_BODY_PARTIAL}
  
  {if (!isset($JM_STUB_SECTION_INLINE) || $JM_STUB_SECTION_INLINE) && isset($JM_STUB_SECTION_PARTIAL) && $JM_STUB_SECTION_PARTIAL}{include file=$JM_STUB_SECTION_PARTIAL}{/if}
  
  
  {if (!isset($JM_HELP_SUPPORT_INLINE) || $JM_HELP_SUPPORT_INLINE) && isset($JM_HELP_SUPPORT_PARTIAL) && $JM_HELP_SUPPORT_PARTIAL}{include file=$JM_HELP_SUPPORT_PARTIAL}{/if}
  
  {/if}
</div>


{if isset($JM_FREE_UPDATE_CONFIRM) && $JM_FREE_UPDATE_CONFIRM}{assign var=JM_SHELL_SAVE_PARTIALS value=[]}{/if}
{include file=$JM_ADMIN_SHELL_PARTIAL|replace:'jm-admin-shell.tpl':'jm-savebar.tpl'}


{if isset($JM_CREDITS_PARTIAL) && $JM_CREDITS_PARTIAL}{include file=$JM_CREDITS_PARTIAL}{/if}


{if isset($JM_SHELL_MODAL_PARTIALS)}
  {foreach from=$JM_SHELL_MODAL_PARTIALS item=jm_shell_modal}
    {if $jm_shell_modal}{include file=$jm_shell_modal}{/if}
  {/foreach}
{/if}


{if isset($JM_HELP_WIP_PARTIAL) && $JM_HELP_WIP_PARTIAL}{include file=$JM_HELP_WIP_PARTIAL}{/if}


{if isset($JM_BACK_TO_TOP_LABEL) && $JM_BACK_TO_TOP_LABEL}<span hidden data-jm-back-to-top-label="{$JM_BACK_TO_TOP_LABEL|escape:'html'}"></span>{/if}
