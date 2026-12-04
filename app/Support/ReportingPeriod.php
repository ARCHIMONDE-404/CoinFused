<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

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
    public function bounds(string $period, ?string $anchorDate = null): array
    {
        abort_unless(array_key_exists($period, self::OPTIONS), 404);

        $timezone = config('app.timezone');
        $today = CarbonImmutable::today($timezone);
        $anchor = $anchorDate === null
            ? $today
            : CarbonImmutable::createFromFormat('!Y-m-d', $anchorDate, $timezone);

        $start = match ($period) {
            'weekly' => $anchor->startOfWeek(CarbonInterface::MONDAY),
            'monthly' => $anchor->startOfMonth(),
            'three_months' => $anchor->startOfMonth()->subMonths(2),
            'six_months' => $anchor->startOfMonth()->subMonths(5),
            'one_year' => $anchor->startOfMonth()->subMonths(11),
        };
        $end = $anchorDate === null
            ? $today
            : match ($period) {
                'weekly' => $anchor->endOfWeek(CarbonInterface::SUNDAY),
                default => $anchor->endOfMonth(),
            };

        return [
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
        ];
    }

    public function options(): array
    {
        return self::OPTIONS;
    }
}
