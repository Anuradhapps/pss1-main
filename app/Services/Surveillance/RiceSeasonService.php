<?php

declare(strict_types=1);

namespace App\Services\Surveillance;

use Carbon\Carbon;

/**
 * Resolves Sri Lanka paddy cropping seasons:
 * - Yala: March 1 to September 30 (seasonId: YYYY+YYYY)
 * - Maha: October 1 to February 28/29 of the following year (seasonId: YYYY+(YYYY+1))
 */
class RiceSeasonService
{
    /**
     * @return array{startDate: string, endDate: string, seasonName: string, seasonId: string}
     */
    public function resolveSeason(?int $year = null, ?string $season = null, ?Carbon $referenceDate = null): array
    {
        if ($year === null) {
            $date = $referenceDate ? $referenceDate->copy() : Carbon::now();
        } else {
            $normalized = strtolower((string) $season);
            $date = match ($normalized) {
                'yala' => Carbon::create($year, 3, 1),
                'maha' => Carbon::create($year, 10, 1),
                default => $referenceDate ? $referenceDate->copy() : Carbon::now(),
            };
        }

        $currentYear = $date->year;
        $currentMonth = $date->month;

        if ($date->between(Carbon::create($currentYear, 3, 1)->startOfDay(), Carbon::create($currentYear, 9, 30)->endOfDay())) {
            return [
                'startDate' => "{$currentYear}-03-01",
                'endDate' => "{$currentYear}-09-30",
                'seasonName' => "{$currentYear} Yala",
                'seasonId' => "{$currentYear}{$currentYear}",
            ];
        }

        if ($currentMonth === 1 || $currentMonth === 2) {
            $previousYear = $currentYear - 1;
            $febEnd = Carbon::create($currentYear, 2, 1)->isLeapYear() ? '29' : '28';

            return [
                'startDate' => "{$previousYear}-10-01",
                'endDate' => "{$currentYear}-02-{$febEnd}",
                'seasonName' => "{$previousYear}/{$currentYear} Maha",
                'seasonId' => "{$previousYear}{$currentYear}",
            ];
        }

        $nextYear = $currentYear + 1;
        $febEnd = Carbon::create($nextYear, 2, 1)->isLeapYear() ? '29' : '28';

        return [
            'startDate' => "{$currentYear}-10-01",
            'endDate' => "{$nextYear}-02-{$febEnd}",
            'seasonName' => "{$currentYear}/{$nextYear} Maha",
            'seasonId' => "{$currentYear}{$nextYear}",
        ];
    }
}
