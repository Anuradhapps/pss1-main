<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Collector;
use App\Services\Surveillance\PestRiskCalculator;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Provides district- and duration-scoped pest surveillance summaries and formatted field notes.
 * Delegates all core risk-code calculations to PestRiskCalculator.
 */
class PestInfoService
{
    protected textCorrectionService $textService;
    protected PestRiskCalculator $calculator;

    public function __construct(textCorrectionService $textService, ?PestRiskCalculator $calculator = null)
    {
        $this->textService = $textService;
        $this->calculator = $calculator ?? app(PestRiskCalculator::class);
    }

    public function getGallMidgeCode($tillerTotal, $pestTotal): array
    {
        return $this->calculator->getGallMidgeCode($tillerTotal, $pestTotal);
    }

    public function getLeaffolderCode($tillerTotal, $pestTotal): array
    {
        return $this->calculator->getLeaffolderCode($tillerTotal, $pestTotal);
    }

    public function getYellowStemBorerCode($tillerTotal, $pestTotal): array
    {
        return $this->calculator->getYellowStemBorerCode($tillerTotal, $pestTotal);
    }

    public function getBphWbphCode($tillerTotal, $pestTotal): array
    {
        return $this->calculator->getBphWbphCode($tillerTotal, $pestTotal);
    }

    public function getPaddyBugCode($tillerTotal, $pestTotal, $collectorsCount = 0): array
    {
        return $this->calculator->getPaddyBugCode($tillerTotal, $pestTotal, (int) $collectorsCount);
    }

    public function avarageCalculate($collectors): array
    {
        $collection = $collectors instanceof Collection ? $collectors : collect($collectors);
        $base = $this->calculator->averageByCollectors($collection);

        if ($collection->isEmpty()) {
            return $base;
        }

        $otherInfo = [];
        foreach ($collection as $collector) {
            if (! $collector) {
                continue;
            }
            foreach ($collector->commonDataCollect as $commonData) {
                if (! empty($commonData->otherinfo)) {
                    $aiRange = $this->textService->correctText($collector->getAiRange?->name ?? 'Unknown');
                    $note = $this->textService->correctText((string) $commonData->otherinfo);
                    $otherInfo[] = $aiRange . ' --> ' . $note;
                }
            }
        }

        return [
            'pests' => $base['pests'],
            'OtherInfo' => $otherInfo,
        ];
    }

    public function avarageCalculateByDates($collectors, $dates): array
    {
        $collection = $collectors instanceof Collection ? $collectors : collect($collectors);
        if ($collection->isEmpty()) {
            return ['pests' => $this->calculator->emptyPestCodes(), 'OtherInfo' => []];
        }

        $endDate = Carbon::today();
        $startDate = Carbon::today()->subDays((int) $dates);

        $noOfTillers = 0;
        $thrips = 0;
        $thripsCount = 0;
        $gallMidge = 0;
        $leaffolder = 0;
        $yellowStemBorer = 0;
        $bphWbph = 0;
        $paddyBug = 0;
        $otherInfo = [];

        foreach ($collection as $collector) {
            foreach ($collector->commonDataCollect as $commonData) {
                if (empty($commonData->c_date) || ! Carbon::parse($commonData->c_date)->between($startDate, $endDate)) {
                    continue;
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

                if (! empty($commonData->otherinfo)) {
                    $otherInfo[] = [
                        'aiRange' => $this->textService->correctText($collector->getAiRange?->name ?? 'Unknown'),
                        'region' => $this->textService->correctText($collector->region?->name ?? 'Unknown'),
                        'otherInfo' => $this->textService->correctText((string) $commonData->otherinfo),
                        'phone' => $collector->phone_no ?? 'N/A',
                        'name' => $collector->user?->name ?? 'Unknown',
                    ];
                }
            }
        }

        $thripsCode = $this->calculator->snapAverageCode($thripsCount > 0 ? $thrips / $thripsCount : 0);

        return [
            'pests' => [
                'thrips' => $thripsCode,
                'gallMidge' => $noOfTillers > 0 ? $this->calculator->getGallMidgeCode($noOfTillers, $gallMidge)['code'] : 0,
                'leaffolder' => $noOfTillers > 0 ? $this->calculator->getLeaffolderCode($noOfTillers, $leaffolder)['code'] : 0,
                'yellowStemBorer' => $noOfTillers > 0 ? $this->calculator->getYellowStemBorerCode($noOfTillers, $yellowStemBorer)['code'] : 0,
                'bphWbph' => $noOfTillers > 0 ? $this->calculator->getBphWbphCode($noOfTillers, $bphWbph)['code'] : 0,
                'paddyBug' => $this->calculator->getPaddyBugCode($noOfTillers, $paddyBug, $collection->count())['code'],
            ],
            'OtherInfo' => $otherInfo,
        ];
    }

    public function avarageCalculateByCommonData($commonDatas): array
    {
        return $this->calculator->averageByCommonData($commonDatas instanceof Collection ? $commonDatas : collect($commonDatas));
    }

    public function getNearestCode($value, $possibleCodes): int
    {
        return $this->calculator->getNearestCode($value, $possibleCodes);
    }

    public function filterCollectorsByDistrictAndDuration(?int $districtId = null, ?int $days = null): Collection
    {
        $query = Collector::with(['commonDataCollect.pestDataCollect', 'getAiRange', 'region', 'user']);

        if (! empty($districtId) && $districtId !== 0) {
            $query->where('district', $districtId);
        }

        if (! empty($days) && $days > 0) {
            $query->whereHas('commonDataCollect', function ($q) use ($days) {
                $startDate = Carbon::now()->subDays($days)->startOfDay();
                $q->where('c_date', '>=', $startDate);
            });
        }

        return $query->get();
    }

    public function avaragePestCodeByDistrictAndDuration(?int $districtId = null, ?int $days = null): array
    {
        $effectiveDays = ($days !== null && $days > 0) ? $days : 7;
        $collectors = $this->filterCollectorsByDistrictAndDuration($districtId, $effectiveDays);

        return $this->avarageCalculateByDates($collectors, $effectiveDays);
    }
}
