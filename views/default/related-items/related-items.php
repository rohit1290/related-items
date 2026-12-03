<?php

use function RelatedItems\get_related_entities;
use function RelatedItems\normalize_tags;
use function RelatedItems\parse_subtypes;
use function RelatedItems\subtype_label;

$entity = elgg_extract('entity', $vars);
if (!$entity instanceof \ElggObject) {
	return;
}

$plugin = elgg_get_plugin_from_id('related-items');
$renderto_subtypes = parse_subtypes($plugin->getSetting('renderto_subtypes'));
if (!in_array($entity->getSubtype(), $renderto_subtypes, true)) {
	return;
}

$limit = max(1, (int) $plugin->getSetting('max_items'));
$related_items = get_related_entities($entity, $limit);
if (!$related_items) {
	return;
}

$is_related = $plugin->getSetting('select_related') === 'related';
$show_names = $plugin->getSetting('show_names') === 'yes';
$show_dates = $plugin->getSetting('show_dates') === 'yes';
$show_timestamps = $plugin->getSetting('show_timestamps') === 'yes';
$show_tags = $plugin->getSetting('show_tags') === 'yes';
$show_types = $plugin->getSetting('show_types') === 'yes';
$show_icons = $plugin->getSetting('show_icons') === 'yes';
$column_count = max(1, min(4, (int) $plugin->getSetting('column_count')));
// $jquery_height = elgg_get_plugin_setting('jquery_height', 'related-items'); // The grid sizes items in CSS.
$current_tags = array_map('elgg_strtolower', normalize_tags($entity->tags));
$encode = ['encode_text' => true];

$title = elgg_echo($is_related ? 'related-items:title' : 'related-items:more-items');
// The old title icon had no image or content.
// echo "<div class='elgg-related-items-title-icon'></div>";
$header = elgg_format_element('h2', ['class' => 'elgg-related-items-title'], $title, $encode);

if ($is_related && count($related_items) === $limit) {
	$total = get_related_entities($entity, $limit, true);
	if ($total > count($related_items)) {
		$header .= elgg_view('output/url', [
			'href' => elgg_generate_url('collection:object:related', ['guid' => $entity->guid]),
			'text' => elgg_echo('related-items:view-all', [$total]),
			'class' => 'elgg-related-items-all-link',
		]);
	}
}

$cards = '';
foreach ($related_items as $related_item) {
	if (!$related_item instanceof \ElggObject) { // ensure the item is not a group or other object type
		continue;
	}

	$owner = $related_item->getOwnerEntity();
	$subtype = $related_item->getSubtype();
	$label = subtype_label($subtype);
	$url = $related_item->getURL();
	$item_title = elgg_get_excerpt($related_item->getDisplayName(), 100) ?: $label;

	$icon = '';
	if ($show_icons) {
		$icon_url = match ($subtype) {
			'bookmarks', 'videolist_item', 'izap_videos', 'image' => $related_item->getIconURL('small'),
			'file' => elgg_is_active_plugin('multimedia') ? $related_item->getIconURL('small') : '',
			default => $related_item->hasIcon('small') ? $related_item->getIconURL('small') : '',
		};
		if (!$icon_url && $subtype === 'album' && is_callable([$related_item, 'getCoverImageGuid'])) {
			$cover_guid = (int) $related_item->getCoverImageGuid();
			$cover = $cover_guid > 0 ? get_entity($cover_guid) : null;
			if ($cover instanceof \ElggObject && $cover->getSubtype() === 'image') {
				$icon_url = $cover->getIconURL('small');
			}
		}
		$icon_url = $icon_url ?: $owner?->getIconURL('small');

		if ($icon_url) {
			$icon = elgg_format_element('div', ['class' => 'elgg-related-item-icon-holder'],
				elgg_format_element('img', [
					'src' => $icon_url,
					'alt' => '',
					'class' => ['elgg-related-item-icon', "elgg-related-{$subtype}-icon"],
				])
			);
		}
	}

	$details = $url ? elgg_view('output/url', [
		'href' => $url,
		'text' => $item_title,
		'encode_text' => true,
		'class' => 'elgg-related-item-link',
	]) : elgg_format_element('strong', [], $item_title, $encode);

	if ($show_names && $owner) {
		$details .= elgg_format_element('p', ['class' => 'small'],
			elgg_echo('related-items:byline', [$owner->getDisplayName()]), $encode
		);
	}

	if ($show_dates) {
		$time = $show_timestamps ? elgg_format_element('time', [
			'datetime' => date(DATE_ATOM, $related_item->time_created),
		], date(elgg_echo('related-items:date-format'), $related_item->time_created), $encode)
			: elgg_view_friendly_time($related_item->time_created);
		$details .= elgg_format_element('p', ['class' => 'small'], $time);
	}

	if ($show_tags) {
		$matched_tags = array_filter(normalize_tags($related_item->tags), static function ($tag) use ($current_tags) {
			return in_array(elgg_strtolower($tag), $current_tags, true);
		});
		if ($matched_tags) {
			$details .= elgg_format_element('div', ['class' => ['small', 'elgg-related-item-tags']],
				elgg_view('output/tags', ['value' => array_values($matched_tags)])
			);
		}
	}

	if ($show_types) {
		$details .= elgg_format_element('p', ['class' => ['small', 'elgg-related-item-subtype']], $label, $encode);
	}

	$cards .= elgg_format_element('div', [
		'class' => ['elgg-related-item', "elgg-related-{$subtype}"],
	], $icon . elgg_format_element('div', ['class' => 'elgg-related-item-title'], $details));
} // end loop

$list = elgg_format_element('div', [
	'class' => 'elgg-related-items-list',
	'style' => "--related-items-columns: {$column_count};",
], $cards);

echo elgg_format_element('div', ['class' => 'elgg-related-items'], $header . $list);
