<?php

namespace RelatedItems;

use Elgg\Event;

class Events {

	public static function extendComments(): void {
		$position = elgg_get_plugin_setting('comment_position', 'related-items');
		elgg_extend_view('page/elements/comments', 'related-items/related-items', $position === 'bottom' ? 501 : 0);
	}

	public static function savePluginSettings(Event $event): void {
		if (get_input('plugin_id') !== 'related-items') {
			return;
		}

		$settings = get_input('params');
		if (!is_array($settings)) {
			return;
		}

		foreach (['selectfrom_subtypes', 'renderto_subtypes'] as $name) {
			if (array_key_exists($name, $settings)) {
				$settings[$name] = implode(',', \RelatedItems\parse_subtypes($settings[$name]));
			}
		}

		// The core save action reads the normalized values through get_input().
		set_input('params', $settings);
	}
}
