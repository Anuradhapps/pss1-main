<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Charts\AllSeasonChart;
use App\Charts\ChartAi;
use App\Charts\ChartASC;
use App\Charts\ChartDistrict;
use App\Charts\ChartProvince;
use App\Charts\ChartSeason;
use App\Models\Collector;
use App\Models\district;
use App\Models\Province;
use App\Models\RiceSeason;
use App\Services\Surveillance\PestRiskCalculator;
use App\Services\Surveillance\RiceSeasonService;
use Illuminate\Http\Request;

class ChartController extends Controller
{
    protected PestRiskCalculator $calculator;
    public $season;

    public function __construct(?RiceSeasonService $seasonService = null, ?PestRiskCalculator $calculator = null)
    {
        $seasonService = $seasonService ?? app(RiceSeasonService::class);
        $this->calculator = $calculator ?? app(PestRiskCalculator::class);
        $this->season = $seasonService->resolveSeason();
    }
    public function index()
    {
        $provinces = Province::select('id', 'name')->get();
        $districts = district::select('id', 'name')->get();

        $allProvinces = $provinces->pluck('name')->unique();
        $allDistricts = $districts->pluck('name')->unique();

        $activeProvinceIds = Collector::distinct()->pluck('province')->flip();
        $activeDistrictIds = Collector::distinct()->pluck('district')->flip();

        $dataHaveProvinces = $provinces
            ->filter(fn ($province) => $activeProvinceIds->has($province->id))
            ->pluck('name')
            ->values()
            ->all();

        $dataHaveDistricts = $districts
            ->filter(fn ($district) => $activeDistrictIds->has($district->id))
            ->pluck('name')
            ->values()
            ->all();

        return view('chart.index', [
            'allProvinces' => $allProvinces,
            'allDistricts' => $allDistricts,
            'dataHaveProvinces' => $dataHaveProvinces,
            'dataHaveDistricts' => $dataHaveDistricts,
            'collectorCount' => Collector::count(),
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Request $request) {}

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }

    public function chart(
        ChartAi $chartAi,
        ChartASC $chartASC,
        ChartDistrict $chartDistrict,
        ChartProvince $chartProvince,
        ChartSeason $chartSeason,
        Request $request
    ) {
        $request->validate([
            'season' => 'required',
        ]);

        if ($request->province && $request->district && $request->as_center && $request->ai_range && $request->season) {
            $aiCollector = Collector::with(['user', 'riceSeason'])
                ->where('ai_range', $request->ai_range)
                ->where('rice_season_id', $request->season)
                ->get();

            if ($aiCollector->isEmpty()) {
                return redirect()->route('chart.index')->with('error', 'No collector found');
            }

            return view('chart.collectors', ['collectors' => $aiCollector]);
        } elseif ($request->province && $request->district && $request->as_center && $request->season) {
            $ascCollectors = Collector::with(['user', 'riceSeason'])
                ->where('asc', $request->as_center)
                ->where('rice_season_id', $request->season)
                ->get();

            if ($ascCollectors->isEmpty()) {
                return redirect()->route('chart.index')->with('error', 'No data found');
            }

            $pestData = $this->calculator->averageByCollectors($ascCollectors);
            $pestData['as_center'] = $request->as_center;
            $pestData['season'] = $request->season;

            return view('chart.showASC', [
                'chart' => $chartASC->build($pestData),
            ]);
        } elseif ($request->province && $request->district && $request->season) {
            $districtCollectors = Collector::with(['user', 'riceSeason'])
                ->where('district', $request->district)
                ->where('rice_season_id', $request->season)
                ->get();

            if ($districtCollectors->isEmpty()) {
                return redirect()->route('chart.index')->with('error', 'No data found');
            }

            $pestData = $this->calculator->averageByCollectors($districtCollectors);
            $pestData['district'] = $request->district;
            $pestData['season'] = $request->season;

            return view('chart.showDistrict', [
                'chart' => $chartDistrict->build($pestData),
            ]);
        } elseif ($request->province && $request->season) {
            $provinceCollectors = Collector::with(['user', 'riceSeason'])
                ->where('province', $request->province)
                ->where('rice_season_id', $request->season)
                ->get();

            if ($provinceCollectors->isEmpty()) {
                return redirect()->route('chart.index')->with('error', 'No data found');
            }

            $pestData = $this->calculator->averageByCollectors($provinceCollectors);
            $pestData['province'] = $request->province;
            $pestData['season'] = $request->season;

            return view('chart.showProvince', [
                'chart' => $chartProvince->build($pestData),
            ]);
        } elseif ($request->season) {
            $seasonCollectors = Collector::with(['user', 'riceSeason'])
                ->where('rice_season_id', $request->season)
                ->get();

            if ($seasonCollectors->isEmpty()) {
                return redirect()->route('chart.index')->with('error', 'No data found');
            }

            $pestData = $this->calculator->averageByCollectors($seasonCollectors);
            $pestData['season'] = $request->season;

            return view('chart.showSeason', [
                'chart' => $chartSeason->build($pestData),
            ]);
        }

        return redirect()->route('chart.index')->with('error', 'No data found');
    }


    public function allSeasonChart(AllSeasonChart $allSeasonChart, Request $request)
    {
        $collectorCount = 0;
        $seasons = RiceSeason::all();
        $sortBy = $request->get('sort_by');
        $collectors = null;
        $pestData = null;
        $result = ['location' => null, 'pestNames' => null, 'data' => []];

        if ($sortBy == 'allIsland') {
            $result['location'] = 'All Island';
            foreach ($seasons as $season) {
                $collectors = Collector::with([
                    'getDistrict',
                    'getProvince',
                    'getAsCenter',
                    'getAiRange',
                    'user',
                    'riceSeason',
                    'region',
                    'commonDataCollect'
                ])->where('rice_season_id', '=', $season->id)->get();
                if (!$collectors->count() == 0) {

                    $collectorCount += $collectors->count();
                    $pestData = $this->calculator->averageByCollectors($collectors);
                    $result['pestNames'] = array_keys($pestData['pests']);

                    $pestCodes = array_values($pestData['pests']);
                    array_push($result['data'], ['seasonName' => $season->name, 'pestCodes' => $pestCodes, 'collectorCount' => $collectors->count()]);
                }
            }
            if ($collectorCount == 0) {
                return redirect()->route('chart.index')->with('error', 'No data found');
            }
            // Mapping array
            $pestNameMap = [
                'thrips'          => 'Thrips',
                'gallMidge'       => 'Gall Midge',
                'leaffolder'      => 'Leaffolder',
                'yellowStemBorer' => 'Yellow Stem Borer',
                'bphWbph'         => 'BPH / WBPH',
                'paddyBug'        => 'Paddy Bug',
            ];

            // Convert values
            $result['pestNames'] = array_map(
                fn($name) => $pestNameMap[$name] ?? $name,
                $result['pestNames']
            );

            return view('chart.AllSeasonChart', ['chart' => $allSeasonChart->build($result)]);
        } elseif ($sortBy == 'province') {
            $provinceName = $request->get('province');

            $province = Province::where('name', '=', $provinceName)->first();
            if (! $province) {
                return redirect()->route('chart.index')->with('error', 'Province not found');
            }

            $result['location'] = $provinceName;
            foreach ($seasons as $season) {

                $collectors = Collector::with('commonDataCollect.pestDataCollect')
                    ->where('rice_season_id', '=', $season->id)
                    ->where('province', '=', $province->id)
                    ->get();
                if (!$collectors->count() == 0) {

                    $collectorCount += $collectors->count();
                    $pestData = $this->calculator->averageByCollectors($collectors);
                    $result['pestNames'] = array_keys($pestData['pests']);
                    $pestCodes = array_values($pestData['pests']);
                    array_push($result['data'], ['seasonName' => $season->name, 'pestCodes' => $pestCodes, 'collectorCount' => $collectors->count()]);
                }
            }

            if ($collectorCount == 0) {
                return redirect()->route('chart.index')->with('error', 'No data found');
            }
            // Mapping array
            $pestNameMap = [
                'thrips'          => 'Thrips',
                'gallMidge'       => 'Gall Midge',
                'leaffolder'      => 'Leaffolder',
                'yellowStemBorer' => 'Yellow Stem Borer',
                'bphWbph'         => 'BPH / WBPH',
                'paddyBug'        => 'Paddy Bug',
            ];

            // Convert values
            $result['pestNames'] = array_map(
                fn($name) => $pestNameMap[$name] ?? $name,
                $result['pestNames']
            );

            return view('chart.AllSeasonChart', ['chart' => $allSeasonChart->build($result)]);
        } elseif ($sortBy == 'district') {
            $districtName = $request->get('district');
            $district = district::where('name', '=', $districtName)->first();
            if (! $district) {
                return redirect()->route('chart.index')->with('error', 'District not found');
            }
            $result['location'] = $districtName;
            foreach ($seasons as $season) {

                $collectors = Collector::with('commonDataCollect.pestDataCollect')
                    ->where('rice_season_id', '=', $season->id)
                    ->where('district', '=', $district->id)
                    ->get();
                if (!$collectors->count() == 0) {
                    $collectorCount += $collectors->count();
                    $pestData = $this->calculator->averageByCollectors($collectors);
                    $result['pestNames'] = array_keys($pestData['pests']);
                    $pestCodes = array_values($pestData['pests']);
                    array_push($result['data'], ['seasonName' => $season->name, 'pestCodes' => $pestCodes, 'collectorCount' => $collectors->count()]);
                }
            }

            if ($collectorCount == 0) {
                return redirect()->route('chart.index')->with('error', 'No data found');
            }
            // Mapping array
            $pestNameMap = [
                'thrips'          => 'Thrips',
                'gallMidge'       => 'Gall Midge',
                'leaffolder'      => 'Leaffolder',
                'yellowStemBorer' => 'Yellow Stem Borer',
                'bphWbph'         => 'BPH / WBPH',
                'paddyBug'        => 'Paddy Bug',
            ];

            // Convert values
            $result['pestNames'] = array_map(
                fn($name) => $pestNameMap[$name] ?? $name,
                $result['pestNames']
            );
            return view('chart.AllSeasonChart', ['chart' => $allSeasonChart->build($result)]);
        } else {
            return redirect()->route('chart.index')->with('error', 'Invalid sort option');
        }
    }



    function chartAiShow($id, ChartAi $chartAi)
    {
        $aiCollector = Collector::with([
            'getProvince',
            'getDistrict',
            'getAsCenter',
            'getAiRange',
            'riceSeason',
            'commonDataCollect.pestDataCollect',
        ])->findOrFail($id);
        if ($aiCollector->commonDataCollect->isEmpty()) {
            return redirect()->route('chart.index')->with('error', 'No data found');
        }
        return view('chart.showAi', ['chart' => $chartAi->build($aiCollector), 'collector' => $aiCollector]);
    }
}
