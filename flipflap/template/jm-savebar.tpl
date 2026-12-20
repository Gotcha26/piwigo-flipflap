{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<div class="jm-savebar">
  <div class="jm-savebar-inner">
    {if isset($JM_SHELL_SAVE_PARTIALS)}
      {foreach $JM_SHELL_SAVE_PARTIALS as $jm_tab_id => $jm_save_partial}
        {assign var="jm_tab_tokens" value=$jm_tab_id|split:' '}
        <div class="jm-actions" data-for-tab="{$jm_tab_id}"{if isset($JM_SAVEBAR_ACTIVE_TAB) && !in_array($JM_SAVEBAR_ACTIVE_TAB, $jm_tab_tokens)} hidden{/if}>{include file=$jm_save_partial}</div>
      {/foreach}
    {elseif isset($JM_SHELL_SAVE_PARTIAL)}
      <div class="jm-actions">{include file=$JM_SHELL_SAVE_PARTIAL}</div>
    {/if}

    {if isset($JM_SAVEBAR_HINT_TEXT)}
      <span class="jm-savebar-hint{if ($JM_SAVEBAR_HINT_STATE|default:'normal')=='gated'} jm-savebar-hint--gated{/if}">
        {$JM_SAVEBAR_HINT_TEXT}
      </span>
    {/if}

    <div class="jm-savebar-spacer"></div>
    <button type="button" class="jm-credit-btn" data-action="credits-open">{$JM_CREDITS_LABEL}</button>
  </div>
</div>
