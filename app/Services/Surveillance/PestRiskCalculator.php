<?php

declare(strict_types=1);

namespace App\Services\Surveillance;

use Illuminate\Support\Collection;

/**
 * Authoritative pest risk code calculator for the National Pest Surveillance System (NPSS).
 *
 * Implements Sri Lanka Department of Agriculture standard surveillance damage scales
 * (risk codes: 0 = None, 1 = Very Low, 3 = Low, 5 = Economic Threshold, 7 = High, 9 = Critical).
 */
class PestRiskCalculator
{
    public const VALID_CODES = [0, 1, 3, 5, 7, 9];
    public const DAMAGE_CODES = [1, 3, 5, 7, 9];

    /**
     * Calculate [mean, code] for a single pest entry given total tillers and total pest count.
     *
     * @return array{0: float|int, 1: int}
     */
    public function calculatePestCode(string $pestName, int $totalTillers, int $totalPests): array
    {
        $result = match ($pestName) {
            'Gall Midge' => $this->getGallMidgeCode($totalTillers, $totalPests),
            'Leaffolder' => $this->getLeaffolderCode($totalTillers, $totalPests),
            'Yellow Stem Borer' => $this->getYellowStemBorerCode($totalTillers, $totalPests),
            'BPH+WBPH' => $this->getBphWbphCode($totalTillers, $totalPests),
            'Paddy Bug' => $this->getPaddyBugCode($totalTillers, $totalPests),
            default => ['mean' => 0, 'code' => 0],
        };

        return [$result['mean'], $result['code']];
    }

    /**
     * Gall Midge damage index based on percentage of affected tillers.
     *
     * @return array{mean: float|int, code: int}
     */
    public function getGallMidgeCode(int|float $tillerTotal, int|float $pestTotal): array
    {
        if ($tillerTotal <= 0) {
            return ['mean' => 0, 'code' => 0];
        }

        $mean = ($pestTotal / $tillerTotal) * 100;

        $code = match (true) {
            $mean <= 0 => 0,
            $mean <= 1 => 1,
            $mean < 6 => 3,
            $mean < 11 => 5,
            $mean < 26 => 7,
            default => 9,
        };

        return ['mean' => round($mean, 2), 'code' => $code];
    }

    /**
     * Leaffolder damage index based on percentage of affected tillers.
     *
     * @return array{mean: float|int, code: int}
     */
    public function getLeaffolderCode(int|float $tillerTotal, int|float $pestTotal): array
    {
        if ($tillerTotal <= 0) {
            return ['mean' => 0, 'code' => 0];
        }

        $mean = ($pestTotal / $tillerTotal) * 100;

        $code = match (true) {
            $mean <= 0 => 0,
            $mean < 6 => 1,
            $mean < 11 => 3,
            $mean < 21 => 5,
            $mean < 51 => 7,
            default => 9,
        };

        return ['mean' => round($mean, 2), 'code' => $code];
    }

    /**
     * Yellow Stem Borer damage index based on percentage of affected tillers.
     *
     * @return array{mean: float|int, code: int}
     */
    public function getYellowStemBorerCode(int|float $tillerTotal, int|float $pestTotal): array
    {
        if ($tillerTotal <= 0) {
            return ['mean' => 0, 'code' => 0];
        }

        $mean = ($pestTotal / $tillerTotal) * 100;

        $code = match (true) {
            $mean <= 0 => 0,
            $mean < 2 => 1,
            $mean < 4 => 3,
            $mean < 11 => 5,
            $mean < 51 => 7,
            default => 9,
        };

        return ['mean' => round($mean, 2), 'code' => $code];
    }

    /**
     * Brown Planthopper / White-Backed Planthopper index (count per tiller, NOT percentage).
     *
     * @return array{mean: float|int, code: int}
     */
    public function getBphWbphCode(int|float $tillerTotal, int|float $pestTotal): array
    {
        if ($tillerTotal <= 0) {
            return ['mean' => 0, 'code' => 0];
        }

        $mean = $pestTotal / $tillerTotal;

        $code = match (true) {
            $mean <= 0 => 0,
            $mean < 2 => 1,
            $mean < 6 => 3,
            $mean < 11 => 5,
            $mean < 21 => 7,
            default => 9,
        };

        return ['mean' => round($mean, 2), 'code' => $code];
    }

