<?php
namespace App\Helper;

interface HelperInterface {
  public function get_coordinates_of_city (string $city):array;
  public function get_forecasted_date(int $daysForecast):string;
}