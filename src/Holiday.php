<?php

namespace App;

// Pure functions: no network and no database, so they are easy to test.
class Holiday
{
    // Countries the user can choose (code => name).
    public const COUNTRIES = [
        'BA' => 'Bosna i Hercegovina',
        'HR' => 'Hrvatska',
        'RS' => 'Srbija',
        'ME' => 'Crna Gora',
        'SI' => 'Slovenija',
    ];

    private const DAYS = [
        1 => 'ponedjeljak', 'utorak', 'srijeda', 'četvrtak', 'petak', 'subota', 'nedjelja',
    ];

    public static function isValidCountry(string $code): bool
    {
        return array_key_exists($code, self::COUNTRIES);
    }

    // "2027-01-01" -> "petak"
    public static function dayName(string $date): string
    {
        return self::DAYS[(int) date('N', strtotime($date))];
    }

    // Turns the raw API answer into only what the page needs.
    public static function summarize(array $raw): array
    {
        $holidays = [];
        foreach ($raw as $item) {
            $holidays[] = [
                'date' => $item['date'],
                'day' => self::dayName($item['date']),
                // not every holiday has a local name -> use the English one
                'name' => $item['localName'] ?? $item['name'],
                // false = only a part of the country celebrates it
                'national' => $item['global'] ?? true,
            ];
        }
        return ['count' => count($holidays), 'holidays' => $holidays];
    }
}
