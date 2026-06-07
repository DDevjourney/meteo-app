<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once 'WeatherService.php';

$weatherService = new WeatherService();
$city = "Madrid"; 
$weatherData = $weatherService->getWeather($city);
echo "<pre>";
print_r($weatherData);
echo "</pre>";

?>