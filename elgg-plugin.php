<?php
/**
 * Elgg Entity Lists plugin
 * @package entity_lists
 */

use Elgg\Router\Middleware\AdminGatekeeper;
use EntityLists\Elgg\Bootstrap;

require_once(dirname(__FILE__) . '/lib/events.php');

return [
    'plugin' => [
        'name' => 'Entity Lists',
		'version' => '7.10',
		'dependencies' => [
			'datatables_api' => [
				'must_be_active' => true,
                'version' => '>=7'
			]
		],
	],
    'bootstrap' => Bootstrap::class,
    'actions' => [],
    'routes' => [
        'entity_lists:users' => [
            'path' => '/entity_lists/users',
            'resource' => 'entity_lists/users',
            'middleware' => [AdminGatekeeper::class],
        ],
        'entity_lists:groups' => [
            'path' => '/entity_lists/groups',
            'resource' => 'entity_lists/groups',
            'middleware' => [AdminGatekeeper::class],
        ],
        'entity_lists:objects' => [
            'path' => '/entity_lists/objects/{subtype}',
            'resource' => 'entity_lists/objects',
            'middleware' => [AdminGatekeeper::class],
        ],
    ],
    'events' => [
		'register' => [
			'menu:admin_header' => [
				'entity_lists_admin_menu' => ['priority' => 510],
			],
        ],        
    ],
    'widgets' => [],
    'views' => [
        'default' => [],
    ],
	'view_extensions' => [
		'admin.css' => [
			'entity_lists/entity_lists_admin.css' => [],
		],
	],
    'upgrades' => [],
];
