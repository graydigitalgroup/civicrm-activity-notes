<?php
use CRM_Activitynotes_ExtensionUtil as E;

/**
 * Admin page listing Activity Templates with add / edit / delete. Lives under
 * Administer > Customize Data and Screens.
 */
return [
  'type' => 'search',
  'title' => E::ts('Activity Templates'),
  'icon' => 'fa-sticky-note-o',
  'server_route' => 'civicrm/admin/activity-templates',
  'permission' => ['administer CiviCRM'],
  'permission_operator' => 'AND',
  'navigation' => [
    'parent' => 'Customize Data and Screens',
    'label' => E::ts('Activity Templates'),
    'weight' => 0,
  ],
];
