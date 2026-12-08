<?php

namespace Civi\Activitynotes;

use Civi\Core\Event\GenericHookEvent;
use Civi\Core\Service\AutoSubscriber;
use CRM_Activitynotes_ExtensionUtil as E;

/**
 * Registers a generic SearchKit bulk task that adds a "Note" activity to every
 * selected contact. It collects a subject, an optional template (which loads an
 * editable subject + rich-text body), and nothing else - staying policy-free.
 *
 * A consumer that needs extra fields (e.g. a classification) can register its
 * own task at a later priority and unset this one by its key,
 * 'activitynotesAddNote'. The reusable pieces are the
 * <activitynotes-add-note-fields> directive and the activitynotesAddNote
 * Angular service.
 */
class Tasks extends AutoSubscriber {

  public static function getSubscribedEvents() {
    return ['hook_civicrm_searchKitTasks' => 'onSearchKitTasks'];
  }

  public function onSearchKitTasks(GenericHookEvent $event): void {
    if (!empty($event->checkPermissions) && !\CRM_Core_Permission::check('access CiviCRM')) {
      return;
    }
    if (!isset($event->tasks['Contact'])) {
      return;
    }
    $event->tasks['Contact']['activitynotesAddNote'] = [
      'module' => 'crmActivitynotes',
      'title' => E::ts('Add Note'),
      'icon' => 'fa-sticky-note-o',
      'uiDialog' => ['templateUrl' => '~/crmActivitynotes/crmSearchTaskActivitynotesAddNote.html'],
    ];
  }

}
