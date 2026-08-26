<?php
$timeZone = 'Europe/Kyiv';
date_default_timezone_set($timeZone);

require __DIR__ . '/inc/all.inc.php';

use App\WeatherFetcher\WeatherFetcher;
use App\Helper\Helper;

$city = 'Kyiv';
$listOfCities = getListOfCities();
if(!empty($_GET['city']) && in_array($_GET['city'], $listOfCities, true)){
    $city = (string) $_GET['city'];
}

$daysForecast = 0;
if(!empty($_GET['daysForecast']) && ((int) $_GET['daysForecast']) > 0 && ((int) $_GET['daysForecast']) < 8){
    $daysForecast = (int) $_GET['daysForecast'];
}

$helper = new Helper;

$cityCoordinates = $helper->get_coordinates_of_city($city);
$date = $helper->get_forecasted_date($daysForecast);

$weatherFetcher = new WeatherFetcher;

$weatherData = $weatherFetcher->fetch_weather_api($cityCoordinates, $date, $timeZone);

if(!$weatherData) {
    echo 'Api fetch error occurred, pls come back later';
    die();
}

$temperatureMin = $weatherData->temperatureMin;
$temperatureMax = $weatherData->temperatureMax;
$weatherCode = $weatherData->weatherCode;
$windSpeedKmh = $weatherData->windSpeedKmh;


render('index.view',[
    'city' => $city,
    'temperatureMin' => $temperatureMin,
    'temperatureMax' => $temperatureMax,
    'weatherCode' => $weatherCode,
    'windSpeedKmh' => $windSpeedKmh,
    'daysForecast' => $daysForecast,
]);