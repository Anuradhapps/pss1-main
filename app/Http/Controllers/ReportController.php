<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\As_center;
use App\Models\Collector;
use App\Models\CommonDataCollect;
use App\Models\district;
use App\Models\Province;
use App\Services\Surveillance\PestRiskCalculator;
use App\Services\Surveillance\RiceSeasonService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public $thisSeasonId;
    public $thisSeason;
    protected PestRiskCalculator $calculator;

    public function __construct(?RiceSeasonService $seasonService = null, ?PestRiskCalculator $calculator = null)
    {
        $seasonService = $seasonService ?? app(RiceSeasonService::class);
        $this->calculator = $calculator ?? app(PestRiskCalculator::class);
        $this->thisSeason = $seasonService->resolveSeason();
        $this->thisSeasonId = $this->thisSeason['seasonId'];
    }

    public function index()
    {
        $collectors = Collector::where('rice_season_id', $this->thisSeasonId)
            ->join('common_data_collects', 'collectors.id', '=', 'common_data_collects.collector_id')
            ->join('pest_data_collects', 'common_data_collects.id', '=', 'pest_data_collects.common_data_collectors_id')
            ->where('common_data_collects.c_date', '>=', Carbon::now()->subWeeks(2))
            ->pluck('collectors.province')
            ->unique()
            ->toArray();

        $dataHaveProvinces = array_values($collectors);
        $provinces = Province::orderBy('name')->get();
        $districts = district::orderBy('name')->get();

        return view('report.index', [
            'dataHaveProvinces' => $dataHaveProvinces,
            'provinces' => $provinces,
            'districts' => $districts,
        ]);
    }


    public function last2weeksDataexportToPDF($id)
    {

        $endDate = Carbon::today(); // Today's date
        $startDate = Carbon::today()->subWeeks(2); // 2 weeks before today
        $province = Province::findOrFail($id);
        // Fetch data from the database
        $result = [];
        $result['startDate'] = $startDate->toDateString();
        $result['endDate'] = $endDate->toDateString();
        $result['province'] = $province->name;

        $districtIdArray = Collector::where('rice_season_id', $this->thisSeasonId)->where('province', $id)->get()->pluck('district')->unique()->toArray();

        foreach ($districtIdArray as $districtId) {
            $dividCount = 0;
            $subresult = ['districtName' => null, 'ascNames' => [], 'pestData' => []];
            $district = district::find($districtId);
            if (! $district) {
                continue;
            }
            $subresult['districtName'] = $district->name;
            $asc = Collector::where('rice_season_id', $this->thisSeasonId)->where('district', $districtId)
                ->whereHas('commonDataCollect', function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('c_date', [$startDate, $endDate]);
                })
                ->get()->pluck('asc')->unique()->toArray();
            foreach ($asc as $as) {
                $ascModel = As_center::find($as);
                if ($ascModel) {
                    $subresult['ascNames'][] = $ascModel->name;
                }
            }

            $collectors = Collector::where('rice_season_id', $this->thisSeasonId)
                ->where('district', $districtId)
                ->whereHas('commonDataCollect', function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('c_date', [$startDate, $endDate]);
                })
                ->get();

            $totTillers = 0;
            $totThripsCode = 0;
            $totGM = 0;
            $totLF = 0;
            $totYSB = 0;
            $totBPH = 0;
            $totPB = 0;
            foreach ($collectors as $collector) {
                $latestCommon = $collector->commonDataCollect()
                    ->with('pestDataCollect')
                    ->whereBetween('c_date', [$startDate, $endDate])
                    ->latest('c_date')
                    ->first();
                if (! $latestCommon) {
                    continue;
                }
                $dividCount++;
                foreach ($latestCommon->pestDataCollect as $pestData) {

                    switch ($pestData->pest_name) {
                        case 'Number_Of_Tillers':

                            $totTillers += $pestData->total;
                            break;
                        case 'Thrips':
                            $totThripsCode += $pestData->code;
                            break;
                        case 'Gall Midge':

                            $totGM += $pestData->total;
                            break;
                        case 'Leaffolder':
                            $totLF += $pestData->total;
                            break;
                        case 'Yellow Stem Borer':
                            $totYSB += $pestData->total;
                            break;
                        case 'BPH+WBPH':
                            $totBPH += $pestData->total;
                            break;
                        case 'Paddy Bug':
                            $totPB += $pestData->total;
                            break;
                        default:

                            break;
                    }
                }
            }

            $subresult['pestData']['Thrips'] = $totThripsCode;
            $subresult['pestData']['Gall_Midge'] = $totGM;
            $subresult['pestData']['Leaffolder'] = $totLF;
            $subresult['pestData']['Yellow_Stem_Borer'] = $totYSB;
            $subresult['pestData']['BPH+WBPH'] = $totBPH;
            $subresult['pestData']['Paddy_Bug'] = $totPB;
            if ($totThripsCode != 0 && $dividCount > 0) {
                $subresult['pestData']['Thrips'] = $this->calculator->getNearestCode(
                    floor($totThripsCode / $dividCount),
                    [1, 3, 5, 7, 9]
                );
            }

            if ($totGM != 0) {
                $subresult['pestData']['Gall_Midge'] = $this->calculator->getGallMidgeCode($totTillers, $totGM)['code'];
            }
            if ($totLF != 0) {
                $subresult['pestData']['Leaffolder'] = $this->calculator->getLeaffolderCode($totTillers, $totLF)['code'];
            }
            if ($totYSB != 0) {
                $subresult['pestData']['Yellow_Stem_Borer'] = $this->calculator->getYellowStemBorerCode($totTillers, $totYSB)['code'];
            }
            if ($totBPH != 0) {
                $subresult['pestData']['BPH+WBPH'] = $this->calculator->getBphWbphCode($totTillers, $totBPH)['code'];
            }
            if ($totPB != 0 && $dividCount > 0) {
                $subresult['pestData']['Paddy_Bug'] = $this->calculator->getPaddyBugCode($totTillers, $totPB, $dividCount)['code'];
            }
            $result['data'][] = $subresult;
        }

        $pdf = Pdf::loadView('report.reportThisWeek', ['records' => $result])->setPaper('a4', 'landscape');
        return $pdf->download("PPS_Memo ({$province->name}) {$startDate->toDateString()} to {$endDate->toDateString()}.pdf");
    }

    public function collectorsList()
    {
        // Eager load related models
        $collectors = Collector::with([
            'user',
            'getProvince',
            'region',
            'getDistrict',
            'getAsCenter',
            'getAiRange',
            'commonDataCollect',
            'riceSeason',
        ])
            ->whereHas('user', fn($q) => $q->where('name', '!=', 'npssoldata'))
            ->get()
            ->groupBy(fn($collector) => $collector->riceSeason) // Group by season
            ->map(
                fn($seasonGroup) =>
                $seasonGroup->groupBy(fn($collector) => $collector->region->name ?? 'Unknown Region') // Group by region
                    ->map(
                        fn($regionGroup) =>
                        $regionGroup->groupBy(fn($collector) => $collector->getDistrict->name ?? 'Unknown District') // Group by district
                    )
            );

        $result = [];
        $summary = [];

        // Define the district mapping for Inter Provincial region
        $interProvincialMapping = [
            'Kandy' => ['kandy', 'mathale', 'badulla'],
            'Hambantota' => ['rathnapura', 'hambantota'],
            'Anuradhapura' => ['kurunegala', 'anuradhapura', 'puttalam'],
        ];

        foreach ($collectors as $seasonKey => $regionGroups) {
            $season = json_decode($seasonKey);
            $seasonName = $season->name ?? 'Unknown Season';

            $seasonData = [
                'season' => $seasonName,
                'regions' => [],
            ];

            foreach ($regionGroups as $regionName => $districtGroups) {
                $regionData = [
                    'region' => $regionName,
                    'districts' => [],
                ];

                // Prepare a new array to merge districts for Inter Provincial region
                $mergedDistricts = [];

                foreach ($districtGroups as $districtName => $collectorGroup) {
                    if ($regionName === 'Inter Provincial') {
                        foreach ($interProvincialMapping as $combinedName => $districts) {
                            if (in_array(strtolower($districtName), $districts)) {
                                $districtName = $combinedName;
                                break;
                            }
                        }
                    }

                    // Merge collectors if district already exists
                    if (!isset($mergedDistricts[$districtName])) {
                        $mergedDistricts[$districtName] = collect();
                    }
                    $mergedDistricts[$districtName] = $mergedDistricts[$districtName]->merge($collectorGroup);
                }

                // Now build district data after merging
                foreach ($mergedDistricts as $districtName => $collectorGroup) {
                    $countGE4 = 0;
                    $countLT4 = 0;
                    $countZero = 0;

                    foreach ($collectorGroup as $collector) {
                        $dataCount = $collector->commonDataCollect->count();

                        if ($dataCount === 0) {
                            $countZero++;
                        } elseif ($dataCount >= 4) {
                            $countGE4++;
                        } else {
                            $countLT4++;
                        }
                    }

                    // Add to summary
                    $summary[] = [
                        'season' => $seasonName,
                        'region' => $regionName,
                        'district' => $districtName,
                        'collectorCount' => $collectorGroup->count(),
                        'countGE4' => $countGE4,
                        'countLT4' => $countLT4,
                        'countZero' => $countZero,
                    ];

                    // Prepare district data
                    $districtData = [
                        'district' => $districtName,
                        'collectors' => [],
                    ];

                    foreach ($collectorGroup as $collector) {
                        $districtData['collectors'][] = [
                            'name' => $collector->user->name ?? '',
                            'as_center' => $collector->getAsCenter->name ?? '',
                            'ai_range' => $collector->getAiRange->name ?? '',
                            'phone' => $collector->phone_no ?? '',
                            'email' => $collector->user->email ?? '',
                            'season' => $collector->riceSeason->name ?? '',
                            'data_count' => $collector->commonDataCollect->count() ?? 0,
                        ];
                    }

                    $regionData['districts'][] = $districtData;
                }

                $seasonData['regions'][] = $regionData;
            }

            $result[] = $seasonData;
        }

        // Generate PDF
        $pdf = Pdf::loadView('report.collectorsList', [
            'data' => $result,
            'summary' => $summary,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('collectors_list_' . Carbon::now()->format('Y_m_d_His') . '.pdf');
    }


    public function reportOfOtherInfo()
    {
        $commonDataCollects = CommonDataCollect::join('collectors', 'common_data_collects.collector_id', '=', 'collectors.id')
            ->join('districts', 'collectors.district', '=', 'districts.id')
            ->join('as_centers', 'collectors.asc', '=', 'as_centers.id')
            ->join('ai_ranges', 'collectors.ai_range', '=', 'ai_ranges.id')
            ->select(
                'districts.name as district_name',
                'as_centers.name as asc_name',
                'ai_ranges.name as ai_range_name',
                'common_data_collects.otherinfo',
                'common_data_collects.c_date'
            )
            ->orderBy('common_data_collects.c_date', 'desc')
            ->get();

        $seasonName = $this->thisSeason['seasonName'];

        // ✅ Use array instead of Options object
        $pdf = Pdf::loadView('report.reportOfOtherInfo', [
            'records' => $commonDataCollects,
            'season' => $seasonName
        ])
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'defaultFont' => 'IskoolaPota', // Sinhala font
                'isRemoteEnabled' => false,
            ]);

        return $pdf->download('reportOfOtherInfo_' . Carbon::now()->format('Y_m_d_His') . '.pdf');
    }
}
