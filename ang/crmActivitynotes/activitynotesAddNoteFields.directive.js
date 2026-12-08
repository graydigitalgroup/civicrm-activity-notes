(function(angular, $, _) {
  "use strict";

  // <activitynotes-add-note-fields values="model" disabled="bool"> — the common
  // fields for an "Add Note" bulk task: a template picker (loads an editable
  // subject + rich-text body), a subject, and a rich-text note body. It writes
  // through the two-way-bound `values` object (keys: template_id, subject,
  // details), so a consumer can read those back and submit them alongside its own
  // extra fields. Policy-free: knows nothing about any classification.
  angular.module('crmActivitynotes').directive('activitynotesAddNoteFields', function(crmApi4) {
    return {
      restrict: 'E',
      scope: {
        values: '=',
        disabled: '='
      },
      templateUrl: '~/crmActivitynotes/activitynotesAddNoteFields.html',
      link: function(scope) {
        var ts = scope.ts = CRM.ts('activitynotes');
        scope.templates = [];
        var templatesById = {};

        scope.values = scope.values || {};
        if (scope.values.template_id === undefined) { scope.values.template_id = ''; }
        if (scope.values.subject === undefined) { scope.values.subject = ''; }
        if (scope.values.details === undefined) { scope.values.details = ''; }

        crmApi4('ActivityTemplate', 'get', {
          select: ['id', 'title', 'subject', 'body'],
          where: [['is_active', '=', true]],
          orderBy: {weight: 'ASC', title: 'ASC'}
        }).then(function(rows) {
          scope.templates = (rows || []).map(function(t) {
            templatesById[t.id] = t;
            return {id: t.id, text: t.title};
          });
        });

        // Picking a template overwrites subject + body; staff can edit afterwards.
        scope.onSelectTemplate = function() {
          var t = templatesById[scope.values.template_id];
          if (t) {
            scope.values.subject = t.subject || '';
            scope.values.details = t.body || '';
          }
        };
      }
    };
  });

})(angular, CRM.$, CRM._);
