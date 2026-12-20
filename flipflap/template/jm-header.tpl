{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<header class="jm-header">
  <div class="jm-header-inner">
    {if isset($JM_HEADER_ICON) && $JM_HEADER_ICON}<span class="jm-header-icon jm-plugin-icon jm-plugin-icon--{$JM_HEADER_ICON}"></span>{/if}
    <div class="jm-header-text">
      <h2 class="jm-header-title">
        {$JM_HEADER_TITLE}
        <span class="jm-header-version">v{$JM_HEADER_VERSION}{if $JM_HEADER_IS_PRO} [Pro]{/if}</span>
      </h2>
      {if isset($JM_HEADER_SUBTITLE) && $JM_HEADER_SUBTITLE}
      <p class="jm-header-subtitle">{$JM_HEADER_SUBTITLE}</p>
      {/if}
    </div>
    {if isset($JM_HELP_DOCS_URL) && $JM_HELP_DOCS_URL}
    <button type="button" class="jm-header-help" data-jm-help
            data-help-docs="{$JM_HELP_DOCS_URL}"
            data-help-lang="{$JM_HELP_LANG}"
            data-help-title="{$JM_HELP_TITLE}"{if isset($JM_HELP_MANIFEST_URL)}
            data-help-manifest="{$JM_HELP_MANIFEST_URL}"{/if}
            aria-label="{if isset($JM_HELP_LABEL)}{$JM_HELP_LABEL}{/if}">?</button>
    {elseif isset($JM_HELP_WIP) && $JM_HELP_WIP}
    <button type="button" class="jm-header-help" data-action="help-wip-open"
            aria-label="{if isset($JM_HELP_LABEL)}{$JM_HELP_LABEL}{/if}">?</button>
    {/if}
    {if isset($JM_BOOK_COVER_JSON)}<span hidden data-jm-book-cover="{$JM_BOOK_COVER_JSON|escape:'html'}"></span>{/if}
  </div>
</header>
