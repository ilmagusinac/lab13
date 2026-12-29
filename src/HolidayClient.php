<?php
namespace App;

/** The only class that talks to the public API (Nager.Date, no key needed). */
class HolidayClient
{
    private const URL = 'https://date.nager.at/api/v3/PublicHolidays';

    public function holidays(int $year, string $country): array
    {
        $url = self::URL . '/' . $year . '/' . rawurlencode($country);
        $context = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('The holiday API cannot be reached.');
        }
        $data = json_decode($body, true);
        if (!is_array($data) || !array_is_list($data)) {
            throw new \RuntimeException('The holiday API sent no list of holidays.');
        }
        return $data;
    }
}
