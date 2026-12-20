{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<div class="jm-plugin-admin" id="{$FLIPFLAP_WRAPPER_ID|escape:'html'}"{if $JM_ADMIN_THEME eq 'dark'} data-theme="dark"{/if}>
  {if isset($JM_ADMIN_SHELL_PARTIAL) && $JM_ADMIN_SHELL_PARTIAL}{include file=$JM_ADMIN_SHELL_PARTIAL}{/if}
</div>

<script>
window.FlipFlapAdmin = {
  version:  '{$FLIPFLAP_VERSION|escape:'javascript'}',
  pwgToken: '{$PWG_TOKEN|escape:'javascript'}',
  selfId:   '{$FLIPFLAP_SELF_ID|escape:'javascript'}',
  
  strings:  {$FLIPFLAP_STRINGS_JSON},
  
  helpLabels: {$FLIPFLAP_HELP_LABELS_JSON}
};
</script>
<script src="{$FLIPFLAP_ADMIN_JS}"></script>
<script src="{$FLIPFLAP_TOOLTIP_JS}"></script>


{jm_vendor_asset key="marked.min.js"}
{jm_vendor_asset key="mermaid.min.js"}

{if isset($JM_VENDOR_PAGED_POLYFILL)}<span hidden data-jm-book-paged="{$JM_VENDOR_PAGED_POLYFILL}"></span>{/if}
<script src="{$FLIPFLAP_HELP_JS}"></script>
