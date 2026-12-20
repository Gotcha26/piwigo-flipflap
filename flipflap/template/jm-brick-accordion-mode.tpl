{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<div class="jm-field jm-field--row">
  <div class="jm-field-label-col">
    <label class="jm-field-label">
      {$JM_MAINT_ACC_LABEL}
      <span class="jm-tooltip-wrap">
        <button type="button" class="jm-tooltip-btn">i</button>
        <span class="jm-tooltip-text">{$JM_MAINT_ACC_TIP}</span>
      </span>
    </label>
    <span class="jm-field-desc">{$JM_MAINT_ACC_DESC}</span>
  </div>
  <div class="jm-field-controls">
    <div class="jm-segmented" role="group" data-segmented-group="accordion-mode"
         aria-label="{$JM_MAINT_ACC_LABEL}">
      <button type="button" class="jm-segmented-btn is-active" aria-pressed="true"
              data-action="segmented-set" data-group="accordion-mode" data-value="single">
        {$JM_MAINT_ACC_SINGLE}
      </button>
      <button type="button" class="jm-segmented-btn" aria-pressed="false"
              data-action="segmented-set" data-group="accordion-mode" data-value="keep-open">
        {$JM_MAINT_ACC_KEEP_OPEN}
      </button>
      <button type="button" class="jm-segmented-btn" aria-pressed="false"
              data-action="segmented-set" data-group="accordion-mode" data-value="expand-all">
        {$JM_MAINT_ACC_EXPAND}
      </button>
    </div>
  </div>
</div>
