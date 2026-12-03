<?php

namespace RelatedItems;

use Elgg\Database\QueryBuilder;
use Elgg\Database\Clauses\OrderByClause;

function type_not_allowed(): array {
	return [
		'thewire',
		'comment',
		'plugin',
		'elgg_upgrade',
		'widget',
		'user',
		'group',
		'site'
	];
}

function get_valid_types(): array {
	$invalid_types = type_not_allowed();
	$registered_entities = elgg_get_entity_statistics();
	$subtypes = [];
	foreach (array_keys($registered_entities['object'] ?? []) as $subtype) {
		if (!in_array($subtype, $invalid_types, true)) {
			$subtypes[$subtype] = subtype_label($subtype);
		}
	}
	return $subtypes;
}

function subtype_label(string $subtype): string {
	$key = "item:object:{$subtype}";
	return elgg_language_key_exists($key) ? elgg_echo($key) : $subtype;
}

function parse_subtypes($value): array {
	$subtypes = is_array($value) ? $value : explode(',', (string) $value);

	return array_values(array_unique(array_filter($subtypes, static function ($subtype) {
		return is_string($subtype) && $subtype !== '' && $subtype !== '0';
	})));
}

function normalize_tags($tags): array {
	if ($tags === null || $tags === false || $tags === '') { //if the current item has tags
		return [];
	}

	if (is_array($tags)) { //if the current item has more than 1 tag
		return array_values(array_unique($tags)); // create unique list
	}

	return [$tags];
}

function get_related_entities(\ElggEntity $item, int $limit, bool $count = false, int $offset = 0): array|int {
	// $dbprefix = elgg_get_config('dbprefix'); // The query builder uses the configured prefix.
	$subtypes = [$item->getSubtype()];
	if (elgg_get_plugin_setting('select_from_this_subtype', 'related-items') === 'no') {
		$subtypes = parse_subtypes(elgg_get_plugin_setting('selectfrom_subtypes', 'related-items'));
	}

	$subtypes = array_values(array_diff($subtypes, type_not_allowed()));
	if (!$subtypes) {
		return $count ? 0 : [];
	}

	$options = [
		'type' => 'object',
		'subtypes' => $subtypes,
		'wheres' => [
			static function (QueryBuilder $qb, string $alias) use ($item) {
				return $qb->compare("{$alias}.guid", '<>', $item->guid, ELGG_VALUE_INTEGER); // exclude this item from list.
			},
		],
	];

	if (elgg_get_plugin_setting('select_related', 'related-items') === 'related') {
		$tags = normalize_tags($item->tags);
		if (!$tags) {
			return $count ? 0 : [];
		}

		$options['metadata_names'] = 'tags';
		$options['metadata_case_sensitive'] = false;
		$options['metadata_values'] = $tags;
		if (!$count) {
			$options['group_by'] = 'e.guid';
			$options['selects'] = ['COUNT(*) AS match_count'];
			$options['order_by'] = [
				new OrderByClause('match_count', 'DESC'),
				new OrderByClause('e.time_created', 'DESC'),
				new OrderByClause('e.guid', 'DESC'),
			];
		}
	}

	if (elgg_get_plugin_setting('limit_by_date', 'related-items') === 'yes') {
		$period = (string) elgg_get_plugin_setting('related_date_period', 'related-items');
		$options['created_after'] = strtotime($period) ?: strtotime('-1 year');
	}

	if (elgg_get_plugin_setting('selectfrom_owner', 'related-items') !== 'all') {
		$options['owner_guid'] = $item->getOwnerGUID();
	}

	if ($count) {
		$options['distinct'] = true;
		return elgg_count_entities($options);
	}

	$options['limit'] = max(1, $limit);
	$options['offset'] = $offset;
	$options['preload_owners'] = true;

	return elgg_get_entities($options); //get list of  entities
}
