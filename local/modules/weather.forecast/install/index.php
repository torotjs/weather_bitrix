<?
Class weather_forecast extends CModule
{

	var $MODULE_ID = "weather.forecast";
    var $MODULE_VERSION;
    var $MODULE_VERSION_DATE;
    var $MODULE_NAME;
    var $MODULE_DESCRIPTION;

    function __construct()
    {
        $arModuleVersion = array();
        $path = str_replace("\\", "/", __FILE__);
        $path = substr($path, 0, strlen($path) - strlen("/index.php"));

        include($path."/version.php");

        if (is_array($arModuleVersion) && array_key_exists("VERSION", $arModuleVersion))
        {
            $this->MODULE_VERSION = $arModuleVersion["VERSION"];
            $this->MODULE_VERSION_DATE = $arModuleVersion["VERSION_DATE"];
        }

        $this->MODULE_NAME = "WeatherForecast – модуль с компонентом";
        $this->MODULE_DESCRIPTION = "После установки вы сможете пользоваться компонентом weather.forecast:weather.widget";
    }

    function InstallFiles()
    {
        CopyDirFiles($_SERVER["DOCUMENT_ROOT"]."/local/modules/weather.forecast/install/components", $_SERVER["DOCUMENT_ROOT"]."/bitrix/components", true, true);

        return true;
    }

    function UnInstallFiles()
    {
        DeleteDirFilesEx($_SERVER["DOCUMENT_ROOT"]."/bitrix/components/weather.forecast");

        return true;
    }

    function DoInstall()
    {
        global $APPLICATION;

    	$this->InstallFiles();

        RegisterModule("weather.forecast");

        $APPLICATION->IncludeAdminFile("Установка модуля weather.forecast", __DIR__ . "/step.php");
    }

    function DoUninstall()
    {
        global $APPLICATION;

    	$this->UnInstallFiles();

        UnRegisterModule("weather.forecast");

        $APPLICATION->IncludeAdminFile('Удаление модуля weather.forecast', __DIR__ . '/unstep.php');
    }

}