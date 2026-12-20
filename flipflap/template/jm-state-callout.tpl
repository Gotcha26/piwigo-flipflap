{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
{if !isset($class)}{assign var=class value=''}{/if}
{if $level eq 'neutral'}{assign var=_jm_sc_key value='info'}
{elseif $level eq 'urgent'}{assign var=_jm_sc_key value='warning'}
{else}{assign var=_jm_sc_key value=$level}{/if}
{if $_jm_sc_key eq 'success'}{assign var=_jm_sc_fb value='&#10003;'}
{elseif $_jm_sc_key eq 'warning'}{assign var=_jm_sc_fb value='&#9888;'}
{elseif $_jm_sc_key eq 'error'}{assign var=_jm_sc_fb value='&#10007;'}
{elseif $_jm_sc_key eq 'pending'}{assign var=_jm_sc_fb value='&#8776;'}
{else}{assign var=_jm_sc_fb value='&#8505;'}{/if}

<div class="jm-callout jm-callout--compact jm-callout--{$level|escape}{if $class ne ''} {$class|escape}{/if}"{if isset($id) && $id ne ''} id="{$id|escape}"{/if} role="status" data-jm-state-callout>
  <span class="jm-callout-icon" aria-hidden="true">{$JM_ICONS[$_jm_sc_key]|default:$_jm_sc_fb}</span>
  <div class="jm-callout-body">
    <span class="jm-callout-text">{$text|escape}</span>
  </div>
</div>
