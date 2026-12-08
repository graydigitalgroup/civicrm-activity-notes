<?php

namespace Civi\Activitynotes;

/**
 * Helpers for the "Note" activity type this extension provides.
 */
class NoteActivity {

  /**
   * When TRUE, the save-time token resolution (activitynotes_civicrm_post) is
   * skipped. Bulk processes that write Note activities with literal, already-final
   * text - e.g. a data import loading historical notes - set this so stored text is
   * preserved verbatim and a TokenProcessor is not run per record. Off by default,
   * so interactive note entry always resolves tokens.
   *
   * @var bool
   */
  public static $suppressTokenResolve = FALSE;

  /**
   * The activity_type_id (option value) for the "Note" type, or NULL if the
   * managed option has not been created yet. Cached per-request.
   */
  public static function typeId(): ?int {
    if (!isset(\Civi::$statics[__CLASS__]['typeId'])) {
      $value = \CRM_Core_DAO::singleValueQuery(
        "SELECT ov.value
         FROM civicrm_option_value ov
         INNER JOIN civicrm_option_group og ON og.id = ov.option_group_id
         WHERE og.name = 'activity_type' AND ov.name = 'Note'"
      );
      \Civi::$statics[__CLASS__]['typeId'] = $value ? (int) $value : NULL;
    }
    return \Civi::$statics[__CLASS__]['typeId'];
  }

  /**
   * The server route of the "Add Note" form to open from the contact summary
   * action, default 'civicrm/note-activity/add' (this extension's own afform).
   *
   * A consumer extension that ships its own note form - e.g. one that adds
   * classification fields - can substitute it by subscribing to the
   * 'civi.activitynotes.addNoteRoute' event and setting $event->route. The
   * contact id and a context string are passed so the choice can depend on them.
   */
  public static function addFormRoute(?int $contactId = NULL, string $context = 'contact.summary'): string {
    $event = \Civi\Core\Event\GenericHookEvent::create([
      'route' => 'civicrm/note-activity/add',
      'contactId' => $contactId,
      'context' => $context,
    ]);
    \Civi::dispatcher()->dispatch('civi.activitynotes.addNoteRoute', $event);
    return $event->route;
  }

  /**
   * The first target contact of an activity (who the note is about), or NULL.
   */
  public static function targetContactId(int $activityId): ?int {
    // record_type_id 3 = "Activity Targets" (core-fixed value).
    $cid = \CRM_Core_DAO::singleValueQuery(
      "SELECT contact_id FROM civicrm_activity_contact
       WHERE activity_id = %1 AND record_type_id = 3
       ORDER BY id LIMIT 1",
      [1 => [$activityId, 'Integer']]
    );
    return $cid ? (int) $cid : NULL;
  }

}
