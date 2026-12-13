<?php

declare(strict_types=1);

namespace App\Services\Surveillance;

use App\Models\Collector;
use App\Models\CommonDataCollect;
use App\Models\Pest;
use App\Models\PestDataCollect;
use App\Services\PestAlertNotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Handles transactional creation and update of weekly pest surveillance records
 * and dispatches critical high-risk alerts (codes 7 and 9).
 */
class PestDataService
{
    public function __construct(
        private readonly PestRiskCalculator $calculator,
        private readonly PestAlertNotificationService $alertService
    ) {}

    public function createRecord(Collector $collector, string $userId, array $validated, Request $request): CommonDataCollect
    {
        return DB::transaction(function () use ($collector, $userId, $validated, $request) {
            $commonData = CommonDataCollect::create([
                'user_id' => $userId,
                'collector_id' => $collector->id,
                'c_date' => Carbon::createFromFormat('d-m-Y', $validated['date_collected']),
                'temperature' => $request->input('temperature', 0),
                'growth_s_c' => $validated['growth_s_c'],
                'numbrer_r_day' => $validated['numbrer_r_day'],
                'otherinfo' => $request->input('otherinfo'),
            ]);

            $this->persistPestObservations($commonData, $collector, $request);

            return $commonData;
        });
    }

    public function updateRecord(CommonDataCollect $commonData, array $validated, Request $request): CommonDataCollect
    {
        $commonData->loadMissing(['collector.user', 'collector.getDistrict']);

        return DB::transaction(function () use ($commonData, $validated, $request) {
            $commonData->update([
                'c_date' => Carbon::createFromFormat('d-m-Y', $validated['date_collected']),
                'temperature' => $request->input('temperature', 0),
                'growth_s_c' => $validated['growth_s_c'],
                'numbrer_r_day' => $validated['numbrer_r_day'],
                'otherinfo' => $request->input('otherinfo'),
            ]);

            PestDataCollect::where('common_data_collectors_id', $commonData->id)->delete();

            $this->persistPestObservations($commonData, $commonData->collector, $request);

            return $commonData;
        });
    }

    private function persistPestObservations(CommonDataCollect $commonData, ?Collector $collector, Request $request): void
    {
        $tillerLocations = collect(range(1, 10))
            ->map(fn (int $i) => max(0, intval($request->input("Number_Of_Tillers_location_{$i}", 0))));

        $totalTillers = (int) $tillerLocations->sum();

        PestDataCollect::create([
            'common_data_collectors_id' => $commonData->id,
            'pest_name' => 'Number_Of_Tillers',
            'location_1' => $tillerLocations[0],
            'location_2' => $tillerLocations[1],
            'location_3' => $tillerLocations[2],
            'location_4' => $tillerLocations[3],
            'location_5' => $tillerLocations[4],
            'location_6' => $tillerLocations[5],
            'location_7' => $tillerLocations[6],
            'location_8' => $tillerLocations[7],
            'location_9' => $tillerLocations[8],
            'location_10' => $tillerLocations[9],
            'total' => $totalTillers,
            'mean' => 0,
            'code' => 0,
        ]);

        $collectorUserId = $collector?->user_id ?? $commonData->user_id;
        $collectorName = $collector?->user?->name ?? 'Unknown collector';
        $collectorPhone = $collector?->phone_no ?? 'N/A';
        $districtName = $collector?->getDistrict?->name ?? 'Unknown district';

        foreach (Pest::all() as $pest) {
            if ($pest->name === 'Thrips') {
                $thripsCode = max(0, intval($request->input($pest->id . 'all_location', 0)));

                PestDataCollect::create([
                    'common_data_collectors_id' => $commonData->id,
                    'pest_name' => $pest->name,
                    'location_1' => 0,
                    'location_2' => 0,
                    'location_3' => 0,
                    'location_4' => 0,
                    'location_5' => 0,
                    'location_6' => 0,
                    'location_7' => 0,
                    'location_8' => 0,
                    'location_9' => 0,
                    'location_10' => 0,
                    'total' => 0,
                    'mean' => 0,
                    'code' => $thripsCode,
                ]);

                if (in_array($thripsCode, [7, 9], true)) {
                    $this->alertService->notifyIfHighRisk(
                        $pest->name,
                        $thripsCode,
                        $collectorUserId,
                        $collectorName,
                        $collectorPhone,
                        $districtName
                    );
                }

                continue;
            }

            $pestCounts = collect(range(1, 10))
                ->map(fn (int $i) => max(0, intval($request->input("{$pest->id}_location_{$i}", 0))));

            $totalPests = (int) $pestCounts->sum();
            [$mean, $code] = $this->calculator->calculatePestCode($pest->name, $totalTillers, $totalPests);

            PestDataCollect::create([
                'common_data_collectors_id' => $commonData->id,
                'pest_name' => $pest->name,
                'location_1' => $pestCounts[0],
                'location_2' => $pestCounts[1],
                'location_3' => $pestCounts[2],
                'location_4' => $pestCounts[3],
                'location_5' => $pestCounts[4],
                'location_6' => $pestCounts[5],
                'location_7' => $pestCounts[6],
                'location_8' => $pestCounts[7],
                'location_9' => $pestCounts[8],
                'location_10' => $pestCounts[9],
                'total' => $totalPests,
                'mean' => $mean,
                'code' => $code,
            ]);

            if (in_array($code, [7, 9], true)) {
                $this->alertService->notifyIfHighRisk(
                    $pest->name,
                    (int) $code,
                    $collectorUserId,
                    $collectorName,
                    $collectorPhone,
                    $districtName
                );
            }
        }
    }
}
