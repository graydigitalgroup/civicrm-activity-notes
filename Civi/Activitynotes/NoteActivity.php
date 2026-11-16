<?php

namespace Civi\Activitynotes;

/**
 * Helpers for the "Note" activity type this extension provides.
 */
class NoteActivity {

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
