<?php

declare(strict_types=1);

namespace App\Services\Surveillance;

use App\Models\Region;

/**
 * Shared presentation formatter for director dashboard collector PDF exports.
 * Ensures consistent column mapping across Deputy Director, PDA, and ETD dashboards.
 */
class CollectorDirectoryService
{
    /**
     * Format raw toPDFService::collectorsList() output into the nested Season -> Region -> District structure.
     *
     * @param  array<int, array{district: string, collectors: array<int, array<int, mixed>>}>  $rawData
     * @return array<int, array{season: string, regions: array<int, array<string, mixed>>}>
     */
    public function formatCollectorsForPdf(array $rawData, string $seasonName, ?int $regionId = null): array
    {
        $regionName = $regionId ? (Region::find($regionId)?->name ?? 'All Regions') : 'All Regions';
        $districts = [];

        foreach ($rawData as $districtData) {
            $collectors = [];
            foreach ($districtData['collectors'] as $col) {
                $collectors[] = [
                    'name' => $col[0] ?? '',
                    'asc' => $col[1] ?? '',
                    'ai_range' => $col[2] ?? '',
                    'phone' => $col[3] ?? '',
                    'joined_date' => $col[4] ?? '',
                    'email' => $col[5] ?? '',
                    'data_count' => $col[6] ?? 0,
                    'season' => $col[7] ?? $seasonName,
                ];
            }

            $districts[] = [
                'district' => $districtData['district'],
                'collectors' => $collectors,
            ];
        }

        return [
            [
                'season' => $seasonName,
                'regions' => [
                    [
                        'region' => $regionName,
                        'districts' => $districts,
                    ],
                ],
            ],
        ];
    }
}
