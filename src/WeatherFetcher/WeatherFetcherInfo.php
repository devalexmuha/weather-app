<?php 

namespace App\WeatherFetcher;

class WeatherFetcherInfo {
  public function __construct(
    public float $temperatureMin,
    public float $temperatureMax,
    public int $weatherCode,
    public float $windSpeedKmh,
  ){
    $this->temperatureMin = round($temperatureMin);
    $this->temperatureMax = round($temperatureMax);
  }
}