{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<div class="jm-section" data-section-id="sec-maintenance" data-tpl="jm-maintenance"{if isset($JM_MAINTENANCE_ACCORDION_GROUP) && $JM_MAINTENANCE_ACCORDION_GROUP} data-accordion-group="{$JM_MAINTENANCE_ACCORDION_GROUP}"{/if}>
  {if isset($JM_SECTION_HEADER_PARTIAL)}{include file=$JM_SECTION_HEADER_PARTIAL
    title=$JM_MAINTENANCE_LABEL icon_glyph='&#9881;&#65038;' expanded=false}{/if}
  <div class="jm-section-body">
    {foreach $JM_MAINTENANCE_GROUPS as $group}
      <h4 class="jm-debug-subtitle">{$group.subtitle}</h4>
      {foreach $group.bricks as $brick}
        {include file=$brick.partial}
      {/foreach}
    {/foreach}
  </div>
</div>
