<?php

namespace RelatedItems;

use Elgg\Event;
use Elgg\Http\Request;

class Events {

	public static function extendComments(): void {
		$position = elgg_get_plugin_setting('comment_position', 'related-items');
		elgg_extend_view('page/elements/comments', 'related-items/related-items', $position === 'bottom' ? 501 : 0);
	}

	public static function savePluginSettings(Event $event): void {
		$request = $event->getParam('request');
		if (!$request instanceof Request || $request->getParam('plugin_id') !== 'related-items') {
			return;
		}

		$settings = $request->getParam('params');
		if (!is_array($settings)) {
			return;
		}

		foreach (['selectfrom_subtypes', 'renderto_subtypes'] as $name) {
			if (array_key_exists($name, $settings)) {
				$settings[$name] = implode(',', \RelatedItems\parse_subtypes($settings[$name]));
			}
		}

		$request->setParam('params', $settings, true);
	}
}
