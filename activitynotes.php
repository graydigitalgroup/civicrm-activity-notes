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
