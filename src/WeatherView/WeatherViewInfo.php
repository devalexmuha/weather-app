<?php
namespace App\WeatherView;

readonly class WeatherViewInfo {
  function __construct(
    public string $background,
    public string $weatherTypeIconLarge,
    public string $weatherTypeIconSmall,
    public string $weatherTypeLabel,
    public string $windIcon,
    public array $listOfCities,
    public array $listOfDates,
    ){}
}