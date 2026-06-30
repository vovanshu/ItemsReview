<?php declare(strict_types=1);

/**
 */
namespace ItemsReview;

return [
    'permissions' => [
        // 'acl_resources' => [
        //     Entity\Queries::class,
        //     Entity\Contracts::class,
        // ],
        'classes' => [
            'itemsreview' => 'Items Review', // @translate
        ],
        'labels' => [
            'browse' => 'Browse',  // @translate
            'show' => 'Show',  // @translate
            'add' => 'Add',  // @translate
            'delete' => 'Delete',  // @translate
            'edit' => 'Edit',  // @translate
            'settings' => 'Settings',  // @translate
            'update_doctrine' => 'Update Doctrine',  // @translate
            'backups' => 'Backups',  // @translate
            'approve' => 'Approve',  // @translate
            'reject' => 'Reject', // @translate
            'send-message' => 'Send Message', // @translate
            'request' => 'Request', // @translate
            'response' => 'Response', // @translate
            'browse_contracts' => 'Browse contracts',  // @translate
            'show_contracts' => 'Show contracts',  // @translate
            'add_contracts' => 'Add contracts',  // @translate
            'delete_contracts' => 'Delete contracts',  // @translate
            'edit_contracts' => 'Edit contracts',  // @translate
            'sign_contracts' => 'Sign contracts', // @translate
            'batch_actions' => 'Batch Actions', // @translate
            'batch_actions_contracts' => 'Batch Actions contracts', // @translate
        ],
        'rules' => [
            'itemsreview' => [
                'ItemsReview\Controller\Admin\Settings' => [
                    'settings' => [
                        'edit',
                    ],
                    'update_doctrine' => [
                        'updoctrine',
                    ],
                    'backups' => [
                        'backups', 'backuping', 'details', 'delete', 'delete-confirm', 'restore', 'restore-confirm',
                    ],
                ],
                'ItemsReview\Controller\Admin\Queries' => [
                    'browse' => [
                        'browse'
                    ],
                    'approve' => [
                        'approve', 'approve-item'
                    ],
                    'reject' => [
                        'reject', 'reject-item'
                    ],
                    'send-message' => [
                        'send-message', 'send-message-confirm'
                    ],
                    'request' => [
                        'request', 'request-confirm', 'request-details', 'send-request'
                    ],
                    'response' => [
                        'response', 'release-review', 'take-edit', 'take-review', 'release-review', 'clarification'
                    ]
                ],
                'ItemsReview\Api\Adapter\QueriesAdapter' => [
                    'show' => [
                        'read', 'search'
                    ],
                    'add' => [
                        'create'
                    ],
                    'edit' => [
                        'update'
                    ],
                    'delete' => [
                        'delete'
                    ],
                    'batch_actions' => [
                        'batch-create', 'batch-celete', 'batch-update'
                    ]
                ],
                'ItemsReview\Entity\Queries' => [
                    'show' => [
                        'read'
                    ],
                    'add' => [
                        'create'
                    ],
                    'edit' => [
                        'update'
                    ],
                    'delete' => [
                        'delete'
                    ],
                ],
                'ItemsReview\Controller\Admin\Contracts' => [
                    'browse_contracts' => [
                        'browse',
                    ],
                    'show_contracts' => [
                        'show', 'show-details',
                    ],
                    'add_contracts' => [
                        'add'
                    ],
                    'edit_contracts' => [
                        'edit'
                    ],
                    'delete_contracts' => [
                        'delete', 'delete-confirm'
                    ],
                    'sign_contracts' => [
                        'signcontracts-selected', 'signcontracts-all'
                    ]
                ],
                'ItemsReview\Api\Adapter\ContractsAdapter' => [
                    'show_contracts' => [
                        'read', 'search'
                    ],
                    'add_contracts' => [
                        'create'
                    ],
                    'edit_contracts' => [
                        'update'
                    ],
                    'delete_contracts' => [
                        'delete'
                    ],
                    'batch_actions_contracts' => [
                        'batch-create', 'batch-celete', 'batch-update'
                    ]
                ],
                'ItemsReview\Entity\Contracts' => [
                    'show' => [
                        'read'
                    ],
                    'add' => [
                        'create'
                    ],
                    'edit' => [
                        'update'
                    ],
                    'delete' => [
                        'delete'
                    ],
                ],
            ]
        ],
    ],
    'api_adapters' => [
        'invokables' => [
            'queries' => Api\Adapter\QueriesAdapter::class,
            'contracts' => Api\Adapter\ContractsAdapter::class
        ],
    ],
    'entity_manager' => [
        'mapping_classes_paths' => [
            dirname(__DIR__) . '/src/Entity',
        ],
        'proxy_paths' => [
            dirname(__DIR__) . '/data/doctrine-proxies',
        ],
    ],
    'view_manager' => [
        'template_path_stack' => [
            dirname(__DIR__) . '/view',
        ],
        'controller_map' => [
            Controller\Admin\ItemControllerDelegator::class => 'omeka/admin/item',
        ],
    ],
    'view_helpers' => [
        // 'invokables' => [
            // 'itemSetSelector' => View\Helper\ItemSetSelector::class,
        // ],
        'factories' => [
            'ItemsReview' => Service\ControllerPlugin\GeneralPluginFactory::class,
            // 'getContracts' => Service\ViewHelper\getContractsFactory::class,
            // 'getServices' => Service\ControllerPlugin\getServicesFactory::class,
            // 'getSettings' => Service\ControllerPlugin\SettingsControllerFactory::class,
        ],
    ],
    'form_elements' => [
    //     'invokables' => [
    //
    //     ],
        'factories' => [
            Form\ContractsForm::class => Service\Form\ContractsFormFactory::class,
            Form\SignContractsForm::class => Service\Form\SignContractsFormFactory::class,
        ],
    ],
    'controllers' => [
        'factories' => [
            'ItemsReview\Controller\Admin\Queries' => Service\Controller\Admin\QueriesControllerFactory::class,
            'ItemsReview\Controller\Admin\Contracts' => Service\Controller\Admin\ContractsControllerFactory::class,
            'ItemsReview\Controller\Admin\Settings' => Service\Controller\Admin\SettingsControllerFactory::class,
            // \Omeka\Controller\Admin\IndexController::class => Service\Controller\Admin\IndexControllerFactory::class,
        ],
        'delegators' => [
            'Omeka\Controller\Admin\Item' => [
                Service\Controller\Admin\ItemControllerDelegatorFactory::class
            ],
            // 'Omeka\Controller\Admin\Media' => [
                // Service\Controller\Admin\MediaControllerDelegatorFactory::class
            // ]
        ]
    ],
    'service_manager' => [
        'factories' => [
            'ItemsReview' => Service\ControllerPlugin\GeneralPluginFactory::class
        ],
    ],
    'navigation' => [
        'AdminModule' => [
            [
                'label' => 'Items Review', // @translate
                'class' => 'o-icon- fa-clipboard-check',
                'route' => 'admin/item-review/default',
                'resource' => 'ItemsReview\Controller\Admin\Queries',
                'controller' => 'queries',
                'privilege' => 'browse',
                'pages' => [
                    [
                        'label' => 'Queries', // @translate
                        'route' => 'admin/item-review/default',
                        'action' => 'browse',
                        'resource' => 'ItemsReview\Controller\Admin\Queries',
                        'controller' => 'queries',
                        'class' => 'o-icon- fa-tasks',
                        'pages' => [
                            [
                                'action' => 'request',
                                'visible' => false,
                            ],
                            [
                                'action' => 'response',
                                'visible' => false,
                            ],
                            [
                                'action' => 'send-request',
                                'visible' => false,
                            ],
                            
                        ],
                    ],
                    [
                        'label' => 'Contracts', // @translate
                        'action' => 'browse',
                        'route' => 'admin/item-review/default',
                        'resource' => 'ItemsReview\Controller\Admin\Contracts',
                        'controller' => 'contracts',
                        'class' => 'o-icon- fa-file-signature',
                    ],
                    // [
                    //     'label' => 'Schemas', // @translate
                    //     'action' => 'browse',
                    //     'privilege' => 'browse',
                    //     'route' => 'admin/item-review-schemas',
                    //     'resource' => Controller\Admin\SchemasController::class,
                    //     'controller' => 'item-review-schemas',
                    //     'class' => 'o-icon- fa-file-signature',
                    // ],
                    // [
                    //     'label' => 'Mail templates', // @translate
                    //     'action' => 'mail-templates',
                    //     'privilege' => 'mail-templates',
                    //     'route' => 'admin/item-review-schemas',
                    //     'resource' => Controller\Admin\SchemasController::class,
                    //     'controller' => 'item-review-schemas',
                    //     'class' => 'o-icon- fa-file-signature',
                    // ],
                    [
                        'label' => 'Settings', // @translate
                        'route' => 'admin/item-review/default',
                        'controller' => 'settings',
                        'resource' => 'ItemsReview\Controller\Admin\Settings',
                        'visible' => false,
                        'pages' => [
                            [
                                'route' => 'admin/item-review/default',
                                'controller' => 'settings',
                                'visible' => false,
                            ],
                        ],
                    ],
                ],
            ]
        ]
    ],
    'router' => [
        'routes' => [
            'admin' => [
                'child_routes' => [
                    'item-review' => [
                        'type' => \Laminas\Router\Http\Literal::class,
                        'options' => [
                            'route' => '/item-review',
                            // 'route' => '/item-review[/:action][/:id][/:request]',
                            // 'constraints' => [
                            //     'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                            //     'id' => '\d+',
                            //     'request' => '[a-zA-Z][a-zA-Z0-9_-]*'
                            // ],
                            'defaults' => [
                                '__NAMESPACE__' => 'ItemsReview\Controller\Admin',
                                '__CONTROLLER__' => 'item-review',
                                'controller' => 'queries',
                                'action' => 'browse',
                            ],
                        ],
                        'may_terminate' => true,
                        'child_routes' => [
                            'default' => [
                                'type' => \Laminas\Router\Http\Segment::class,
                                'options' => [
                                    'route' => '/:controller[/:action]',
                                    'constraints' => [
                                        'controller' => 'settings|queries|contracts|schemas|mail-templates',
                                        'action' => '[a-zA-Z][a-zA-Z0-9_-]*'
                                    ],
                                    // 'defaults' => [
                                    //     'action' => 'browse',
                                    // ],
                                ],
                            ],
                            'id' => [
                                'type' => \Laminas\Router\Http\Segment::class,
                                'options' => [
                                    'route' => '/:controller/:id[/:action][/:request]',
                                    'constraints' => [
                                        'controller' => 'settings|queries|contracts|schemas|mail-templates',
                                        'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                                        'id' => '\d+',
                                        'request' => '[a-zA-Z][a-zA-Z0-9_-]*',
                                    ],
                                    'defaults' => [
                                        'action' => 'browse',
                                    ],
                                ],
                            ],
                            'name' => [
                                'type' => \Laminas\Router\Http\Segment::class,
                                'options' => [
                                    'route' => '/:controller/:action/:name',
                                    'constraints' => [
                                        'controller' => 'settings|queries|contracts|schemas|mail-templates',
                                        'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                                        'name' => '[.a-zA-Z0-9_-]*',
                                    ],
                                    'defaults' => [
                                        'action' => 'browse',
                                    ],
                                ],
                            ],
                        ],
                    ],
                    // 'item-review-settings' => [
                    //     'type' => \Laminas\Router\Http\Segment::class,
                    //     'options' => [
                    //         'route' => '/item-review-settings[/:action][/:name]',
                    //         'constraints' => [
                    //             'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                    //             'name' => '[.a-zA-Z0-9_-]*',
                    //         ],
                    //         'defaults' => [
                    //             '__NAMESPACE__' => 'ItemsReview\Controller\Admin',
                    //             '__CONTROLLER__' => 'settings',
                    //             'controller' => Controller\Admin\SettingsController::class,
                    //             'action' => 'edit',
                    //         ],
                    //     ],
                    // ],
                    // 'item-review-contracts' => [
                    //     'type' => \Laminas\Router\Http\Segment::class,
                    //     'options' => [
                    //         'route' => '/item-review-contracts[/:action][/:id]',
                    //         'constraints' => [
                    //             'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                    //             'id' => '\d+'
                    //         ],
                    //         'defaults' => [
                    //             '__NAMESPACE__' => 'ItemsReview\Controller\Admin',
                    //             '__CONTROLLER__' => 'item-review-contracts',
                    //             'controller' => Controller\Admin\ContractsController::class,
                    //             'action' => 'browse',
                    //         ],
                    //     ],
                    // ],
                ],
            ],
        ],
    ],
    'translator' => [
        'translation_file_patterns' => [
            [
                'type' => 'gettext',
                'base_dir' => dirname(__DIR__) . '/language',
                'pattern' => '%s.mo',
                'text_domain' => null,
            ],
        ],
    ],
    'ItemsReview' => [
        'developing' => False,
        'backups' => OMEKA_PATH.'/files/backup/ItemsReview/',
        'settings' => [
            'items_review_roles_reviewers' => [],
            'items_review_roles_contributors' => [],
            'items_review_list_contributors_is' => 'list',
            'items_review_sending_notification' => 'false',
            'items_review_deny_edit_for_contributors' => 'never',
            'items_review_contracts_for_reviewers' => '',
            'items_review_contracts_for_contributors' => '',
            'items_review_require_contracts_from_reviewers' => '0',
            'items_review_require_contracts_from_contributors' => '0',
            'items_review_defaults_contracts_for_reviewers' => [],
            'items_review_defaults_contracts_for_contributors' => [],
            'items_review_use_defaults_contracts' => 'ifnotset',
            'items_review_show_contracts' => 'everywhere',
            'items_review_template_annotations_contracts' => '',
            'items_review_property_of_common' => 'dcterms:rights',
            'items_review_property_of_contracts' => 'dcterms:license',
            'items_review_property_of_contract_reconciliation' => 'dcterms:relation',
            'items_review_property_of_contract_required' => 'dcterms:requires',
            'items_review_property_of_contract_data' => 'dcterms:tableOfContents',
            'items_review_property_of_contract_need' => 'dcterms:isRequiredBy',
            'items_review_property_of_contract_name' => 'dcterms:title',
            'items_review_property_of_contract_signed' => 'dcterms:rightsHolder',
            'items_review_property_of_contract_conforms' => 'dcterms:conformsTo',
            'items_review_property_of_contract_timestamp' => 'dcterms:dateCopyrighted',
            'items_review_save_date_created' => '',
            'items_review_save_date_updated' => '',
            'items_review_save_date_available' => '',
            'items_review_save_date_submitted' => '',
            'items_review_save_date_accepted' => '',
        ],
        'tpl_str_msg_contract' => 'Contract "%s" was "%s" by user "%s" in "%s"', // @translate
        'tpl_subject_msg_sentto_contributor' => 'Message from Reviewer', // @translate
        'tpl_str_msg_sentto_contributor' => 'Message sent from %1$s

        %2$s

        The message is about an Item: "%3$s"
        %5$s

        The owner of which is: "%4$s"
        %6$s

        Link to the list of the contributor\'s items
        %7$s', // @translate
        'tpl_str_msg_contributor_sent_request' => 'The contributor sent a request to the %1$s for %2$s

        Request for an Item: "%3$s"
        %5$s

        The owner of which is: "%4$s"
        %6$s

        Link to the list of the contributor\'s items
        %7$s', // @translate
        'tpl_str_msg_reviewer_responded' => 'The reviewer responded on the %1$s, namely %2$s

        Reviewer is: %8$s
        %9$s

        Response for item: "%3$s"
        %5$s

        The owner of which is: "%4$s"
        %6$s

        Link to the list of the contributor\'s items
        %7$s', // @translate
        // '',
        'ops_contracts' => [
            '0' => 'Never', // @translate
            '3' => 'Show', // @translate
            '1' => 'Required', // @translate
            // '' // ''
        ],
        'ops_required' => [
            '2' => 'Imitate', // @translate
            '0' => 'No', // @translate
            '1' => 'Yes', // @translate
            // '' // ''
        ],
        'ops_showcontracts' => [
            'onlyinform' => 'Only in the form', // @translate
            'admin' => 'Admin', // @translate
            'public' => 'Public', // @translate
            'everywhere' => 'Everywhere', // @translate
        ],
        'ops_denyedit' => [
            'never' => 'Never', // @translate
            'onrequestreview' => 'On request the reviewing', // @translate
            'onreview' => 'On the reviewing', // @translate
            'ifpublic' => 'If public', // @translate
        ],
        'ops_usedefscontracts' => [
            'ifnotset' => 'If not set audience', // @translate
            'always' => 'Always', // @translate
        ],
        'types' => [
            'request_type' => 'Request', // @translate
            'response_type' => 'Response', // @translate
            'action_type' => 'Action', // @translate
        ],
        'request_type' => [
            'review' => 'Reviewing the item', // @translate
            'rereview' => 'Repeat reviewing the item', // @translate
            'edit' => 'Edit item', // @translate
            'delete' => 'Delete item', // @translate
            'correct' => 'To correct data', // @translate
        ],
        'response_type' => [
            'approve_item' => 'Approve item', // @translate
            'approved_item' => 'Approved item', // @translate
            'send_revision' => 'Send item to revision', // @translate
            'sent_revision' => 'Sent item to revision', // @translate
            'approve_edit' => 'Approve edit', // @translate
            'approved_edit' => 'Approved edit', // @translate
            'reject_edit' => 'Reject edit', // @translate
            'rejected_edit' => 'Rejected edit', // @translate
            'approve_delete' => 'Approve delete', // @translate
            'approved_delete' => 'Approved delete', // @translate
            'reject_delete' => 'Reject delete', // @translate
            'rejected_delete' => 'Rejected delete', // @translate
            'onreview' => 'On the reviewing', // @translate
            'onedit' => 'On the editing', // @translate
            'general' => 'General', // @translate
        ],
        'action_type' => [
            'take_review' => 'Take for reviewing', // @translate
            'take_edit' => 'Take for editing', // @translate
            'clarification' => 'Request for clarification', // @translate
            'release_review' => 'Release the reviewing', // @translate
            'send_revision' => 'Send for revision', // @translate
            'updated' => 'Item was updated', // @translate
        ],
        'reconciliation' => [
            'agree', // @translate
            'disagree', // @translate
        ]
    ],
];
