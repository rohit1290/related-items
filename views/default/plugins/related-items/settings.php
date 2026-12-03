<?php

use function RelatedItems\get_valid_types;
use function RelatedItems\parse_subtypes;

$plugin = $vars['entity'];

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:select-related'),
	'name' => 'params[select_related]',
	'value' => $plugin->getSetting('select_related'),
	'options_values' => [
		'related' => elgg_echo('related-items:title'),
		'more' => elgg_echo('related-items:more-items'),
	],
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:limit-date'),
	'name' => 'params[limit_by_date]',
	'value' => $plugin->getSetting('limit_by_date'),
	'options_values' => [
		'no' => elgg_echo('option:no'),
		'yes' => elgg_echo('option:yes'),
	],
]);

echo elgg_view_field([
	'#type' => 'text',
	'#label' => elgg_echo('related-items:date-period'),
	'#help' => elgg_echo('related-items:limit-date-help'),
	'name' => 'params[related_date_period]',
	'value' => $plugin->getSetting('related_date_period')
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:selectfrom-owner'),
	'name' => 'params[selectfrom_owner]',
	'value' => $plugin->getSetting('selectfrom_owner'),
	'options_values' => [
		'all' => elgg_echo('all'),
		'current' => elgg_echo('related-items:current-owner'),
	],
]);

echo elgg_view_field([
	'#type' => 'number',
	'#label' => elgg_echo('related-items:max_items'),
	'min' => 1,
	'name' => 'params[max_items]',
	'value' => $plugin->getSetting('max_items')
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:select_from_thissubtype'),
	'name' => 'params[select_from_this_subtype]',
	'value' => $plugin->getSetting('select_from_this_subtype'),
	'options_values' => [
		'no' => elgg_echo('option:no'),
		'yes' => elgg_echo('option:yes'),
	],
]);

$valid_types = get_valid_types();

echo elgg_view_field([
	'#type' => 'checkboxes',
	'#label' => elgg_echo('related-items:selectfrom-subtypes'),
	'name' => 'params[selectfrom_subtypes]',
	'options_values' => $valid_types,
	'value' =>  parse_subtypes($plugin->getSetting('selectfrom_subtypes'))
]);

echo elgg_view_field([
	'#type' => 'checkboxes',
	'#label' => elgg_echo('related-items:renderto-subtypes'),
	'name' => 'params[renderto_subtypes]',
	'options_values' => $valid_types,
	'value' =>  parse_subtypes($plugin->getSetting('renderto_subtypes'))
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:show_names'),
	'name' => 'params[show_names]',
	'value' => $plugin->getSetting('show_names'),
	'options_values' => [
		'yes' => elgg_echo('option:yes'),
		'no' => elgg_echo('option:no'),
	],
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:show_dates'),
	'name' => 'params[show_dates]',
	'value' => $plugin->getSetting('show_dates'),
	'options_values' => [
		'yes' => elgg_echo('option:yes'),
		'no' => elgg_echo('option:no'),
	],
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:show_timestamps'),
	'name' => 'params[show_timestamps]',
	'value' => $plugin->getSetting('show_timestamps'),
	'options_values' => [
		'yes' => elgg_echo('option:yes'),
		'no' => elgg_echo('option:no'),
	],
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:show_tags'),
	'name' => 'params[show_tags]',
	'value' => $plugin->getSetting('show_tags'),
	'options_values' => [
		'yes' => elgg_echo('option:yes'),
		'no' => elgg_echo('option:no'),
	],
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:show_types'),
	'name' => 'params[show_types]',
	'value' => $plugin->getSetting('show_types'),
	'options_values' => [
		'yes' => elgg_echo('option:yes'),
		'no' => elgg_echo('option:no'),
	],
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:show_icons'),
	'name' => 'params[show_icons]',
	'value' => $plugin->getSetting('show_icons'),
	'options_values' => [
		'yes' => elgg_echo('option:yes'),
		'no' => elgg_echo('option:no'),
	],
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:column_count'),
	'name' => 'params[column_count]',
	'value' => $plugin->getSetting('column_count'),
	'options_values' => [
		'4' => '4',
		'3' => '3',
		'2' => '2',
		'1' => '1',
	],
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:media_query'),
	'name' => 'params[media_query]',
	'value' => $plugin->getSetting('media_query'),
	'options_values' => [
		'yes' => elgg_echo('option:yes'),
		'no' => elgg_echo('option:no'),
	],
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'#label' => elgg_echo('related-items:comment_position'),
	'name' => 'params[comment_position]',
	'value' => $plugin->getSetting('comment_position'),
	'options_values' => [
		'top' => elgg_echo('related-items:option:top'),
		'bottom' => elgg_echo('related-items:option:bottom'),
	],
]);
