(function(angular, $, _) {
  "use strict";

  // Shared helper for the "Add Note" bulk tasks: create one Note activity per
  // selected contact through the generic NoteActivity batch action. A consumer
  // passes any extra passthrough fields (e.g. classification) in `extra`; tokens
  // in subject/details resolve per-contact on the server when each note is saved.
  angular.module('crmActivitynotes').factory('activitynotesAddNote', function(crmApi4) {
    return {
      createForContacts: function(ids, subject, details, extra) {
        return crmApi4('NoteActivity', 'createForContacts', {
          contactIds: ids,
          subject: subject || '',
          details: details || '',
          values: extra || {}
        });
      }
    };
  });

})(angular, CRM.$, CRM._);
