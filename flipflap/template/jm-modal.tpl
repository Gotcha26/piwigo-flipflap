{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<div class="jm-modal-overlay" {if !isset($JM_MODAL_HIDDEN) || $JM_MODAL_HIDDEN}hidden{/if} {$JM_MODAL_MARKER_ATTR} data-action="{$JM_MODAL_ACTION_PREFIX}-close-overlay">
  <div class="jm-modal-box{if isset($JM_MODAL_BOX_CLASS) && $JM_MODAL_BOX_CLASS} {$JM_MODAL_BOX_CLASS}{/if}">
    <button type="button" class="jm-modal-close" data-action="{$JM_MODAL_ACTION_PREFIX}-close">&#10005;</button>
    <div class="jm-modal-content">
      {include file=$JM_MODAL_CONTENT_PARTIAL}
    </div>
  </div>
</div>
