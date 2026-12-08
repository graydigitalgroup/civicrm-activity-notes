<?php

use CRM_Activitynotes_ExtensionUtil as E;

/**
 * "Visibility" on a Note activity: Staff (default) vs Contact.
 *
 * Lets authors record internal, staff-only notes separately from notes meant to
 * be surfaced to the contact/member. This extension only stores and sets the
 * value; actually surfacing "shared" notes to a member (and hiding staff-only
 * ones) is left to the consuming site, which owns its member-facing portal.
 *
 * The custom group is attached to the Note activity type only, so ordinary
 * activities are unaffected. The Note type value is resolved at reconcile.
 */
$noteTypeValue = \Civi\Api4\OptionValue::get(FALSE)
  ->addSelect('value')
  ->addWhere('option_group_id:name', '=', 'activity_type')
  ->addWhere('name', '=', 'Note')
  ->execute()
  ->first()['value'] ?? NULL;

return [
  [
    'name' => 'OptionGroup_activitynotes_note_visibility',
    'entity' => 'OptionGroup',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'activitynotes_note_visibility',
        'title' => E::ts('Note Visibility'),
        'data_type' => 'String',
        'is_active' => TRUE,
        'is_reserved' => TRUE,
      ],
      'match' => ['name'],
    ],
  ],
  [
    'name' => 'OptionValue_activitynotes_note_visibility_staff',
    'entity' => 'OptionValue',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'activitynotes_note_visibility',
        'name' => 'staff',
        'value' => 'staff',
        'label' => E::ts('Staff'),
        'weight' => 1,
        'is_default' => TRUE,
        'is_active' => TRUE,
      ],
      'match' => ['option_group_id', 'name'],
    ],
  ],
  [
    'name' => 'OptionValue_activitynotes_note_visibility_contact',
    'entity' => 'OptionValue',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'option_group_id.name' => 'activitynotes_note_visibility',
        'name' => 'contact',
        'value' => 'contact',
        'label' => E::ts('Contact'),
        'weight' => 2,
        'is_default' => FALSE,
        'is_active' => TRUE,
      ],
      'match' => ['option_group_id', 'name'],
    ],
  ],
  [
    'name' => 'CustomGroup_activitynotes_note',
    'entity' => 'CustomGroup',
    'cleanup' => 'unused',
    'update' => 'always',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'activitynotes_note',
        'title' => E::ts('Note'),
        'extends' => 'Activity',
        'extends_entity_column_value' => $noteTypeValue ? [$noteTypeValue] : NULL,
        'style' => 'Inline',
        'collapse_display' => FALSE,
        'is_active' => TRUE,
      ],
      'match' => ['name'],
    ],
  ],
  [
    'name' => 'CustomField_activitynotes_note_visibility',
    'entity' => 'CustomField',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'custom_group_id.name' => 'activitynotes_note',
        'name' => 'visibility',
        'label' => E::ts('Visibility'),
        'data_type' => 'String',
        'html_type' => 'Select',
        'option_group_id.name' => 'activitynotes_note_visibility',
        'default_value' => 'staff',
        'is_active' => TRUE,
        'is_searchable' => TRUE,
        'is_required' => FALSE,
        'weight' => 1,
      ],
      'match' => ['custom_group_id', 'name'],
    ],
  ],
];
