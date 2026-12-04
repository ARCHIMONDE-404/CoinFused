<?php

namespace App\Support;

use Illuminate\Support\Collection;

class ExpenseCategories
{
    public const OPTIONS = [
        'Groceries',
        'Bills',
        'Transportation',
        'Food',
        'Shopping',
        'Others',
    ];

    /** @return array<string, float> */
    public static function totals(Collection $expenses): array
    {
        $totalsInCents = [];

        foreach ($expenses as $expense) {
            $category = in_array($expense->category, self::OPTIONS, true)
                ? $expense->category
                : 'Uncategorized';

            $totalsInCents[$category] = ($totalsInCents[$category] ?? 0)
                + (int) round((float) $expense->amount * 100);
        }

        return array_map(
            fn (int $amountInCents): float => $amountInCents / 100,
            $totalsInCents,
        );
    }
}
