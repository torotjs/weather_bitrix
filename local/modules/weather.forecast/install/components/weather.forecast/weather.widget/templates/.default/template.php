<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<div class="weather_widget_wrapper">
	<p><?=$arResult['city_text']?></p>
	<p>
	🌡 Температура: <?=$arResult['temp'].$arResult['units']?>  <br>
	💧 Влажность: <?=$arResult['humidity']?>%  <br>
	🌀 Давление: <?=$arResult['pressure']?> мм рт. ст.<br>  
	</p>
</div>