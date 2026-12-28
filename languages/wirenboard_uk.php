<?php

$dictionary = array(
	'WIRENBOARD_FILTER_BY_DEVICE' => 'Фільтр за пристроєм',
	'WIRENBOARD_OPTIMIZE' => 'Оптимізувати',
	'WIRENBOARD_CLEAR_TRASH_HINT' => 'Видалити неприв’язані топіки.',
	'WIRENBOARD_MQTT_TOPIC' => 'MQTT-топік',
	'WIRENBOARD_LOG_CONNECT_FAILED' => 'Не вдалося підключитися до %s:%s (%s/%s);',
	'WIRENBOARD_LOG_TOPICS_TO_WATCH' => 'Топіки для прослуховування: %s (Усього: %s)',
	'WIRENBOARD_LOG_PATH' => 'Шлях: %s',
	'WIRENBOARD_LOG_SUBSCRIBING' => 'Підписка на: %s',
	'WIRENBOARD_LOG_NO_DEVICES' => 'Немає підключених пристроїв',
	'WIRENBOARD_META_DATA' => 'Метадані',
	'WIRENBOARD_READ_ONLY' => 'лише читання',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
