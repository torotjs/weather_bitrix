<?
namespace Weather\Forecast;

class CurrClass{

    public static function getCurrentWeather($apiKey, $city, $unit)
    {

        $arr = array();
        $url = 'https://api.openweathermap.org/data/2.5/weather';

        if($city == 'spb'){
            $url = $url.'?lat=59.93&lon=30.33';
        }elseif($city == 'kazan'){
            $url = $url.'?lat=55.78&lon=49.12';
        }else{
            $url = $url.'?lat=55.75&lon=37.61';
        }

        $url = $url.'&units='.$unit.'&lang=ru&appid='.$apiKey;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HEADER, false);
        $req = curl_exec($ch);
        curl_close($ch);
         
        $req = json_decode($req, true);

        if($req['main']['temp'] > 0){
            $arr['temp'] = '+'.ceil($req['main']['temp']);
        }else{
            $arr['temp'] = ceil($req['main']['temp']);
        }
        
        $arr['humidity'] = ceil($req['main']['humidity']);
        $arr['pressure'] = ceil($req['main']['pressure']);

        return $arr;

    }

}