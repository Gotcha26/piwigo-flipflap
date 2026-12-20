{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<div class="jm-section" data-section-id="jm-help-support"{if isset($JM_HELP_SUPPORT_ACCORDION_GROUP) && $JM_HELP_SUPPORT_ACCORDION_GROUP} data-accordion-group="{$JM_HELP_SUPPORT_ACCORDION_GROUP}"{/if}>
  {if isset($JM_SECTION_HEADER_PARTIAL)}{include file=$JM_SECTION_HEADER_PARTIAL
    title=$JM_HELP_SUPPORT_LABEL icon_glyph='&#8505;' expanded=false}{/if}
  <div class="jm-section-body">
    
    {if isset($JM_HELP_LOCALSTORAGE_FLUSH) && $JM_HELP_LOCALSTORAGE_FLUSH}<span data-jm-localstorage-flush="{$JM_HELP_LOCALSTORAGE_FLUSH|escape:'html'}" hidden></span>{/if}
    <div class="jm-debug-block">
      {if isset($JM_HELP_DESC) && $JM_HELP_DESC}<p class="jm-help-desc">{$JM_HELP_DESC}</p>{/if}
      
      {capture name=jm_octocat}<path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0 0 16 8c0-4.42-3.58-8-8-8z"/>{/capture}

      
      <div class="jm-action-buttons">
        
        
        {if isset($JMDIAG_ISSUE_BTN_TPL)}{include file=$JMDIAG_ISSUE_BTN_TPL}
        {elseif isset($JM_HELP_ISSUE_URL) && $JM_HELP_ISSUE_URL}
        <a href="{$JM_HELP_ISSUE_URL}" target="_blank" rel="noopener" class="jm-btn jm-btn--primary jm-btn--sm">
          <svg class="jm-btn-github-icon" width="16" height="16" viewBox="0 0 16 16" fill="#f70" aria-hidden="true">{$smarty.capture.jm_octocat nofilter}</svg> {$JM_HELP_ISSUE_LABEL}
        </a>
        {/if}
        {if isset($JM_HELP_REPO_URL) && $JM_HELP_REPO_URL}
        <a href="{$JM_HELP_REPO_URL}" target="_blank" rel="noopener" class="jm-btn jm-btn--secondary jm-btn--sm">
          <svg class="jm-btn-github-icon" width="16" height="16" viewBox="0 0 16 16" fill="#f70" aria-hidden="true">{$smarty.capture.jm_octocat nofilter}</svg> {$JM_HELP_REPO_LABEL}
        </a>
        {/if}
        {if isset($JM_HELP_WIKI_URL) && $JM_HELP_WIKI_URL}
        <a href="{$JM_HELP_WIKI_URL}" target="_blank" rel="noopener" class="jm-btn jm-btn--secondary jm-btn--sm">
          
          <svg class="jm-btn-github-icon" width="16" height="16" viewBox="0 0 16 16" fill="#58a6ff" aria-hidden="true">{$smarty.capture.jm_octocat nofilter}</svg> {$JM_HELP_WIKI_LABEL}
        </a>
        {/if}
      </div>

      
      {if isset($JMDIAG_COPY_BTN_TPL) || (isset($JM_HELP_DIAG_TEXT) && $JM_HELP_DIAG_TEXT) || (isset($JM_HELP_RECHECK_URL) && $JM_HELP_RECHECK_URL)}
      <div class="jm-action-buttons">
        
        {if isset($JMDIAG_COPY_BTN_TPL)}{include file=$JMDIAG_COPY_BTN_TPL}
        {elseif isset($JM_HELP_DIAG_TEXT) && $JM_HELP_DIAG_TEXT}
        <button type="button" class="jm-btn jm-btn--secondary jm-btn--sm" data-jm-help-copy
                data-jm-help-diag="{$JM_HELP_DIAG_TEXT|escape:'html'}"
                data-label-ok="{$JM_HELP_COPY_OK}" data-label-error="{$JM_HELP_COPY_ERROR}">
          <span class="jm-btn-icon">&#128203;</span> {$JM_HELP_COPY_LABEL}
        </button>
        {/if}
        
        {if isset($JM_HELP_RECHECK_URL) && $JM_HELP_RECHECK_URL}
        <a href="{$JM_HELP_RECHECK_URL}" class="jm-btn jm-btn--secondary jm-btn--sm"
           data-jm-recheck
           data-jm-conf-prefix="{if isset($JM_HELP_RECHECK_CONF_PREFIX)}{$JM_HELP_RECHECK_CONF_PREFIX|escape:'html'}{/if}">
          <span class="jm-btn-icon">&#x21BB;</span> {$JM_HELP_RECHECK_LABEL}
        </a>
        {/if}
      </div>
      {/if}
      
      {if isset($JM_HELP_LICENSE_PARTIAL)}
        {include file=$JM_HELP_LICENSE_PARTIAL}
      {elseif isset($JM_HELP_EDITION_LABEL) && $JM_HELP_EDITION_LABEL}
        <h4 class="jm-debug-subtitle">{$JM_HELP_EDITION_TITLE}</h4>
        <table class="jm-debug-table">
          <tr><td>{$JM_HELP_EDITION_FIELD}</td><td><span class="jm-debug-value">{$JM_HELP_EDITION_LABEL}</span></td></tr>
        </table>
      {/if}
    </div>
  </div>
</div>