    /**
     * Paddy Bug index based on mean bugs per 10 sampled locations (optionally averaged across collectors).
     *
     * @return array{mean: float|int, code: int}
     */
    public function getPaddyBugCode(int|float $tillerTotal, int|float $pestTotal, int $collectorCount = 0): array
    {
        if ($pestTotal <= 0) {
            return ['mean' => 0, 'code' => 0];
        }

        $mean = $pestTotal / 10;
        if ($collectorCount > 0) {
            $mean = $mean / $collectorCount;
        }

        $code = match (true) {
            $mean <= 0 => 0,
            $mean < 2 => 1,
            $mean < 5 => 3,
            $mean < 16 => 5,
            $mean < 21 => 7,
            default => 9,
        };

        return ['mean' => round($mean, 2), 'code' => $code];
    }

    /**
     * Aggregate average pest risk codes across a collection of Collector models.
     *
     * @return array{pests: array<string, int>}
     */
    public function averageByCollectors(Collection $collectors): array
    {
        if ($collectors->isEmpty()) {
            return ['pests' => $this->emptyPestCodes()];
        }

        $noOfTillers = 0;
        $thrips = 0;
        $thripsCount = 0;
        $gallMidge = 0;
        $leaffolder = 0;
        $yellowStemBorer = 0;
        $bphWbph = 0;
        $paddyBug = 0;

        foreach ($collectors as $collector) {
            if (! $collector) {
                continue;
            }
            foreach ($collector->commonDataCollect as $commonData) {
                foreach ($commonData->pestDataCollect as $pestData) {
                    match ($pestData->pest_name) {
                        'Number_Of_Tillers' => $noOfTillers += (int) $pestData->total,
                        'Thrips' => (function () use (&$thripsCount, &$thrips, $pestData) {
                            $thripsCount++;
                            $thrips += (int) $pestData->code;
                        })(),
                        'Gall Midge' => $gallMidge += (int) $pestData->total,
                        'Leaffolder' => $leaffolder += (int) $pestData->total,
                        'Yellow Stem Borer' => $yellowStemBorer += (int) $pestData->total,
                        'BPH+WBPH' => $bphWbph += (int) $pestData->total,
                        'Paddy Bug' => $paddyBug += (int) $pestData->total,
                        default => null,
                    };
                }
            }
        }

        $thripsCode = $this->snapAverageCode($thripsCount > 0 ? $thrips / $thripsCount : 0);
        $paddyBugCode = $this->getPaddyBugCode($noOfTillers, $paddyBug, $collectors->count())['code'];

        return [
            'pests' => [
                'thrips' => $thripsCode,
                'gallMidge' => $noOfTillers > 0 ? $this->getGallMidgeCode($noOfTillers, $gallMidge)['code'] : 0,
                'leaffolder' => $noOfTillers > 0 ? $this->getLeaffolderCode($noOfTillers, $leaffolder)['code'] : 0,
                'yellowStemBorer' => $noOfTillers > 0 ? $this->getYellowStemBorerCode($noOfTillers, $yellowStemBorer)['code'] : 0,
                'bphWbph' => $noOfTillers > 0 ? $this->getBphWbphCode($noOfTillers, $bphWbph)['code'] : 0,
                'paddyBug' => $paddyBugCode,
            ],
        ];
    }

