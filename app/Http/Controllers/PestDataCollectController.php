<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Surveillance\StorePestDataRequest;
use App\Http\Requests\Surveillance\UpdatePestDataRequest;
use App\Models\Collector;
use App\Models\CommonDataCollect;
use App\Models\Pest;
use App\Models\PestDataCollect;
use App\Services\Surveillance\PestDataService;
use App\Services\Surveillance\PestRiskCalculator;
use App\Services\Surveillance\RiceSeasonService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class PestDataCollectController extends Controller
{
    public $totalTillers;
    public $thripsCode;
    public $totalPests;
    public $mean;
    public $code;
    public $thisSeasonId;
    public $thisSeason;

    protected PestRiskCalculator $calculator;
    protected PestDataService $pestDataService;
    protected RiceSeasonService $seasonService;

    public function __construct(
        ?PestRiskCalculator $calculator = null,
        ?PestDataService $pestDataService = null,
        ?RiceSeasonService $seasonService = null
    ) {
        $this->calculator = $calculator ?? app(PestRiskCalculator::class);
        $this->pestDataService = $pestDataService ?? app(PestDataService::class);
        $this->seasonService = $seasonService ?? app(RiceSeasonService::class);

        $this->thisSeason = $this->seasonService->resolveSeason();
        $this->thisSeasonId = $this->thisSeason['seasonId'];
    }

    public function index()
    {
        $user = Auth::user();

        $collector = Collector::with('commonDataCollect.pestDataCollect')
            ->where('user_id', $user->id)
            ->where('rice_season_id', $this->thisSeasonId)
            ->latest()
            ->first();

        if ($collector) {
            $commonData = CommonDataCollect::where('user_id', $user->id)
                ->latest()
                ->get();

            $pestCodes = $this->avarageCalculate(collect([$collector]));
            $labels = collect($pestCodes['pests'])->keys()->map(fn ($key) => ucwords(preg_replace('/(?<!^)[A-Z]/', ' $0', $key)))->toArray();
            $data = array_values($pestCodes['pests']);

            return view('pestData.index', [
                'CommonData' => $commonData,
                'collectorId' => $collector->id,
                'collector' => $collector,
                'pestLabels' => $labels,
                'pestCode' => $data,
            ]);
        }

        if (is_admin()) {
            return redirect()->route('admin.collector.records')
                ->with('error', 'Please create a Collector first.');
        }

        return redirect()->route('collector.create')
            ->with('error', 'Please create a Collector first.');
    }

    public function view($id)
    {
        $collector = Collector::with('commonDataCollect.pestDataCollect')->find($id);

        if ($collector) {
            $this->authorize('view', $collector);

            $pestCodes = $this->avarageCalculate(collect([$collector]));
            $labels = collect($pestCodes['pests'])->keys()->map(fn ($key) => ucwords(preg_replace('/(?<!^)[A-Z]/', ' $0', $key)))->toArray();
            $data = array_values($pestCodes['pests']);

            $commonData = CommonDataCollect::where('collector_id', $collector->id)
                ->latest()
                ->paginate(10);

            return view('pestData.index', [
                'CommonData' => $commonData,
                'collectorId' => $collector->id,
                'collector' => $collector,
                'pestLabels' => $labels,
                'pestCode' => $data,
            ]);
        }

        if (is_admin()) {
            return redirect()->route('admin.collector.records')
                ->with('error', 'Please create a Collector first.');
        }

        return redirect()->route('collector.create')
            ->with('error', 'Please create a Collector first.');
    }

    public function create($id)
    {
        $collector = Collector::findOrFail($id);
        $this->authorize('view', $collector);

        $latestCommonData = $collector
            ->commonDataCollect()
            ->latest('created_at')
            ->first();

        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        if (Auth::user()->name != 'npssoldata') {
            if ($latestCommonData && Carbon::parse($latestCommonData->created_at)->between($startOfWeek, $endOfWeek)) {
                return redirect()->back()->with('error', 'You have already submitted data for this week. Please add new data next week.');
            }
        }

        return view('pestData.create', [
            'pests' => Pest::all(),
            'collectorId' => $id,
        ]);
    }

    public function store($id, StorePestDataRequest $request)
    {
        $collector = Collector::with(['user', 'getDistrict'])->find($id);

        if (! $collector) {
            return redirect()->back()->withErrors('Collector not found.');
        }

        $this->authorize('update', $collector);

        $this->pestDataService->createRecord($collector, (string) Auth::id(), $request->validated(), $request);

        return redirect()->route('pestdata.view', $id)
            ->with('success', 'Pest Data created successfully.');
    }

    public function show($Id)
    {
        $commonData = CommonDataCollect::with('collector')->findOrFail($Id);
        $this->authorize('view', $commonData);

        $pestsData = PestDataCollect::where('common_data_collectors_id', $Id)->get();

        return view('pestData.show', [
            'pestsData' => $pestsData,
            'commonData' => $commonData,
            'pests' => Pest::all(),
        ]);
    }

    public function edit($Id)
    {
        $commonData = CommonDataCollect::with('collector')->findOrFail($Id);
        $this->authorize('update', $commonData);

        $pestsData = PestDataCollect::where('common_data_collectors_id', $Id)->get();

        return view('pestData.edit', [
            'pestsData' => $pestsData,
            'commonData' => $commonData,
            'pests' => Pest::all(),
        ]);
    }

    public function update($id, UpdatePestDataRequest $request)
    {
        $commonDataCollect = CommonDataCollect::with('collector.user', 'collector.getDistrict')->findOrFail($id);
        $this->authorize('update', $commonDataCollect);

        $this->pestDataService->updateRecord($commonDataCollect, $request->validated(), $request);

        return redirect()->route('pestdata.view', $commonDataCollect->collector_id)
            ->with('success', 'Pest Data updated successfully.');
    }

    public function destroy($id)
    {
        $commonData = CommonDataCollect::with('collector')->findOrFail($id);
        $this->authorize('delete', $commonData);

        $collectorId = $commonData->collector_id;
        $commonData->delete();

        return redirect()->route('pestdata.view', $collectorId)
            ->with('success', 'Pest Data deleted successfully.');
    }

    public function adminDestroy($id)
    {
        $commonData = CommonDataCollect::findOrFail($id);
        $this->authorize('delete', $commonData);

        $commonData->delete();

        return redirect()->back()->with('success', 'Pest data deleted successfully.');
    }

    // Backwards-compatible delegators to PestRiskCalculator (single source of truth)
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

    public function getPaddyBugCode($tillerTotal, $pestTotal, $collectorCount = 0): array
    {
        return $this->calculator->getPaddyBugCode($tillerTotal, $pestTotal, (int) $collectorCount);
    }

    public function avarageCalculate($collectors): array
    {
        return $this->calculator->averageByCollectors($collectors instanceof Collection ? $collectors : collect($collectors));
    }

    public function avarageCalculateByCommonData($commonDatas): array
    {
        return $this->calculator->averageByCommonData($commonDatas instanceof Collection ? $commonDatas : collect($commonDatas));
    }

    public function getNearestCode($value, $possibleCodes): int
    {
        return $this->calculator->getNearestCode($value, $possibleCodes);
    }
}
