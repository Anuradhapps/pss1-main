<?php

namespace App\Services;

use App\Models\Collector;
use App\Models\district;

class toPDFService
{


    public function collectorsList(int|array|null $district = null, ?int $region = null, ?string $seasonid = null)
    {
        // Build query with eager loading
        $query = Collector::with([
            'user',
            'getAsCenter',
            'getAiRange',
            'riceSeason',
            'getDistrict'
        ])->withCount('commonDataCollect')
          ->whereHas('user', fn($q) => $q->where('name', '!=', 'npssoldata'));
        if ($seasonid) {
            $query->where(
                'rice_season_id',
                $seasonid
            );
        }
        // Apply filters only if provided
        if ($district !== null && $district !== []) {
            if (is_array($district)) {
                $query->whereIn('district', $district);
            } else {
                $query->where('district', $district);
            }
        }
        if ($region) {
            $query->where('region_id', $region);
        }

        // Fetch and group by district_id
        $collectors = $query->get()->groupBy('district');

        $result = [];

        foreach ($collectors as $districtId => $collectorGroup) {
            $districtModel = $collectorGroup->first()?->getDistrict ?? district::find($districtId);
            $subresult = [
                'district' => $districtModel ? $districtModel->name : 'Unknown',
                'collectors' => []
            ];

            foreach ($collectorGroup as $collector) {
                $subresult['collectors'][] = [
                    $collector->user->name ?? '',
                    $collector->getAsCenter->name ?? '',
                    $collector->getAiRange->name ?? '',
                    $collector->phone_no ?? '',
                    $collector->date_establish ?? '',
                    $collector->user->email ?? '',
                    $collector->common_data_collect_count ?? 0,
                    $collector->riceSeason->name ?? '',
                ];
            }

            $result[] = $subresult;
        }
        return $result;
    }
}
