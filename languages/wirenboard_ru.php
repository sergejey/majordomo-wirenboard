<?php

$dictionary = array(
	'WIRENBOARD_FILTER_BY_DEVICE' => 'Фильтр по устройству',
	'WIRENBOARD_OPTIMIZE' => 'Оптимизировать',
	'WIRENBOARD_CLEAR_TRASH_HINT' => 'Удалить непривязанные топики.',
	'WIRENBOARD_MQTT_TOPIC' => 'MQTT-топик',
	'WIRENBOARD_LOG_CONNECT_FAILED' => 'Не удалось подключиться к %s:%s (%s/%s);',
	'WIRENBOARD_LOG_TOPICS_TO_WATCH' => 'Топики для прослушивания: %s (Всего: %s)',
	'WIRENBOARD_LOG_PATH' => 'Путь: %s',
	'WIRENBOARD_LOG_SUBSCRIBING' => 'Подписка на: %s',
	'WIRENBOARD_LOG_NO_DEVICES' => 'Нет подключённых устройств',
	'WIRENBOARD_META_DATA' => 'Метаданные',
	'WIRENBOARD_READ_ONLY' => 'только чтение',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
