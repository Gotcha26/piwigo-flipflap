{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<div class="jm-section-header">
  <h3 class="jm-section-title">
    <span class="{$icon_class|default:'jm-icon'}">{$icon_glyph|default:''}</span>
    {$title}
  </h3>{if isset($actions_partial) && $actions_partial}<div class="jm-section-actions">{include file=$actions_partial}</div>{/if}
  <button type="button" class="jm-toggle" aria-expanded="{if $expanded|default:false}true{else}false{/if}">
    <span class="jm-chevron"></span>
  </button>
</div>
