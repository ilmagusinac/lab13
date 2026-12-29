<?php
namespace App;

/** Pure functions: no network, no database, so they are easy to test. */
class Holidays
{
    /** The countries the page offers. */
    public const COUNTRIES = [
        'BA' => 'Bosnia and Herzegovina',
        'HR' => 'Croatia',
        'RS' => 'Serbia',
        'AT' => 'Austria',
        'DE' => 'Germany',
    ];

    /** The raw API answer -> only what the page needs. */
    public static function summarize(string $country, int $year, array $raw): array
    {
        $holidays = [];
        foreach ($raw as $item) {
            if (!isset($item['date'], $item['localName'], $item['name'])) {
                throw new \InvalidArgumentException('The API answer has a holiday without a date or a name.');
            }
            $holidays[] = [
                'date'      => $item['date'],
                'localName' => $item['localName'],
                'name'      => $item['name'],
            ];
        }
        return [
            'country'  => $country,
            'year'     => $year,
            'count'    => count($holidays),
            'holidays' => $holidays,
        ];
    }
}
