{* Add a Note activity to the selected contacts (classic search task). *}
<div class="crm-block crm-form-block crm-activitynotes-add-note-form-block">
  <div class="help">
    {ts count=$noteContactCount plural="A note will be added to the %count selected contacts."}A note will be added to the %count selected contact.{/ts}
  </div>

  {* Consumer-supplied fields (e.g. a classification) render above the note body. *}
  {foreach from=$extraFields item=extraField}
    <div class="crm-section">
      <div class="label">{$form.$extraField.label}</div>
      <div class="content">{$form.$extraField.html}</div>
      <div class="clear"></div>
    </div>
  {/foreach}

  <div class="crm-section">
    <div class="label">{$form.subject.label}</div>
    <div class="content">{$form.subject.html}</div>
    <div class="clear"></div>
  </div>
  <div class="crm-section">
    <div class="label">{$form.details.label}</div>
    <div class="content">{$form.details.html}</div>
    <div class="clear"></div>
  </div>
  <div class="crm-section">
    <div class="label">{$form.visibility.label}</div>
    <div class="content">{$form.visibility.html}</div>
    <div class="clear"></div>
  </div>

  <div class="crm-submit-buttons">{include file="CRM/common/formButtons.tpl" location="bottom"}</div>
</div>
