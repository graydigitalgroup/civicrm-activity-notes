<?php
use CRM_Activitynotes_ExtensionUtil as E;

/**
 * Admin list of Activity Templates, with inline add / edit / delete (SearchKit
 * generates the popup forms from the ActivityTemplate entity's own fields, so
 * the body renders in the site's rich-text editor).
 */
return [
  [
    'name' => 'SavedSearch_ActivityTemplates',
    'entity' => 'SavedSearch',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'ActivityTemplates',
        'label' => E::ts('Activity Templates'),
        'api_entity' => 'ActivityTemplate',
        'api_params' => [
          'version' => 4,
          'select' => ['id', 'title', 'subject', 'is_active', 'weight'],
          'orderBy' => ['weight' => 'ASC', 'title' => 'ASC'],
          'where' => [],
          'groupBy' => [],
          'join' => [],
          'having' => [],
        ],
      ],
      'match' => ['name'],
    ],
  ],
  [
    'name' => 'SavedSearch_ActivityTemplates_SearchDisplay_ActivityTemplates_Table',
    'entity' => 'SearchDisplay',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'ActivityTemplates_Table',
        'label' => E::ts('Activity Templates Table'),
        'saved_search_id.name' => 'ActivityTemplates',
        'type' => 'table',
        'settings' => [
          'description' => NULL,
          'sort' => [['weight', 'ASC']],
          'limit' => 50,
          'pager' => ['show_count' => TRUE, 'expose_limit' => TRUE],
          'placeholder' => 5,
          'columns' => [
            [
              'type' => 'field',
              'key' => 'title',
              'label' => E::ts('Title'),
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'subject',
              'label' => E::ts('Subject'),
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'is_active',
              'label' => E::ts('Enabled'),
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'weight',
              'label' => E::ts('Order'),
              'sortable' => TRUE,
            ],
            [
              'size' => 'btn-xs',
              'label' => E::ts('Actions'),
              'label_hidden' => TRUE,
              'type' => 'buttons',
              'alignment' => 'text-right',
              'links' => [
                [
                  'entity' => 'ActivityTemplate',
                  'action' => 'update',
                  'target' => 'crm-popup',
                  'icon' => 'fa-pencil',
                  'text' => E::ts('Edit'),
                  'style' => 'default',
                  'path' => '',
                  'join' => '',
                  'task' => '',
                  'condition' => [],
                ],
                [
                  'task' => 'delete',
                  'icon' => 'fa-trash',
                  'text' => E::ts('Delete'),
                  'style' => 'danger',
                  'entity' => '',
                  'action' => '',
                  'target' => 'crm-popup',
                  'path' => '',
                  'join' => '',
                  'condition' => [],
                ],
              ],
            ],
          ],
          'actions' => TRUE,
          'classes' => ['table', 'table-striped'],
          'toolbar' => [
            [
              'entity' => 'ActivityTemplate',
              'action' => 'add',
              'target' => 'crm-popup',
              'icon' => 'fa-plus',
              'text' => E::ts('Add Template'),
              'style' => 'primary',
            ],
          ],
        ],
      ],
      'match' => ['saved_search_id', 'name'],
    ],
  ],
];
