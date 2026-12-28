<?php

$dictionary = array(
	'WIRENBOARD_FILTER_BY_DEVICE' => 'Filter by device',
	'WIRENBOARD_OPTIMIZE' => 'Optimize',
	'WIRENBOARD_CLEAR_TRASH_HINT' => 'Delete not linked topics.',
	'WIRENBOARD_MQTT_TOPIC' => 'MQTT topic',
	'WIRENBOARD_LOG_CONNECT_FAILED' => 'Failed to connect to %s:%s (%s/%s);',
	'WIRENBOARD_LOG_TOPICS_TO_WATCH' => 'Topics to watch: %s (Total: %s)',
	'WIRENBOARD_LOG_PATH' => 'Path: %s',
	'WIRENBOARD_LOG_SUBSCRIBING' => 'Subscribing to: %s',
	'WIRENBOARD_LOG_NO_DEVICES' => 'No devices connected',
	'WIRENBOARD_META_DATA' => 'Meta-data',
	'WIRENBOARD_READ_ONLY' => 'read-only',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
