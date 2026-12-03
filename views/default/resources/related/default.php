<?php

use function RelatedItems\get_related_entities;
use function RelatedItems\subtype_label;

$entity = elgg_entity_gatekeeper((int) elgg_extract('guid', $vars), 'object');
$subtype = $entity->getSubtype();
$container = $entity->getContainerEntity();
$group = $container;
$collection_subtype = $subtype;

if ($subtype === 'image' && $container instanceof \ElggObject && $container->getSubtype() === 'album') {
	if (elgg_route_exists('collection:object:image:all')) {
		elgg_push_breadcrumb(elgg_echo('photos'), elgg_generate_url('collection:object:image:all'));
	}
	$collection_subtype = 'album';
	$group = $container->getContainerEntity();
}

$collection_route = "collection:object:{$collection_subtype}";
if (elgg_route_exists("{$collection_route}:all")) {
	elgg_push_breadcrumb(subtype_label($collection_subtype), elgg_generate_url("{$collection_route}:all"));
}

if ($group instanceof \ElggGroup) { //container
	if (elgg_route_exists("{$collection_route}:group")) {
		$url = elgg_generate_url("{$collection_route}:group", ['guid' => $group->guid]);
		elgg_push_breadcrumb($group->getDisplayName(), $url);
	}
} else {
	$owner = $entity->getOwnerEntity();
	if ($owner instanceof \ElggUser && elgg_route_exists("{$collection_route}:owner")) {
		$url = elgg_generate_url("{$collection_route}:owner", ['username' => $owner->username, 'guid' => $owner->guid]);
		if ($url) {
			elgg_push_breadcrumb($owner->getDisplayName(), $url);
		}
	}
}

if ($subtype === 'image' && $collection_subtype === 'album') { // album
	elgg_push_breadcrumb($container->getDisplayName(), $container->getURL());
}

elgg_push_breadcrumb(elgg_get_excerpt($entity->getDisplayName(), 75), $entity->getURL()); // item
// elgg_push_breadcrumb(elgg_echo('related-items:title'));

$offset = max(0, (int) get_input('offset', 0));
$limit = 10;
$entities = get_related_entities($entity, $limit, false, $offset);
$is_related = elgg_get_plugin_setting('select_related', 'related-items') === 'related';
$title = elgg_echo($is_related ? 'related-items:title' : 'related-items:more-items');

$content = elgg_view_entity_list($entities, [
	'count' => get_related_entities($entity, $limit, true),
	'offset' => $offset,
	'limit' => $limit,
	'full_view' => false,
	'list_type_toggle' => false,
	'pagination' => true,
	'no_results' => elgg_echo($is_related ? 'related-items:none' : 'related-items:more-none'),
]);

echo elgg_view_page($title, [
	'content' => $content,
	'filter' => false,
]);
