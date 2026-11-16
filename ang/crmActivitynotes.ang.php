<?php
// Angular module: crmActivitynotes
//
// Provides the <activitynotes-template-picker> directive used by the
// note-activity entry afform to load an ActivityTemplate into the form's
// subject + details fields. Add 'crmActivitynotes' to a form's `requires`.
//
// Auto-discovered by the ang-php civix mixin.
return [
  'js' => [
    // Module-defining file first; the directive file attaches to it.
    'ang/crmActivitynotes.js',
    'ang/crmActivitynotes/*.js',
  ],
  'requires' => [
    'api4',
  ],
];
