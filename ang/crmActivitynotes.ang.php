<?php
// Angular module: crmActivitynotes
//
// Provides:
//  - the <activitynotes-template-picker> directive, used by the note-activity
//    entry afform to load an ActivityTemplate into the form's subject + details;
//  - the generic "Add Note" SearchKit bulk task (add a Note activity to many
//    contacts at once), plus the reusable <activitynotes-add-note-fields>
//    directive and activitynotesAddNote service a consumer can build on.
//
// Add 'crmActivitynotes' to a form's or task's `requires` to use these.
// Auto-discovered by the ang-php civix mixin.
return [
  'js' => [
    // Module-defining file first; the directive/service/controller files attach to it.
    'ang/crmActivitynotes.js',
    'ang/crmActivitynotes/*.js',
  ],
  'partials' => [
    'ang/crmActivitynotes',
  ],
  'requires' => [
    // crmUi/crmUtil give the add-note fields their crm-ui-richtext body editor.
    'crmUi',
    'crmUtil',
    'api4',
  ],
];
