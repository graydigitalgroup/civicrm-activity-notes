(function(angular, $, _) {
  "use strict";

  // <activitynotes-token-picker editor-id="..."> — a select2 of insertable tokens
  // (core contact tokens plus whatever token providers are installed, e.g.
  // civitoken and its Latest Current Membership set). Picking a token inserts it
  // at the cursor of a rich-text editor.
  //
  // editor-id names the CKEditor instance to insert into. If omitted, the first
  // rich-text field found in the same form is used, so it works inside an afform
  // where field ids are generated.
  angular.module('crmActivitynotes').directive('activitynotesTokenPicker', function(crmApi4) {
    return {
      restrict: 'E',
      scope: {editorId: '@'},
      template: '<input type="hidden" class="crm-token-selector big crm-action-menu fa-code" />',
      link: function(scope, element) {
        var ts = CRM.ts('activitynotes');
        var input = $('input', element);

        // Resolve the target editor lazily (at insert time) so it works even when
        // the editor is compiled after this directive.
        function resolveEditorId() {
          if (scope.editorId) {
            return scope.editorId;
          }
          if (!window.CKEDITOR) {
            return null;
          }
          var scope$ = element.closest('form, af-form, .af-container, .crm-container');
          var root = scope$.length ? scope$ : $(document);
          var found = null;
          $('textarea', root).each(function() {
            if (this.id && CKEDITOR.instances[this.id]) {
              found = this.id;
              return false;
            }
          });
          return found;
        }

        crmApi4('NoteActivity', 'getTokens', {}).then(function(groups) {
          input.crmSelect2({
            data: groups,
            placeholder: ts('Insert token'),
            allowClear: true,
            width: '20em'
          }).on('change', function() {
            var token = $(this).val();
            if (token) {
              var editorId = resolveEditorId();
              if (editorId) {
                // Focus the editor first so the token lands at the cursor (a
                // never-focused CKEditor has no insertion range and silently drops it).
                if (window.CKEDITOR && CKEDITOR.instances[editorId]) {
                  CKEDITOR.instances[editorId].focus();
                }
                CRM.wysiwyg.insert('#' + editorId, token);
              }
            }
            $(this).select2('val', '');
          });
        });
      }
    };
  });

})(angular, CRM.$, CRM._);
