<?php

namespace App\WeatherView;

interface WeatherViewInterface {
  public function get_view_data(int $weatherCode, float $windSpeed): WeatherViewInfo;
}