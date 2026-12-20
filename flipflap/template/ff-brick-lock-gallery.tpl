{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<div class="jm-field jm-field--row">
  <div class="jm-field-label-col">
    <label class="jm-field-label" for="ff-lock-gallery">
      {$FF_LOCK_LABEL}
      <span class="jm-tooltip-wrap">
        <button type="button" class="jm-tooltip-btn">i</button>
        <span class="jm-tooltip-text">{$FF_LOCK_TIP}</span>
      </span>
    </label>
    <span class="jm-field-desc">{$FF_LOCK_DESC}</span>
  </div>
  <div class="jm-field-controls">
    <label class="jm-switch">
      <input type="checkbox" id="ff-lock-gallery" data-action="gallery-lock"
             {if $FF_LOCK_IS_ON}checked="checked"{/if}>
      <span class="jm-switch-track"></span>
    </label>
    
    {if isset($JM_STATE_CALLOUT_PARTIAL)}
      {if $FF_LOCK_IS_ON}{assign var=ff_state_level value='warning'}{assign var=ff_state_text value=$FF_LOCK_STATE_ON}
      {else}{assign var=ff_state_level value='neutral'}{assign var=ff_state_text value=$FF_LOCK_STATE_OFF}{/if}
      {include file=$JM_STATE_CALLOUT_PARTIAL id='ffLockState' level=$ff_state_level text=$ff_state_text}
    {/if}
  </div>
</div>


<div class="jm-field jm-field--row">
  <div class="jm-field-label-col">
    <label class="jm-field-label" for="ff-safe-mode">
      {$FF_SAFE_LABEL}
      <span class="jm-tooltip-wrap">
        <button type="button" class="jm-tooltip-btn">i</button>
        <span class="jm-tooltip-text">{$FF_SAFE_TIP}</span>
      </span>
    </label>
    <span class="jm-field-desc">{$FF_SAFE_DESC}</span>
    
    {if !$FF_SAFE_SUPPORTED}
      <span class="jm-field-note"><span class="jm-field-note-icon" aria-hidden="true">&#9888;</span>{$FF_SAFE_UNSUPPORTED}</span>
    {/if}
  </div>
  <div class="jm-field-controls">
    <label class="jm-switch{if !$FF_SAFE_SUPPORTED && !$FF_SAFE_IS_ON} ff-switch--unavailable{/if}">
      <input type="checkbox" id="ff-safe-mode" data-action="safe-mode"
             {if $FF_SAFE_IS_ON}checked="checked"{/if}
             {if !$FF_SAFE_SUPPORTED && !$FF_SAFE_IS_ON}disabled="disabled"{/if}>
      <span class="jm-switch-track"></span>
    </label>
    
    {if isset($JM_STATE_CALLOUT_PARTIAL)}
      {if $FF_SAFE_IS_ON}{assign var=ff_state_level value='warning'}{assign var=ff_state_text value=$FF_SAFE_STATE_ON}
      {else}{assign var=ff_state_level value='neutral'}{assign var=ff_state_text value=$FF_SAFE_STATE_OFF}{/if}
      {include file=$JM_STATE_CALLOUT_PARTIAL id='ffSafeModeState' level=$ff_state_level text=$ff_state_text}
    {/if}
  </div>
</div>


<p class="ff-lock__error" id="ffLockError" role="alert" hidden></p>
