<?php
declare(strict_types = 1);

// phpcs:disable PSR1.Files.SideEffects
require_once 'activitynotes.civix.php';
// phpcs:enable

use CRM_Activitynotes_ExtensionUtil as E;

/**
 * Implements hook_civicrm_config().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_config/
 */
function activitynotes_civicrm_config(\CRM_Core_Config $config): void {
  _activitynotes_civix_civicrm_config($config);
}

/**
 * Implements hook_civicrm_install().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_install
 */
function activitynotes_civicrm_install(): void {
  _activitynotes_civix_civicrm_install();
}

/**
 * Implements hook_civicrm_enable().
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_enable
 */
function activitynotes_civicrm_enable(): void {
  _activitynotes_civix_civicrm_enable();
}

/**
 * Implements hook_civicrm_post().
 *
 * Resolve tokens (e.g. {contact.first_name}) in a Note activity's subject and
 * details once it is saved, against the contact the note is about (its first
 * target). Runs in post - rather than pre - because the target-contact records
 * are written as part of the save, so they can be read back here. The write is
 * a direct column UPDATE (not an API call) to avoid re-triggering this hook.
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_post
 */
function activitynotes_civicrm_post($op, $objectName, $objectId, &$objectRef): void {
  if ($objectName !== 'Activity' || !in_array($op, ['create', 'edit'], TRUE)) {
    return;
  }
  if (\Civi\Activitynotes\NoteActivity::$suppressTokenResolve) {
    return;
  }
  $noteTypeId = \Civi\Activitynotes\NoteActivity::typeId();
  if (!$noteTypeId) {
    return;
  }
  $typeId = (int) ($objectRef->activity_type_id
    ?? \CRM_Core_DAO::singleValueQuery('SELECT activity_type_id FROM civicrm_activity WHERE id = %1', [1 => [(int) $objectId, 'Integer']]));
  if ($typeId !== $noteTypeId) {
    return;
  }

  // Guard against the UPDATE below re-entering this hook for the same row.
  static $processing = [];
  if (!empty($processing[$objectId])) {
    return;
  }

  $contactId = \Civi\Activitynotes\NoteActivity::targetContactId((int) $objectId);
  if (!$contactId) {
    return;
  }

  $current = \CRM_Core_DAO::executeQuery(
    'SELECT subject, details FROM civicrm_activity WHERE id = %1',
    [1 => [(int) $objectId, 'Integer']]
  );
  if (!$current->fetch()) {
    return;
  }
  $newSubject = \Civi\Activitynotes\TokenResolver::resolve($current->subject, $contactId);
  $newDetails = \Civi\Activitynotes\TokenResolver::resolve($current->details, $contactId);

  // Only write the columns that actually changed. A column whose value is empty
  // (NULL/'') has no tokens to resolve, so it never changes here - which keeps us
  // from passing NULL to a String-typed query param (the DAO rejects that).
  $sets = [];
  $params = [];
  $i = 1;
  if ($newSubject !== $current->subject) {
    $sets[] = "subject = %$i";
    $params[$i++] = [(string) $newSubject, 'String'];
  }
  if ($newDetails !== $current->details) {
    $sets[] = "details = %$i";
    $params[$i++] = [(string) $newDetails, 'String'];
  }
  if (!$sets) {
    return;
  }
  $params[$i] = [(int) $objectId, 'Integer'];

  $processing[$objectId] = TRUE;
  \CRM_Core_DAO::executeQuery(
    'UPDATE civicrm_activity SET ' . implode(', ', $sets) . " WHERE id = %$i",
    $params
  );
  unset($processing[$objectId]);
}

/**
 * Optionally hide the core Notes tab on the contact summary.
 *
 * When notes are recorded as Note activities, the core civicrm_note tab is
 * redundant; a site can switch it off with the
 * activitynotes_hide_contact_notes_tab setting.
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_tabset
 */
function activitynotes_civicrm_tabset($tabsetName, &$tabs, $context): void {
  if ($tabsetName !== 'civicrm/contact/view') {
    return;
  }
  if (!\Civi::settings()->get('activitynotes_hide_contact_notes_tab')) {
    return;
  }
  foreach ($tabs as $key => $tab) {
    if (($tab['id'] ?? NULL) === 'note') {
      unset($tabs[$key]);
    }
  }
}

/**
 * Optionally repoint the contact "Add Note" action at the Activity Notes form.
 *
 * The core action (key 'note') opens the civicrm_note add form. With the
 * activitynotes_replace_contact_notes setting on, send it to the Activity
 * Notes afform instead, pre-filling the contact it is about.
 *
 * @link https://docs.civicrm.org/dev/en/latest/hooks/hook_civicrm_summaryActions
 */
function activitynotes_civicrm_summaryActions(&$actions, $contactID): void {
  if (!\Civi::settings()->get('activitynotes_replace_contact_notes')) {
    return;
  }
  if (!isset($actions['note'])) {
    return;
  }
  // The form route defaults to this extension's own afform, but a consumer can
  // point it at its own note form (see NoteActivity::addFormRoute).
  $route = \Civi\Activitynotes\NoteActivity::addFormRoute((int) $contactID);
  // Afform prefills a popup's fields from the URL hash (see afCore.js popup
  // mode), so pass the contact in the fragment, not the query string. The bare
  // field name target_contact_id matches the af-field on the Add Note form.
  $actions['note']['href'] = \CRM_Utils_System::url(
    $route,
    'reset=1',
    FALSE,
    '?target_contact_id=' . (int) $contactID
  );
}
