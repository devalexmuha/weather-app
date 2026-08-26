<?php 

namespace App\WeatherFetcher;

interface WeatherFetcherInterface {
  public function fetch_weather_api(array $cityCoordinates, string $date, string $timeZone): WeatherFetcherInfo | bool;
}
