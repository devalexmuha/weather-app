<?php 

namespace App\WeatherFetcher;

// https://api.open-meteo.com/v1/forecast?latitude=50.2547&longitude=28.6587&daily=temperature_2m_max,temperature_2m_min,weather_code,wind_speed_10m_max&timezone=Europe/Kyiv&start_date=2026-05-01&end_date=2026-05-01

class WeatherFetcher implements WeatherFetcherInterface {
  public function fetch_weather_api(array $cityCoordinates, string $date, string $timeZone): WeatherFetcherInfo | bool {
    $url = "https://api.open-meteo.com/v1/forecast?"
    . "latitude={$cityCoordinates['latitude']}"
    . "&longitude={$cityCoordinates['longitude']}"
    . "&daily=temperature_2m_max,temperature_2m_min,weather_code,wind_speed_10m_max"
    . "&timezone={$timeZone}"
    . "&start_date={$date}"
    . "&end_date={$date}";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    $weatherData = json_decode($response, true);

    if($response === false || empty($weatherData['daily'])){
      return false;
    }

    $temperatureMin = 0;
    $temperatureMax = 0;
    $weatherCode = 0;
    $windSpeedKmh = 0.00;

    foreach($weatherData['daily'] as $dataName => $dataItem){
      if($dataName === 'temperature_2m_min') $temperatureMin = $dataItem[0];
      if($dataName === 'temperature_2m_max') $temperatureMax = $dataItem[0];
      if($dataName === 'weather_code') $weatherCode = $dataItem[0];
      if($dataName === 'wind_speed_10m_max') $windSpeedKmh = $dataItem[0];
    }

    return new WeatherFetcherInfo ($temperatureMin, $temperatureMax, $weatherCode, $windSpeedKmh);
  }
}
