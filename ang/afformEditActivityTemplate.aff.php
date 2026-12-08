<?php
use CRM_Activitynotes_ExtensionUtil as E;

/**
 * Add / edit form for an ActivityTemplate. Opened (as a popup) from the Activity
 * Templates admin list via the entity's getPaths. url-autofill loads an existing
 * record from ?ActivityTemplate1=<id>.
 */
return [
  'type' => 'form',
  'title' => E::ts('Activity Template'),
  'icon' => 'fa-sticky-note-o',
  'server_route' => 'civicrm/activity-template/edit',
  'permission' => ['administer CiviCRM'],
  'permission_operator' => 'AND',
  'requires' => ['crmActivitynotes'],
  'redirect' => NULL,
  'confirmation_type' => 'show_confirmation_message',
  'confirmation_message' => E::ts('Template saved.'),
];
