<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Loader;
use \Bitrix\Main\Application;

use \Weather\Forecast\CurrClass as Weather;

class WeatherWidget extends \CBitrixComponent
{
	public function onPrepareComponentParams($arParams)
    {
        $arParams['API_KEY'] ??= '';
        $arParams['CITY'] ??= 'moscow';
        $arParams['UNITS'] ??= 'metric';
        $arParams['CACHE_TIME'] ??= 1800;
        $arParams['CACHE_TYPE'] ??= 'A';
        
        return $arParams;
    }

    private function initResult(): void
    {
    	if(empty($this->arParams['API_KEY']))
    	{
    		return;
    	}

        $this->arResult = Weather::getCurrentWeather($this->arParams['API_KEY'], $this->arParams['CITY'], $this->arParams['UNITS']);

        if($this->arParams['CITY'] == 'spb'){
            $this->arResult['city_text'] = 'Прогноз погоды в Санкт-Петербурге';
        }elseif($this->arParams['CITY'] == 'kazan'){
            $this->arResult['city_text'] = 'Прогноз погоды в Казане';
        }else{
            $this->arResult['city_text'] = 'Прогноз погоды в Москве';
        }

        if($this->arParams['UNITS'] == 'metric'){
            $this->arResult['units'] = '°C';
        }else{
            $this->arResult['units'] = '°F';
        }
    }

	public function executeComponent()
	{
        Loader::includeModule('weather.forecast');

		if ($this->startResultCache())
        {
        	$this->initResult();

        	if (empty($this->arResult))
            {
            	$this->abortResultCache();
            }
        }

		$this->includeComponentTemplate();
	}
}