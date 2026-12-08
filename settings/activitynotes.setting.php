<?php

use CRM_Activitynotes_ExtensionUtil as E;

/**
 * Settings that let a site make Activity Notes take over the core note
 * experience. Both default off, so installing the extension changes nothing
 * until a site opts in.
 */
return [
  'activitynotes_replace_contact_notes' => [
    'name' => 'activitynotes_replace_contact_notes',
    'title' => E::ts('Use Activity Notes for contact notes'),
    'description' => E::ts('Route the contact note experience through Activity Notes instead of the core note forms: the "Add Note" action opens the Activity Notes form, and note activities are edited there too (where a consumer surfaces them). Leaves the core note forms in place for anything that still links to them directly.'),
    'group_name' => 'domain',
    'type' => 'Boolean',
    'html_type' => 'checkbox',
    'default' => FALSE,
    'is_domain' => 1,
    'is_contact' => 0,
    'settings_pages' => ['activitynotes' => ['weight' => 10]],
  ],
  'activitynotes_hide_contact_notes_tab' => [
    'name' => 'activitynotes_hide_contact_notes_tab',
    'title' => E::ts('Hide the core Notes tab on contacts'),
    'description' => E::ts('Remove the core Notes tab from the contact summary. Use when notes are recorded as activities and shown under Activities.'),
    'group_name' => 'domain',
    'type' => 'Boolean',
    'html_type' => 'checkbox',
    'default' => FALSE,
    'is_domain' => 1,
    'is_contact' => 0,
    'settings_pages' => ['activitynotes' => ['weight' => 20]],
  ],
];
