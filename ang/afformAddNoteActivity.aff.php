<?php
use CRM_Activitynotes_ExtensionUtil as E;

/**
 * Entry form for a "Note" activity: pick a template (optional), which loads its
 * subject + rich-text body, edit, and save. Tokens resolve on save against the
 * selected contact (activitynotes_civicrm_post()).
 *
 * Requires the crmActivitynotes module for the <activitynotes-template-picker>.
 */
return [
  'type' => 'form',
  'title' => E::ts('Add Note'),
  'icon' => 'fa-sticky-note-o',
  'server_route' => 'civicrm/note-activity/add',
  'permission' => ['access CiviCRM'],
  'permission_operator' => 'AND',
  'requires' => ['crmActivitynotes'],
  'confirmation_type' => 'show_confirmation_message',
  'confirmation_message' => E::ts('Note added.'),
];
