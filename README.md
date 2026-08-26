# Weather App

A clean weather dashboard for Ukraine — current conditions plus a one-week forecast for every oblast centre, powered by the free [Open-Meteo](https://open-meteo.com/) API.

This was my **first OOP project** — written while I was discovering object-oriented PHP, namespaces, autoloading, and interfaces for the first time.

## Features

- Current weather + up to **7-day forecast** for **25 oblast centres** of Ukraine
- Live data from the **Open-Meteo API** (no API key required)
- Weather translated into human-friendly labels, types (sunny / cloudy / rainy / snowy / stormy) and wind strength
- City and forecast day selected via query params, validated against an allowlist
- PSR-4 autoloading, typed classes, and interfaces — hand-written, no framework

## How it works

```
index.php
  → Helper           resolves city → coordinates, forecast day → date
  → WeatherFetcher   calls Open-Meteo (cURL), maps the JSON into a WeatherFetcherInfo object
  → render()         injects the data into a view + layout
```

Each concern is its own small class behind an interface (`Helper`, `WeatherFetcher`, `WeatherView`), with a lightweight `render()` helper capturing the view into a layout via output buffering.

## Requirements

- PHP 8.0+ with the **cURL** extension
- A local server (Apache / Nginx / `php -S`)

## Running it

```bash
# clone, then from the project root:
php -S localhost:8000
```

Open `http://localhost:8000` — pick a city and a forecast day from the controls.

## Structure

```
├── index.php            # entry point
├── inc/                 # autoloader, helper functions, bootstrap
├── src/
│   ├── Helper/          # city coordinates + date helpers
│   ├── WeatherFetcher/  # Open-Meteo API client + data object
│   └── WeatherView/     # view-model classes
├── views/               # pages + layout
├── styles/ · js/ · images/
```

## Notes

My first real step into OOP — the goal was to practise **namespaces, autoloading, interfaces, and separating responsibilities** into small, testable classes rather than one long procedural script.
