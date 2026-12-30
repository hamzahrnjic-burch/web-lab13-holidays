<?php

namespace App;

// The only class that talks to the public API (Nager.Date).
class HolidayClient
{
    private const BASE_URL = 'https://date.nager.at/api/v3/PublicHolidays';

    // Returns the raw list of holidays, or throws RuntimeException if the API fails.
    public function fetch(int $year, string $country): array
    {
        $curl = curl_init(self::BASE_URL . "/$year/$country");
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true, // give the answer back as a string
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,          // never wait longer than 10 seconds
        ]);
        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($body === false || $status !== 200) {
            throw new \RuntimeException("Nager.Date failed: HTTP $status " . curl_error($curl));
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('Nager.Date returned invalid JSON');
        }
        return $data;
    }
}
