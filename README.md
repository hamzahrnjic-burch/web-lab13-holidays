# Public Holidays – Web Programming Lab 13

![CI](https://github.com/hamzahrnjic-burch/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-holidays-production-509b94b9.up.railway.app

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

https://github.com/hamzahrnjic-burch/web-lab13-holidays/actions/runs/52761779832

One test was broken on purpose. CI failed, so Railway skipped the deployment and the old version stayed live.
