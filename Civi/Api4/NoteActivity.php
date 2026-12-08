<?php
declare(strict_types = 1);

namespace Civi\Api4;

/**
 * NoteActivity - a service entity for working with "Note" activities in bulk.
 *
 * Not a stored entity of its own (Note activities are ordinary civicrm_activity
 * rows of the "Note" type); this exists to host batch actions such as
 * createForContacts, which SearchKit tasks and other callers use to stamp one
 * Note activity onto each of many contacts.
 *
 * @package Civi\Api4
 */
class NoteActivity extends Generic\AbstractEntity {

  public static function getFields($checkPermissions = TRUE) {
    return (new Generic\BasicGetFieldsAction(self::getEntityName(), __FUNCTION__, function() {
      return [];
    }))->setCheckPermissions($checkPermissions);
  }

  /**
   * Create one "Note" activity for each of the given contacts, with a shared
   * subject, body and (optionally) extra values such as classification.
   *
   * @return Action\NoteActivity\CreateForContacts
   */
  public static function createForContacts($checkPermissions = TRUE) {
    return (new Action\NoteActivity\CreateForContacts(self::getEntityName(), __FUNCTION__))
      ->setCheckPermissions($checkPermissions);
  }

  /**
   * Return the insertable token list (grouped for a picker) for note text.
   *
   * @return Action\NoteActivity\GetTokens
   */
  public static function getTokens($checkPermissions = TRUE) {
    return (new Action\NoteActivity\GetTokens(self::getEntityName(), __FUNCTION__))
      ->setCheckPermissions($checkPermissions);
  }

  public static function permissions() {
    return [
      'meta' => ['access CiviCRM'],
      'default' => ['access CiviCRM'],
    ];
  }

}
