<?php
namespace Tests;

use App\Holidays;
use PHPUnit\Framework\TestCase;

class HolidaysTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = [['date' => '2027-01-01', 'localName' => 'Nova Godina', 'name' => "New Year's Day",
                 'countryCode' => 'BA', 'global' => true, 'types' => ['Public']]];

        $this->assertSame([
            'country' => 'Bosnia and Herzegovina', 'year' => 2027, 'count' => 1,
            'holidays' => [['date' => '2027-01-01', 'localName' => 'Nova Godina', 'name' => "New Year's Day"]],
        ], Holidays::summarize('Bosnia and Herzegovina', 2027, $raw));
    }

    public function test_summarize_accepts_an_empty_list(): void
    {
        $result = Holidays::summarize('Croatia', 2027, []);

        $this->assertSame(0, $result['count']);
        $this->assertSame([], $result['holidays']);
    }

    public function test_summarize_rejects_a_holiday_without_a_name(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Holidays::summarize('Croatia', 2027, [['date' => '2027-01-01']]);
    }
}
