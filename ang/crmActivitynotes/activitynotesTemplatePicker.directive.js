(function(angular, $, _) {
  "use strict";

  // <activitynotes-template-picker> — a dropdown of active ActivityTemplates.
  // Picking one loads its subject + body into the sibling afform fields (default
  // 'subject' and 'details'), overwriting what's there. Tokens in the template
  // are left as-is; they are resolved server-side against the note's target
  // contact when the activity is saved (see activitynotes_civicrm_post()).
  //
  // Must sit inside an <af-fieldset>; it writes through that fieldset's model.
  angular.module('crmActivitynotes').directive('activitynotesTemplatePicker', function(crmApi4) {
    return {
      restrict: 'E',
      require: '^^afFieldset',
      scope: {},
      template:
        '<div class="af-field af-field-type-select">' +
        '  <label class="af-field-label">{{ label }}</label>' +
        '  <select class="crm-form-select form-control" ng-model="selected" ng-change="apply()"' +
        '          ng-options="t as t.title for t in templates track by t.id">' +
        '    <option value="">{{ placeholder }}</option>' +
        '  </select>' +
        '</div>',
      link: function(scope, element, attrs, afFieldset) {
        var ts = CRM.ts('activitynotes');
        scope.label = attrs.label || ts('Template');
        scope.placeholder = attrs.placeholder || ts('— Select a template —');
        scope.templates = [];
        scope.selected = null;

        var subjectField = attrs.subjectField || 'subject';
        var bodyField = attrs.bodyField || 'details';

        crmApi4('ActivityTemplate', 'get', {
          select: ['id', 'title', 'subject', 'body'],
          where: [['is_active', '=', true]],
          orderBy: {weight: 'ASC', title: 'ASC'}
        }).then(function(rows) {
          scope.templates = rows;
        });

        scope.apply = function() {
          if (!scope.selected) {
            return;
          }
          var fields = afFieldset.getFieldData();
          fields[subjectField] = scope.selected.subject || '';
          fields[bodyField] = scope.selected.body || '';
        };
      }
    };
  });

})(angular, CRM.$, CRM._);
