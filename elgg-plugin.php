<?php
require_once __DIR__ . '/lib/related-items-lib.php';

return [
	'plugin' => [
		'name' => 'Related Items',
		'version' => '7.0',
	],
	'settings' => [
		'select_related' => 'related',
		'limit_by_date' => 'no',
		'related_date_period' => '-1 year',
		'selectfrom_owner' => 'all',
		'max_items' => 10,
		'select_from_this_subtype' => 'yes',
		'selectfrom_subtypes' => '',
		'renderto_subtypes' => '',
		'show_names' => 'yes',
		'show_dates' => 'yes',
		'show_timestamps' => 'no',
		'show_tags' => 'yes',
		'show_types' => 'yes',
		'show_icons' => 'yes',
		'column_count' => 1,
		'media_query' => 'yes',
		'comment_position' => 'top',
	],
	'routes' => [
		'collection:object:related' => [
			'path' => '/related/{guid}',
			'resource' => 'related/default',
		],
	],
	'view_extensions' => [
		'elgg.css' => [
			'related-items/css' => [],
		],
		// Elgg 7 discussions use page/elements/comments.
		/*
		'discussion/replies' => [
			'related-items/related-items' => [
				'priority' => elgg_get_plugin_setting('comment_position', 'related-items') == 'bottom' ? 501 : 0,
			],
		],
		*/
	],
	'events' => [
		'init' => [
			'system' => [
				'\RelatedItems\Events::extendComments' => [],
			],
		],
		"action:validate" => [
			"plugins/settings/save" => [
				'\RelatedItems\Events::savePluginSettings' => [],
			],
		],
	],
];
