<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arComponentParameters = array(
    'PARAMETERS' => array(
        'API_KEY' => array(
            'NAME' => 'Ключ OpenWeatherMap',
            'TYPE' => 'STRING',
        ),
        'CITY' => array(
            'NAME' => 'Город',
            'TYPE' => 'LINK',
            'MULTIPLE' => 'N',
            'DEFAULT' => 'moscow',
            'VALUES' => array(
                'moscow' => 'Москва',
                'spb' => 'Санкт-Петербург',
                'kazan' => 'Казань',
            ),
            "ADDITIONAL_VALUES" => "N",
        ),
        'UNITS' => array(
            'NAME' => 'Единицы измерения',
            'TYPE' => 'LIST',
            'MULTIPLE' => 'N',
            'DEFAULT' => 'metric',
            'VALUES' => array(
                'metric' => 'Градус Цельсия (°C)',
                'imperial' => 'Градус Форенгейта (°F)'
            ),
            "ADDITIONAL_VALUES" => "N",
        ),
        'CACHE_TIME' => array(
            'DEFAULT' => 1800
        ),
    ),
);