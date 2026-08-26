<?php
namespace App\WeatherView;

class WeatherView implements WeatherViewInterface {
  public function get_view_data(int $weatherCode, float $windSpeedKmh): WeatherViewInfo {
      $background = '';
      $weatherTypeIconLarge = '';
      $weatherTypeIconSmall = '';
      $weatherTypeLabel = '';

      $weatherTypeLabel = getWeatherLabel($weatherCode);

      $weatherType = getWeatherType($weatherCode);

    switch (strtolower($weatherType)) {
      case 'sunny':
        $background = 'images/background/sunny.jpg';
        $weatherTypeIconLarge = 'images/icons/weather-types-large/sunny.svg';
        $weatherTypeIconSmall = 'images/icons/weather-types-small/sunny.svg';
        break;
      case 'cloudy':
        $background = 'images/background/cloudy.jpg';
        $weatherTypeIconLarge = 'images/icons/weather-types-large/cloudy.svg';
        $weatherTypeIconSmall = 'images/icons/weather-types-small/cloudy.svg';
        break;
      case 'rainy':
        $background = 'images/background/rainy.jpg';
        $weatherTypeIconLarge = 'images/icons/weather-types-large/rainy.png';
        $weatherTypeIconSmall = 'images/icons/weather-types-small/rainy.png';
        break;
      case 'snowy':
        $background = 'images/background/snowy.jpg';
        $weatherTypeIconLarge = 'images/icons/weather-types-large/snowy.svg';
        $weatherTypeIconSmall = 'images/icons/weather-types-small/snowy.svg';
        break;
      case 'stormy':
        $background = 'images/background/stormy.jpg';
        $weatherTypeIconLarge = 'images/icons/weather-types-large/stormy.svg';
        $weatherTypeIconSmall = 'images/icons/weather-types-small/stormy.svg';
        break;
    }

      $windType = getWindType($windSpeedKmh);
      
      switch (strtolower($windType)) {
        case 'light':
            $windIcon = 'images/icons/wind-types/wind-light.svg';
            break;

        case 'moderate':
            $windIcon = 'images/icons/wind-types/wind-moderate.svg';
            break;

        case 'strong':
            $windIcon = 'images/icons/wind-types/wind-strong.svg';
            break;

        case 'very-strong':
            $windIcon = 'images/icons/wind-types/wind-very-strong.svg';
            break;

        default:
            $windIcon = 'images/icons/wind-types/wind-light.svg';
            break;
      }

        $listOfCities = getListOfCities();

        $listOfDates = getListOfDates();

    return new WeatherViewInfo ($background, $weatherTypeIconLarge, $weatherTypeIconSmall, $weatherTypeLabel, $windIcon, $listOfCities, $listOfDates);
  }
}