<?php

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function render(string $view, array $params = []): void{
    extract($params);

    ob_start();
    require __DIR__ . '/../views/pages/' . $view . '.php';
    $contents = ob_get_clean();
    
    require __DIR__ . '/../views/layouts/main.view.php';

}


function getWeatherType(int $weatherCode): string
{
    $sunnyCodes = [
        0, 1,
    ];

    $cloudyCodes = [
        2, 3,
        45, 48,
    ];

    $rainyCodes = [
        51, 53, 55, 
        61, 63, 65, 
        80, 81, 82, 
    ];

    $snowyCodes = [
        56, 57,     
        66, 67,     
        71, 73, 75, 
        77,         
        85, 86,
    ];

    $stormyCodes = [
        95, 96, 99,
    ];

    switch (true) {
        case in_array($weatherCode, $sunnyCodes, true):
            return 'sunny';

        case in_array($weatherCode, $cloudyCodes, true):
            return 'cloudy';

        case in_array($weatherCode, $rainyCodes, true):
            return 'rainy';

        case in_array($weatherCode, $snowyCodes, true):
            return 'snowy';

        case in_array($weatherCode, $stormyCodes, true):
            return 'stormy';

        default:
            return 'cloudy';
    }
}


function getWeatherLabel(int $weatherCode): string {
    $weatherCodes = [
        0  => 'Clear',

        1  => 'Mostly clear',
        2  => 'Partly cloudy',
        3  => 'Cloudy',

        45 => 'Fog',
        48 => 'Frost fog',

        51 => 'Light drizzle',
        53 => 'Drizzle',
        55 => 'Heavy drizzle',

        56 => 'Freezing drizzle',
        57 => 'Icy drizzle',

        61 => 'Light rain',
        63 => 'Rain',
        65 => 'Heavy rain',

        66 => 'Freezing rain',
        67 => 'Icy rain',

        71 => 'Light snow',
        73 => 'Snow',
        75 => 'Heavy snow',

        77 => 'Snow grains',

        80 => 'Light showers',
        81 => 'Rain showers',
        82 => 'Heavy showers',

        85 => 'Snow showers',
        86 => 'Heavy snow',

        95 => 'Thunderstorm',

        96 => 'Light hail',
        99 => 'Heavy hail',
    ];

    $weatherLabel = $weatherCodes[$weatherCode] ?? 'Cloudy';
    return $weatherLabel;
}


function getWindType(float $windSpeedKmh): string {
    switch (true) {
        case $windSpeedKmh < 12:
            return 'light';

        case $windSpeedKmh < 30:
            return 'moderate';

        case $windSpeedKmh < 50:
            return 'strong';

        default:
            return 'very-strong';
    }
}


function getListOfCities():array {
    return [
        'Cherkasy' => 'Cherkasy',
        'Chernihiv' => 'Chernihiv',
        'Chernivtsi' => 'Chernivtsi',
        'Dnipro' => 'Dnipro',
        'Donetsk' => 'Donetsk',
        'Ivano-Frankivsk' => 'Ivano-Frankivsk',
        'Kharkiv' => 'Kharkiv',
        'Kherson' => 'Kherson',
        'Khmelnytskyi' => 'Khmelnytskyi',
        'Kropyvnytskyi' => 'Kropyvnytskyi',
        'Kyiv' => 'Kyiv',
        'Luhansk' => 'Luhansk',
        'Lutsk' => 'Lutsk',
        'Lviv' => 'Lviv',
        'Mykolaiv' => 'Mykolaiv',
        'Odesa' => 'Odesa',
        'Poltava' => 'Poltava',
        'Rivne' => 'Rivne',
        'Simferopol' => 'Simferopol',
        'Sumy' => 'Sumy',
        'Ternopil' => 'Ternopil',
        'Uzhhorod' => 'Uzhhorod',
        'Vinnytsia' => 'Vinnytsia',
        'Zaporizhzhia' => 'Zaporizhzhia',
        'Zhytomyr' => 'Zhytomyr',
      ];
}

function getListOfDates(): array{
    $listOfDates = [];
    for($x = 0; $x < 8; $x++){
        $listOfDates[] = date('M d', strtotime("+{$x} days"));
    }
    return $listOfDates;
}