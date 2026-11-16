<?php
use CRM_Activitynotes_ExtensionUtil as E;

/**
 * A "Note" activity type. Deliberately a plain activity type (no CiviCase
 * component), so it behaves like any ordinary activity - it shows in the normal
 * activity UI and flows into combined activity views - and is the type the
 * note-entry form records against.
 */
return [
  [
    'name' => 'OptionValue_ActivityType_Note',
    'entity' => 'OptionValue',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'activity_type',
        'name' => 'Note',
        'label' => E::ts('Note'),
        'description' => E::ts('A note recorded as an activity (rich text, template- and token-aware).'),
        'icon' => 'fa-sticky-note-o',
        'is_active' => TRUE,
        'is_reserved' => FALSE,
      ],
      'match' => ['option_group_id', 'name'],
    ],
  ],
];
