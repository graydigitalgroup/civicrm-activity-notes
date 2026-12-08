<?php

use CRM_Activitynotes_ExtensionUtil as E;

/**
 * Activity Notes settings form.
 *
 * Fields are auto-built by CRM_Admin_Form_Generic from every setting whose
 * `settings_pages` references the 'activitynotes' page (see
 * settings/activitynotes.setting.php). This subclass only names the section.
 */
class CRM_Activitynotes_Form_Settings extends CRM_Admin_Form_Generic {

  public function preProcess() {
    parent::preProcess();
    $this->sections = [
      'default' => [
        'title' => E::ts('Contact note experience'),
        'icon' => 'fa-sticky-note-o',
      ],
    ];
  }

}
