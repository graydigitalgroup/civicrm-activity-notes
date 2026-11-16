<?php
use CRM_Activitynotes_ExtensionUtil as E;

/**
 * A reusable template for a note-style activity: a title to pick it by, plus a
 * subject line and a rich-text body that may contain tokens (e.g.
 * {contact.first_name}). Tokens are resolved against the activity's target
 * contact when the note activity is saved.
 */
return [
  'name' => 'ActivityTemplate',
  'table' => 'civicrm_activity_template',
  'class' => 'CRM_Activitynotes_DAO_ActivityTemplate',
  'getInfo' => fn() => [
    'title' => E::ts('Activity Template'),
    'title_plural' => E::ts('Activity Templates'),
    'description' => E::ts('Reusable subject + rich-text body (with tokens) for note-style activities.'),
    'log' => TRUE,
  ],
  'getFields' => fn() => [
    'id' => [
      'title' => E::ts('ID'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Unique ActivityTemplate ID'),
      'primary_key' => TRUE,
      'auto_increment' => TRUE,
    ],
    'title' => [
      'title' => E::ts('Title'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'required' => TRUE,
      'description' => E::ts('Name staff pick the template by (not written into the note).'),
    ],
    'subject' => [
      'title' => E::ts('Subject'),
      'sql_type' => 'varchar(255)',
      'input_type' => 'Text',
      'description' => E::ts('Default subject for the note activity. May contain tokens.'),
    ],
    'body' => [
      'title' => E::ts('Body'),
      'sql_type' => 'longtext',
      'input_type' => 'RichTextEditor',
      'description' => E::ts('Rich-text body loaded into the note. May contain tokens.'),
    ],
    'is_active' => [
      'title' => E::ts('Is Active'),
      'sql_type' => 'boolean',
      'input_type' => 'CheckBox',
      'required' => TRUE,
      'description' => E::ts('Is this template available for use?'),
      'default' => TRUE,
    ],
    'weight' => [
      'title' => E::ts('Order'),
      'sql_type' => 'int unsigned',
      'input_type' => 'Number',
      'required' => TRUE,
      'description' => E::ts('Ordering of templates in the picker.'),
      'default' => 1,
    ],
  ],
  'getIndices' => fn() => [],
  // SearchKit entity-action links (add/update) on the admin list resolve to the
  // afformEditActivityTemplate form via these paths.
  'getPaths' => fn() => [
    'add' => 'civicrm/activity-template/edit?reset=1',
    'update' => 'civicrm/activity-template/edit?reset=1#?ActivityTemplate1=[id]',
  ],
];
