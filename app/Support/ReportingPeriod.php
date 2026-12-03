<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Carbon\CarbonImmutable;

class ReportingPeriod
{
    public const OPTIONS = [
        'weekly' => 'Weekly',
        'monthly' => 'Monthly',
        'three_months' => '3 Months',
        'six_months' => '6 Months',
        'one_year' => '1 Year',
    ];

    /** @return array{start: string, end: string} */
    public function bounds(string $period): array
    {
        abort_unless(array_key_exists($period, self::OPTIONS), 404);

        $today = CarbonImmutable::today(config('app.timezone'));

        $start = match ($period) {
            'weekly' => $today->startOfWeek(CarbonInterface::MONDAY),
            'monthly' => $today->startOfMonth(),
            'three_months' => $today->startOfMonth()->subMonths(2),
            'six_months' => $today->startOfMonth()->subMonths(5),
            'one_year' => $today->startOfMonth()->subMonths(11),
        };

        return [
            'start' => $start->toDateString(),
            'end' => $today->toDateString(),
        ];
    }

    public function options(): array
    {
        return self::OPTIONS;
    }
}
