# Public Holidays – Web Programming Lab 13

![CI](https://github.com/hamzahrnjic-burch/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

**Live:** TODO

A small page that shows the public holidays of a country for a chosen year.
The page calls our endpoint, and the endpoint calls the public API [Nager.Date](https://date.nager.at).

## Endpoints

- `GET api/holidays.php?country=BA&year=2027` – holidays as JSON (countries: BA, HR, RS, ME, SI)
- `GET api/health.php` – status and the commit that is live

## Run locally

```
composer install
php -S localhost:8000 -t public
```

## Tests

```
vendor/bin/phpunit
```

## Red run (not deployed)

TODO
