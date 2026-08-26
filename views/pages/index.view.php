<?php
/**
 * @var string $city
 * @var array $listOfCities
 * @var float $temperatureMin
 * @var float $temperatureMax
 * @var int $weatherCode
 * @var float $windSpeedKmh
 * @var int $daysForecast
 */

use App\WeatherView\WeatherView;

$weatherView = new WeatherView();
$viewData = $weatherView->get_view_data($weatherCode, $windSpeedKmh);

$listOfDates = $viewData->listOfDates;

$viewDate = 'Today';

if($daysForecast){
    if($daysForecast === 1) {
        $viewDate = 'Tomorrow';
    } else {
        $viewDate = $listOfDates[$daysForecast];
    }
}

$temperatureMin = ($temperatureMin > 0) ? '+'.$temperatureMin : $temperatureMin;
$temperatureMax = ($temperatureMin > 0) ? '+'.$temperatureMax : $temperatureMax;
$windSpeedKmh .= ' Km/h';

?>

<div class="wrapper" style="background: url(<?php echo e($viewData->background) ?>); background-size: cover; background-position: 50% center;">
    <div class="weather-app">
        <div class="container">
            <div class="weather-app__inner">
                <div class="weather-app__header">
                    <div class="weather-app__location location" id="open-city-selection">
                        <img src="images/icons/general/location.svg" alt="location icon" class="location__icon icon">
                        <span class="location__label text-item"><?php echo e($city) ?></span>
                    </div>
                    <div class="weather-app__date date" id="open-date-selection">
                        <span class="date__info"><?php echo e($viewDate) ?></span>
                    </div>
                </div>
                <div class="weather-app__weather-info weather-info">
                    <div class="weather-info__top">
                        <img src="<?php echo e($viewData->weatherTypeIconLarge) ?>" alt="<?php echo e($viewData->weatherTypeLabel) ?>" class="weather-info__large-icon">
                    </div>
                    <div class="weather-info__bottom weather-details">
                        <div class="weather-details__temperature-details temperature-details">
                        <span class="temperature-details__item"><?php echo e($temperatureMin) ?></span>
                        <span class="temperature-details__item">/</span>
                        <span class="temperature-details__item"><?php echo e($temperatureMax) ?></span>
                        </div>
                        <div class="weather-details__items">
                            <div class="weather-details__item">
                                <img src="<?php echo e($viewData->weatherTypeIconSmall) ?>" alt="<?php echo e($viewData->weatherTypeLabel) ?> icon" class="weather-details__icon icon">
                                <span class="weather-details__label text-item"><?php echo e($viewData->weatherTypeLabel) ?></span>
                            </div>
                            <div class="weather-details__item">
                                <img src="<?php echo e($viewData->windIcon) ?>" alt="wind speed icon" class="weather-details__icon icon">
                                <span class="weather-details__label text-item"><?php echo e($windSpeedKmh) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<dialog id="select-city-modal" class="modal">
    <div class="modal__inner">
        <span class="modal__title">Please Select Your City</span>
        <form class="modal__form modal-form" action="index.php" method="get" id="city-form">
            <div class="modal-form__item">
                <select class="modal-form__select" name="city" id="city">
                    <?php foreach($viewData->listOfCities as $viewCity): ?>
                        <option value="<?php echo e($viewCity) ?>" <?php echo e((!empty($city) && $city === $viewCity) ? 'selected' : '') ?>><?php echo e($viewCity) ?></option>
                    <?php endforeach;?>
                </select>
            </div>
            <?php if($daysForecast): ?>
                <input type="hidden" name="daysForecast" value="<?php echo e($daysForecast) ?>" >
            <?php endif; ?>
            <div class="modal-form__item">
                <div class="modal-form__buttons">
                    <button class="modal-form__submit-btn btn" id="close-city-modal-btn" type="button">Close</button>
                    <button class="modal-form__submit-btn btn" id="select-city-modal-btn" type="submit">Select</button>
                </div>
            </div>
        </form>
    </div>
</dialog>
<dialog id="select-date-modal" class="modal">
<div class="modal__inner">
    <span class="modal__title">Please Select a Date</span>
    <form class="modal__form modal-form" action="index.php" method="get" id="date-form">
        <?php if($city !== 'Kyiv'): ?>
            <input type="hidden" name="city" value="<?php echo e($city) ?>" >
        <?php endif; ?>
        <div class="modal-form__item">
            <select class="modal-form__select" name="daysForecast" id="date">
                    <?php foreach($viewData->listOfDates as $daysAhead => $date): ?>
                        <?php if ((int) $daysAhead === 0) $date = 'Today' ?>
                        <?php if ((int) $daysAhead === 1) $date = 'Tomorrow' ?>
                        <option value="<?php echo e($daysAhead) ?>" <?php echo e((!empty($_GET['daysForecast']) && ((int) $_GET['daysForecast']) === $daysAhead) ? 'selected' : '') ?>><?php echo e($date)?></option>
                    <?php endforeach;?>
            </select>
        </div>
        <div class="modal-form__item">
            <div class="modal-form__buttons">
                <button class="modal-form__submit-btn btn" id="close-date-modal-btn" type="button">Close</button>
                <button class="modal-form__submit-btn btn" id="select-date-modal-btn" type="submit">Select</button>
            </div>
        </div>
    </form>
</div>
</dialog>
