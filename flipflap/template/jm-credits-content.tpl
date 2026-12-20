{* Piwigo flipflap v1.0.0
 * Build: 2026-12-20 @13:21:40
 * GPL v2+ — © Julien Moreau (Gotcha) *}
<h2>{if $JM_CREDITS_PLUGIN_ICON}<span class="jm-plugin-icon jm-plugin-icon--{$JM_CREDITS_PLUGIN_ICON}"></span> {/if}{$JM_CREDITS_PLUGIN_NAME}</h2>
<p><strong>{$JM_CREDITS_KIND_LABEL}</strong> — {$JM_CREDITS_PLUGIN_DESC}</p>

<h4 class="jm-subtitle">{'jm_credits_author_title'|@translate}</h4>

<p>
  <strong>{'jm_credits_author_name'|@translate}</strong><br>
  
  {if $JM_CREDITS_PRODUCT_PAGE}{assign var=jm_credits_site_anchor value="<a href='`$JM_CREDITS_SITE_URL`' target='_blank' rel='noopener'>`$JM_CREDITS_PLUGIN_NAME`</a>"}
  {'jm_credits_site_link'|@translate|@sprintf:$jm_credits_site_anchor}{/if}
  {if $JM_CREDITS_REPO_URL}{if $JM_CREDITS_PRODUCT_PAGE}<span class="jm-modal-link-sep">|</span>{/if}
  <span class="jm-modal-link-icon jm-modal-link-icon--github"></span>{assign var=jm_credits_repo_word value='jm_credits_repo_word'|@translate}{assign var=jm_credits_repo_anchor value="<a href='`$JM_CREDITS_REPO_URL`' target='_blank' rel='noopener'>`$jm_credits_repo_word`</a>"}{'jm_credits_repo_link'|@translate|@sprintf:$jm_credits_repo_anchor}{/if}
</p>

{if $JM_CREDITS_UPSTREAM}{assign var=jm_credits_upstream_anchor value="<a href='`$JM_CREDITS_UPSTREAM.url`' target='_blank' rel='noopener'>`$JM_CREDITS_UPSTREAM.name`</a>"}
<p>{'jm_credits_upstream_line'|@translate|@sprintf:$jm_credits_upstream_anchor:$JM_CREDITS_UPSTREAM.author}</p>
{/if}

{if $JM_CREDITS_TECHNOLOGIES}
<h4 class="jm-subtitle">{'jm_credits_tech_title'|@translate}</h4>
<div class="jm-modal-badges">
  {foreach from=$JM_CREDITS_TECHNOLOGIES item=tech}
    <span class="jm-modal-badge jm-modal-badge--{$tech.slug}">{$tech.label}</span>
  {/foreach}
</div>
{/if}

<h4 class="jm-subtitle">{'jm_credits_license_title'|@translate}</h4>

<p>
  {'jm_credits_copyright'|@translate|@sprintf:$JM_CREDITS_COPYRIGHT_YEARS}<br>
  {'jm_credits_no_warranty'|@translate}<br>
  {'jm_credits_redistribute'|@translate}
</p>
<p>
  <a href="{$JM_CREDITS_LICENSE_URL}" target="_blank" rel="noopener">
    {$JM_CREDITS_LICENSE_LABEL|@escape:'html'}
  </a>
</p>


{if $JM_CREDITS_NOTES}
<h4 class="jm-subtitle">{$JM_CREDITS_NOTES_TITLE}</h4>
{foreach from=$JM_CREDITS_NOTES item=note}
<p>{$note|@escape:'html'}</p>
{/foreach}
{/if}

{if $JM_CREDITS_COMPONENTS}
<h4 class="jm-subtitle">{'jm_credits_components_title'|@translate}</h4>
<table class="jm-license-table">
  <thead><tr>
    <th>{'jm_credits_col_component'|@translate}</th>
    <th>{'jm_credits_col_author'|@translate}</th>
    <th>{'jm_credits_col_license'|@translate}</th>
  </tr></thead>
  <tbody>
    {foreach from=$JM_CREDITS_COMPONENTS item=comp}
    
    {if isset($comp.group)}
    <tr class="jm-license-table-group"><th colspan="3" scope="colgroup">{$comp.group|escape:'html'}</th></tr>
    {else}
    <tr>
      <td><a href="{$comp.url}" target="_blank" rel="noopener">{$comp.name}</a></td>
      <td>{$comp.author}</td>
      <td>{$comp.license}</td>
    </tr>
    {/if}
    {/foreach}
  </tbody>
</table>
{/if}

<h4 class="jm-subtitle">{'jm_credits_thanks_title'|@translate}</h4>
{if $JM_CREDITS_UPSTREAM}<p>{$JM_CREDITS_UPSTREAM.author} — {$JM_CREDITS_UPSTREAM.name}</p>{/if}
<p>{'jm_credits_thanks'|@translate}</p>

<div class="jm-modal-footer">
  <p>{'jm_credits_footer'|@translate}</p>
  {if $JM_CREDITS_BUILD_LINE}<p class="jm-modal-build">{$JM_CREDITS_BUILD_LINE}</p>{/if}
</div>