    /**
     * Aggregate average pest codes, temperature, and rainy days across CommonDataCollect records.
     *
     * @return array{pests: array<string, int>, temperature: float|int, rainnyDays: float|int}
     */
    public function averageByCommonData(Collection $commonDatas): array
    {
        if ($commonDatas->isEmpty()) {
            return [
                'pests' => $this->emptyPestCodes(),
                'temperature' => 0,
                'rainnyDays' => 0,
            ];
        }

        $noOfTillers = 0;
        $thrips = 0;
        $thripsCount = 0;
        $gallMidge = 0;
        $leaffolder = 0;
        $yellowStemBorer = 0;
        $bphWbph = 0;
        $paddyBug = 0;
        $temperature = 0.0;
        $rainnyDays = 0.0;
        $tempCount = 0;
        $rainCount = 0;

        foreach ($commonDatas as $commonData) {
            if (is_numeric($commonData->temperature) && (float) $commonData->temperature != 0.0) {
                $tempCount++;
                $temperature += (float) $commonData->temperature;
            }
            if (is_numeric($commonData->numbrer_r_day) && (float) $commonData->numbrer_r_day != 0.0) {
                $rainCount++;
                $rainnyDays += (float) $commonData->numbrer_r_day;
            }

            foreach ($commonData->pestDataCollect as $pestData) {
                match ($pestData->pest_name) {
                    'Number_Of_Tillers' => $noOfTillers += (int) $pestData->total,
                    'Thrips' => (function () use (&$thripsCount, &$thrips, $pestData) {
                        $thripsCount++;
                        $thrips += (int) $pestData->code;
                    })(),
                    'Gall Midge' => $gallMidge += (int) $pestData->total,
                    'Leaffolder' => $leaffolder += (int) $pestData->total,
                    'Yellow Stem Borer' => $yellowStemBorer += (int) $pestData->total,
                    'BPH+WBPH' => $bphWbph += (int) $pestData->total,
                    'Paddy Bug' => $paddyBug += (int) $pestData->total,
                    default => null,
                };
            }
        }

        $thripsCode = $this->snapAverageCode($thripsCount > 0 ? $thrips / $thripsCount : 0);

        return [
            'pests' => [
                'thrips' => $thripsCode,
                'gallMidge' => $noOfTillers > 0 ? $this->getGallMidgeCode($noOfTillers, $gallMidge)['code'] : 0,
                'leaffolder' => $noOfTillers > 0 ? $this->getLeaffolderCode($noOfTillers, $leaffolder)['code'] : 0,
                'yellowStemBorer' => $noOfTillers > 0 ? $this->getYellowStemBorerCode($noOfTillers, $yellowStemBorer)['code'] : 0,
                'bphWbph' => $noOfTillers > 0 ? $this->getBphWbphCode($noOfTillers, $bphWbph)['code'] : 0,
                'paddyBug' => $this->getPaddyBugCode($noOfTillers, $paddyBug)['code'],
            ],
            'temperature' => $tempCount > 0 ? $temperature / $tempCount : 0,
            'rainnyDays' => $rainCount > 0 ? round($rainnyDays / $rainCount) : 0,
        ];
    }

    /**
     * Snap a floating-point average to the nearest valid NPSS risk code.
     *
     * @param  array<int, int>  $possibleCodes
     */
    public function getNearestCode(int|float $value, array $possibleCodes = self::VALID_CODES): int
    {
        return (int) array_reduce($possibleCodes, function ($carry, $item) use ($value) {
            return (abs($item - $value) < abs($carry - $value)) ? $item : $carry;
        }, $possibleCodes[0]);
    }

    /**
     * Snap an averaged pest damage score strictly onto the NPSS discrete scale:
     * 0 when no damage is present, or 1, 3, 5, 7, 9 whenever damage > 0.
     * Midpoint ties (2, 4, 6, 8) round conservatively upward to the higher risk tier.
     */
    public function snapAverageCode(int|float $value): int
    {
        if ($value <= 0) {
            return 0;
        }

        return match (true) {
            $value < 2 => 1,
            $value < 4 => 3,
            $value < 6 => 5,
            $value < 8 => 7,
            default => 9,
        };
    }

    /**
     * @return array<string, int>
     */
    public function emptyPestCodes(): array
    {
        return [
            'thrips' => 0,
            'gallMidge' => 0,
            'leaffolder' => 0,
            'yellowStemBorer' => 0,
            'bphWbph' => 0,
            'paddyBug' => 0,
        ];
    }
}
