<?php

use App\Holiday;
use PHPUnit\Framework\TestCase;

// The API answers here are written by hand: a test never calls the real API.
class HolidayTest extends TestCase
{
    // Normal answer of the API
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [[
            'date' => '2027-03-01',
            'localName' => 'Dan nezavisnosti',
            'name' => 'Independence Day',
            'countryCode' => 'BA',
            'global' => false,
        ]];

        $this->assertSame([
            'count' => 1,
            'holidays' => [[
                'date' => '2027-03-01',
                'day' => 'ponedjeljak',
                'name' => 'Dan nezavisnosti',
                'national' => false,
            ]],
        ], Holiday::summarize($raw));
    }

    // Special case: empty result
    public function test_summarize_of_empty_answer_is_an_empty_list(): void
    {
        $this->assertSame(['count' => 0, 'holidays' => []], Holiday::summarize([]));
    }

    // Special case: missing field
    public function test_summarize_uses_english_name_when_local_name_is_missing(): void
    {
        $result = Holiday::summarize([['date' => '2027-01-01', 'name' => "New Year's Day"]]);

        $this->assertSame("New Year's Day", $result['holidays'][0]['name']);
    }

    // Special case: unknown value
    public function test_unknown_country_is_not_valid(): void
    {
        $this->assertTrue(Holiday::isValidCountry('BA'));
        $this->assertFalse(Holiday::isValidCountry('XX'));
    }
}
