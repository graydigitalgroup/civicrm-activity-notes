# activitynotes

Record notes as **activities** — with the same rich-text, template-driven,
token-aware experience CiviCRM gives the Email activity.

CiviCRM's built-in contact notes (`civicrm_note`) are a plain textarea with no
templates, no tokens, and no place in the activity timeline. This extension adds
a **"Note" activity type** and a note-entry form that loads a saved template,
resolves tokens (e.g. `{contact.first_name}`) against the contact the note is
about, and stores the result as a normal activity — so notes show up alongside
emails, calls and meetings, and benefit from everything activities already
support (search, reports, case timelines, permissions).

It is deliberately **generic and policy-free**: it references no other extension
and hard-codes no site-specific taxonomy. Anything organization-specific (for
example a classification scheme) belongs in a consumer extension built on top of
the reusable pieces below.

This is an [extension for CiviCRM](https://docs.civicrm.org/sysadmin/en/latest/customize/extensions/),
licensed under [AGPL-3.0](LICENSE.txt).

## What it adds

- A **"Note" activity type**.
- An **`ActivityTemplate`** entity (title, subject, body, weight, active flag)
  with an admin screen to manage templates.
- A **note-entry form** (`civicrm/note-activity/add`) with a template picker
  that loads a template's subject + rich-text body, both editable before saving.
  The same form edits an existing Note activity when opened with `#?Activity1=<id>`.
- **Token resolution on save**: tokens in a saved Note activity's subject and
  body are replaced against the note's target contact (runs in `post`, so the
  target records exist to read).
- A **bulk "Add Note" task**, in both flavours of search: a SearchKit task and a
  classic (Find Contacts) search task. Either adds a Note activity to every
  selected contact in one step.
- Two opt-in **domain settings** (both default off — installing changes nothing):
  - *Use Activity Notes for contact notes* — repoints the contact summary
    **"Add Note"** action at the note-entry form instead of the core note form.
  - *Hide the core Notes tab on contacts* — removes the stock `civicrm_note`
    tab from the contact summary (for sites that record notes as activities).

  Manage them at *Administer → … → Activity Notes*
  (`civicrm/admin/setting/activitynotes`).

## Getting started

1. **Manage templates** — *Administer → … → Activity Templates*
   (`civicrm/admin/activity-templates`). Create templates with a subject and a
   rich-text body; use tokens such as `{contact.first_name}` where you want
   per-contact substitution.
2. **Add a note to one contact** — open the note-entry form, optionally pick a
   template, edit the subject/body, and save. The saved activity has its tokens
   resolved against that contact.
3. **Add a note to many contacts** — select contacts in either a SearchKit
   search or classic Find Contacts, and choose **Action → Add Note**. Set the
   subject/body (SearchKit also offers the template picker), and submit; each
   contact gets its own Note activity with tokens resolved individually.
4. **Opt into the takeover (optional)** — on the *Activity Notes* settings page,
   turn on *Use Activity Notes for contact notes* to repoint the contact
   "Add Note" action at this form, and/or *Hide the core Notes tab* if notes now
   live under Activities.

## Building on it (for developers)

The note machinery is assembled from reusable, policy-free pieces so a consumer
extension can add its own fields, its own task, or its own form without
duplicating it. The SearchKit bulk task is built from the first three:

- **Batch action** — `NoteActivity.createForContacts` (APIv4). Creates one Note
  activity per contact id, with the given subject/body and any extra passthrough
  fields in `values`. Tokens resolve per contact on save.

  ```php
  \Civi\Api4\NoteActivity::createForContacts(FALSE)
    ->setContactIds([123, 456])
    ->setSubject('Welcome, {contact.first_name}')
    ->setDetails('<p>Thanks for joining.</p>')
    ->setValues(['My_Custom_Group.Some_Field' => 'x']) // optional extra fields
    ->execute();
  ```

- **Form-fields directive** — `<activitynotes-add-note-fields>` (Angular module
  `crmActivitynotes`). Renders the shared template / subject / rich-text body
  fields and writes through a two-way-bound `values` object
  (`{template_id, subject, details}`), so a host dialog can read those back and
  submit them alongside its own fields.

- **Submit service** — `activitynotesAddNote.createForContacts(ids, subject,
  details, extra)` wraps the batch action for Angular callers.

To add extra fields (e.g. a classification) to the **SearchKit** task, register
your own task at a later priority, `unset` the generic `activitynotesAddNote`
task, point it at a dialog that includes `<activitynotes-add-note-fields>` plus
your fields, and pass your fields through `extra`.

### Extending the classic-search task

The classic (Find Contacts) "Add Note" task is `CRM_Activitynotes_Form_Task_AddNote`.
Subclass it to add fields; the base form writes one Note activity per selected
contact and resolves tokens per contact, so a consumer only supplies its extra
elements and their values:

```php
class CRM_Myext_Form_Task_AddNote extends CRM_Activitynotes_Form_Task_AddNote {

  // Reuse the engine's template; it renders whatever element names you list in
  // the 'extraFields' template variable, above the note body.
  public function getTemplateFileName() {
    return 'CRM/Activitynotes/Form/Task/AddNote.tpl';
  }

  protected function addExtraFields(): void {
    $this->add('select', 'my_field', E::ts('My field'), $options, TRUE);
    $this->assign('extraFields', ['my_field']);
  }

  protected function getExtraValues(): array {
    // Keyed by API field name; written onto every note activity.
    return ['My_Group.My_Field' => $this->getSubmittedValue('my_field')];
  }
}
```

Then swap it in from a `hook_civicrm_searchTasks` listener that runs after the
engine's (a later/negative priority), `unset`ting `activitynotesAddNote` and
registering your class for `objectType === 'contact'`.

### Overriding the note form (form-route seam)

Whenever the engine needs the URL of the note-entry form — the contact summary
"Add Note" action, or a note-edit link — it resolves the route through a seam so
a consumer can substitute its **own** form (e.g. a classified one) in place of
the generic `civicrm/note-activity/add`:

```php
// In the engine, every caller goes through this:
$route = \Civi\Activitynotes\NoteActivity::addFormRoute($contactId);
// which dispatches civi.activitynotes.addNoteRoute with a writable ->route.

// A consumer listens and points it at its own afform's server_route:
public function onAddNoteRoute(\Civi\Core\Event\GenericHookEvent $event): void {
  $event->route = 'civicrm/myext-note/add';
}
```

Build your replacement form as an afform with `url-autofill="1"` and
`actions="{create: true, update: true}"` so the one route both adds (prefilled
from `#?target_contact_id=<cid>`) and edits (`#?Activity1=<id>`). A consumer
extension can combine all three seams — a classified SearchKit task, a classified
classic-search task, and a classified note form wired through
`civi.activitynotes.addNoteRoute`.

Token resolution for any text is reusable too, via
`\Civi\Activitynotes\TokenResolver::resolve($text, $contactId)`.

## Requirements

- CiviCRM 6.17+
- PHP 8.0+

## Known issues

- None currently tracked.
