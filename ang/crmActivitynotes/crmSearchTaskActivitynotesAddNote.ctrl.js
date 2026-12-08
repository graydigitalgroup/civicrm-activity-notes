(function(angular, $, _) {
  "use strict";

  // SearchKit task dialog: add a "Note" activity to every selected contact.
  // Generic and policy-free - a subject, an optional template, and a rich-text
  // body. The fields come from <activitynotes-add-note-fields>; the batch create
  // from the activitynotesAddNote service. Tokens resolve per-contact on save.
  angular.module('crmActivitynotes').controller('crmSearchTaskActivitynotesAddNote', function($scope, searchTaskBaseTrait, activitynotesAddNote) {
    var ts = $scope.ts = CRM.ts('activitynotes'),
      // Combine this controller with the model (ids, entity, entityInfo) and
      // searchTaskBaseTrait (close/cancel/getEntityTitle).
      ctrl = angular.extend(this, $scope.model, searchTaskBaseTrait);

    var values = $scope.values = {template_id: '', subject: '', details: ''};
    ctrl.submitting = false;

    this.submit = function() {
      if (!(values.subject || '').trim() && !(values.details || '').replace(/<[^>]*>/g, '').trim()) {
        CRM.alert(ts('Please enter a subject or body, or pick a template.'), ts('Required'), 'error');
        return;
      }
      if (!ctrl.ids || !ctrl.ids.length) {
        CRM.alert(ts('No contacts selected.'), ts('Required'), 'error');
        return;
      }
      var extra = {};
      if (values.visibility) { extra['activitynotes_note.visibility'] = values.visibility; }

      ctrl.submitting = true;
      activitynotesAddNote.createForContacts(ctrl.ids, values.subject, values.details, extra).then(function(created) {
        ctrl.submitting = false;
        var n = (created && created.length) || ctrl.ids.length;
        CRM.alert(ts('Added a note to %1 contact(s).', {1: n}), ts('Success'), 'success');
        ctrl.close();
      }, function(error) {
        ctrl.submitting = false;
        CRM.alert((error && error.error_message) || ts('An error occurred while adding notes.'), ts('Error'), 'error');
      });
    };

  });
})(angular, CRM.$, CRM._);
