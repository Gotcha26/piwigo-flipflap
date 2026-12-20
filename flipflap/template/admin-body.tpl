{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<section class="jm-section is-open ff-state" data-section-id="ff-state" data-jm-pinned="true"
         data-has-state="{if $FLIPFLAP_HAS_STATE}1{else}0{/if}">
  <div class="jm-section-header">
    <h3 class="jm-section-title"><span class="jm-icon">&#8634;</span>{'flipflap_section_on'|@translate}</h3>
  </div>
  <div class="jm-section-body">
  {if $FLIPFLAP_HAS_STATE}
    <div class="jm-callout jm-callout--info">
      <span class="jm-callout-icon">&#8634;</span>
      <div class="jm-callout-body">
        <p class="jm-callout-text ff-state__line">
          
          {capture assign=ff_created}<span data-jm-time="{$FLIPFLAP_CREATED_TS}" data-jm-time-tpl="{$FLIPFLAP_TIME_TPL|escape}">{$FLIPFLAP_CREATED_ON}</span>{/capture}
          {'flipflap_state_since'|@translate|@sprintf:$ff_created}
          {if $FLIPFLAP_UPDATED_ON}
            {capture assign=ff_updated}<span data-jm-time="{$FLIPFLAP_UPDATED_TS}" data-jm-time-tpl="{$FLIPFLAP_TIME_TPL|escape}">{$FLIPFLAP_UPDATED_ON}</span>{/capture}
            <span class="ff-state__updated">({'flipflap_state_updated'|@translate|@sprintf:$ff_updated})</span>
          {/if}
        </p>
        
        <p class="jm-callout-text ff-state__count">{$FLIPFLAP_STATE_COUNT_TEXT}</p>
      </div>
    </div>
    
    <div class="ff-actions ff-actions--top">
      <button type="button" class="jm-btn ff-btn--primary jm-btn--icon-undo" data-action="restore">{'flipflap_restore'|@translate}</button>
      <button type="button" class="jm-btn jm-btn--secondary jm-btn--icon-eraser" data-action="forget">{'flipflap_forget'|@translate}</button>
    </div>
    
    <div class="ff-grid ff-state__list">
      {foreach from=$FLIPFLAP_STATE.plugins item=entry}
        <div class="ff-card ff-card--static{if !empty($entry.frozen)} ff-card--frozen{/if}" data-plugin-id="{$entry.id|escape}">
          <span class="ff-card__name">{$entry.name|escape}</span>
          <span class="ff-version">{$entry.version|escape}</span>
          {if !empty($entry.frozen)}<span class="ff-card__note ff-card__note--frozen">{'flipflap_frozen_note'|@translate}</span>{/if}
          <button type="button" class="jm-btn ff-btn--freeze{if !empty($entry.frozen)} is-active{/if}" data-action="freeze-toggle" data-frozen="{if !empty($entry.frozen)}1{else}0{/if}">{if !empty($entry.frozen)}{'flipflap_unfreeze'|@translate}{else}{'flipflap_freeze'|@translate}{/if}</button>
        </div>
      {/foreach}
    </div>
    <div class="ff-actions">
      <button type="button" class="jm-btn ff-btn--primary jm-btn--icon-undo" data-action="restore">{'flipflap_restore'|@translate}</button>
      <button type="button" class="jm-btn jm-btn--secondary jm-btn--icon-eraser" data-action="forget">{'flipflap_forget'|@translate}</button>
    </div>
  {else}
    <div class="jm-callout jm-callout--neutral">
      <span class="jm-callout-icon">&#8634;</span>
      <div class="jm-callout-body">
        <p class="jm-callout-text">{'flipflap_no_state'|@translate}</p>
      </div>
    </div>
  {/if}
  </div>
</section>


<section class="jm-section is-open ff-off" data-section-id="ff-off" data-jm-pinned="true">
  <div class="jm-section-header">
    <h3 class="jm-section-title"><span class="jm-icon">&#9211;</span>{'flipflap_section_off'|@translate}</h3>
  </div>
  <div class="jm-section-body">
  
  <div class="ff-actions ff-actions--top">
    <button type="button" class="jm-btn jm-btn--action jm-btn--icon-x" data-action="deactivate-selection">{'flipflap_deactivate_sel'|@translate}</button>
    <button type="button" class="jm-btn ff-btn--danger jm-btn--icon-x" data-action="deactivate-all">{'flipflap_deactivate_all'|@translate}</button>
  </div>
  <div class="ff-grid">
    {foreach from=$FLIPFLAP_CANDIDATES item=plugin}
      {if $plugin.is_self}
        
        <div class="ff-card ff-card--locked">
          <span class="ff-card__dot"></span>
          <span class="ff-card__name">{$plugin.name|escape}</span>
          <span class="ff-version">{$plugin.version|escape}</span>
          <p class="ff-card__note">{'flipflap_self_locked'|@translate}</p>
        </div>
      {else}
        <label class="ff-card">
          <input type="checkbox" class="ff-card__input ff-candidate__box"
                 value="{$plugin.id|escape}" checked>
          <span class="ff-card__dot"></span>
          <span class="ff-card__name">{$plugin.name|escape}</span>
          <span class="ff-version">{$plugin.version|escape}</span>
        </label>
      {/if}
    {/foreach}
  </div>
  <div class="ff-actions">
    <button type="button" class="jm-btn jm-btn--action jm-btn--icon-x" data-action="deactivate-selection">{'flipflap_deactivate_sel'|@translate}</button>
    <button type="button" class="jm-btn ff-btn--danger jm-btn--icon-x" data-action="deactivate-all">{'flipflap_deactivate_all'|@translate}</button>
  </div>
  </div>
</section>



<section class="ff-run" id="ffRun" hidden>
  <p class="ff-run__progress">
    <span class="jm-spinner ff-run__spinner" id="ffSpinner"></span>
    <span id="ffProgress"></span>
  </p>
  <div class="ff-run__report" id="ffReport"></div>
</section>


{if isset($JM_MAINTENANCE_PARTIAL)}{include file=$JM_MAINTENANCE_PARTIAL}{/if}
