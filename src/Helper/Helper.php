<?php
namespace App\Helper;

class Helper implements HelperInterface {
    public function get_coordinates_of_city(string $city):array {
        $coordinates = [
            'Cherkasy' => [
                'latitude' => 49.4444,
                'longitude' => 32.0598,
            ],
            'Chernihiv' => [
                'latitude' => 51.4982,
                'longitude' => 31.2893,
            ],
            'Chernivtsi' => [
                'latitude' => 48.2915,
                'longitude' => 25.9403,
            ],
            'Dnipro' => [
                'latitude' => 48.4647,
                'longitude' => 35.0462,
            ],
            'Donetsk' => [
                'latitude' => 48.0159,
                'longitude' => 37.8029,
            ],
            'Ivano-Frankivsk' => [
                'latitude' => 48.9226,
                'longitude' => 24.7111,
            ],
            'Kharkiv' => [
                'latitude' => 49.9935,
                'longitude' => 36.2304,
            ],
            'Kherson' => [
                'latitude' => 46.6354,
                'longitude' => 32.6169,
            ],
            'Khmelnytskyi' => [
                'latitude' => 49.4229,
                'longitude' => 26.9871,
            ],
            'Kropyvnytskyi' => [
                'latitude' => 48.5079,
                'longitude' => 32.2623,
            ],
            'Kyiv' => [
                'latitude' => 50.4501,
                'longitude' => 30.5234,
            ],
            'Luhansk' => [
                'latitude' => 48.5740,
                'longitude' => 39.3078,
            ],
            'Lutsk' => [
                'latitude' => 50.7472,
                'longitude' => 25.3254,
            ],
            'Lviv' => [
                'latitude' => 49.8397,
                'longitude' => 24.0297,
            ],
            'Mykolaiv' => [
                'latitude' => 46.9750,
                'longitude' => 31.9946,
            ],
            'Odesa' => [
                'latitude' => 46.4825,
                'longitude' => 30.7233,
            ],
            'Poltava' => [
                'latitude' => 49.5883,
                'longitude' => 34.5514,
            ],
            'Rivne' => [
                'latitude' => 50.6199,
                'longitude' => 26.2516,
            ],
            'Simferopol' => [
                'latitude' => 44.9521,
                'longitude' => 34.1024,
            ],
            'Sumy' => [
                'latitude' => 50.9077,
                'longitude' => 34.7981,
            ],
            'Ternopil' => [
                'latitude' => 49.5535,
                'longitude' => 25.5948,
            ],
            'Uzhhorod' => [
                'latitude' => 48.6208,
                'longitude' => 22.2879,
            ],
            'Vinnytsia' => [
                'latitude' => 49.2331,
                'longitude' => 28.4682,
            ],
            'Zaporizhzhia' => [
                'latitude' => 47.8388,
                'longitude' => 35.1396,
            ],
            'Zhytomyr' => [
                'latitude' => 50.2547,
                'longitude' => 28.6587,
            ],
        ];

        return $coordinates[$city] ?? $coordinates['Kyiv'];
    }

    public function get_forecasted_date(int $daysForecast):string {
        return date('Y-m-d', strtotime("+{$daysForecast} days"));
    }
}