<?php

use CRM_Activitynotes_ExtensionUtil as E;

return [
  [
    'name' => 'Navigation_Activitynotes_Settings',
    'entity' => 'Navigation',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'label' => E::ts('Activity Notes'),
        'name' => 'Activitynotes Settings',
        'url' => 'civicrm/admin/setting/activitynotes?reset=1',
        'permission' => [
          'administer CiviCRM',
        ],
        'permission_operator' => 'AND',
        'parent_id.name' => 'System Settings',
        'weight' => 90,
      ],
      'match' => [
        'name',
        'domain_id',
      ],
    ],
  ],
];
