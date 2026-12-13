<?php

namespace App\Http\Livewire\Graph;

use App\Models\Collector;
use App\Models\district;
use App\Models\Province;
use App\Models\Region;
use App\Services\Surveillance\PestRiskCalculator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class WeeklyPestGraph extends Component
{
    public $startDate;
    public $endDate;
    public $chartData = [];
    public $regionId = null;
    public $provinceId = null;
    public $districtId = null;

    public function mount()
    {


        // Use a historical range for testing (e.g., May 6, 2025 to July 1, 2025)
        // $this->endDate = Carbon::parse('2024-12-30')->endOfWeek()->format('Y-m-d H:i:s');
        // $this->startDate = Carbon::parse('2024-12-01')->subWeeks(8)->startOfWeek()->format('Y-m-d H:i:s');
        $this->loadData();
    }

    public function updatedRegionId()
    {
        $this->provinceId = null;
        $this->districtId = null;
        $this->loadData();
    }

    public function updatedProvinceId()
    {
        $this->districtId = null;
        $this->loadData();
    }

    public function updatedDistrictId()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $query = Collector::with(['commonDataCollect' => function ($query) {
            $query->whereBetween('created_at', [$this->startDate, $this->endDate])
                ->with('pestDataCollect');
        }]);

        if ($this->districtId) {
            $query->where('district', $this->districtId);
        }
        if ($this->provinceId) {
            $query->where('province', $this->provinceId);
        }
        if ($this->regionId) {
            $query->where('region_id', $this->regionId);
        }

        $collectors = $query->get();

        Log::info('Collectors fetched', [
            'count' => $collectors->count(),
            'regionId' => $this->regionId,
            'provinceId' => $this->provinceId,
            'districtId' => $this->districtId,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate
        ]);

        $weeks = [];
        $current = Carbon::parse($this->startDate)->startOfWeek();
        $end = Carbon::parse($this->endDate)->endOfWeek();

        while ($current->lte($end)) {
            $weekStart = $current->copy();
            $weekEnd = $current->copy()->endOfWeek();

            $weeklyCollectors = $collectors->filter(function ($collector) use ($weekStart, $weekEnd) {
                return $collector->commonDataCollect->contains(function ($cd) use ($weekStart, $weekEnd) {
                    return Carbon::parse($cd->created_at)->between($weekStart, $weekEnd);
                });
            });

            $averages = $this->averageCalculate($weeklyCollectors);

            $weeks[] = [
                'week' => 'Week of ' . $weekStart->format('M d'),
                'data' => $averages['pests'] ?? [
                    'thrips' => 0,
                    'gallMidge' => 0,
                    'leaffolder' => 0,
                    'yellowStemBorer' => 0,
                    'bphWbph' => 0,
                    'paddyBug' => 0
                ],
            ];

            Log::info('Averages for week ' . $weekStart->format('M d'), ['averages' => $averages]);

            $current->addWeek();
        }

        $this->chartData = $weeks;
        Log::info('Chart data prepared', ['chartData' => $this->chartData]);
        $this->dispatchBrowserEvent('refreshChart');
    }

    public function averageCalculate($collectors)
    {
        return app(PestRiskCalculator::class)->averageByCollectors(
            $collectors instanceof \Illuminate\Support\Collection ? $collectors : collect($collectors)
        );
    }

    public function getNearestCode($value, $possibleCodes)
    {
        return app(PestRiskCalculator::class)->getNearestCode($value, $possibleCodes);
    }

    public function render()
    {
        $regions = Cache::remember('regions', now()->addHours(1), function () {
            return Region::select('id', 'name')->orderBy('name')->get();
        });

        $provinces = $this->regionId ? Cache::remember("provinces_region_{$this->regionId}", now()->addHours(1), function () {
            return Province::whereIn('id', Collector::where('region_id', $this->regionId)
                ->distinct()
                ->pluck('province'))
                ->select('id', 'name')
                ->orderBy('name')
                ->get();
        }) : collect();

        $districts = $this->provinceId ? Cache::remember("districts_province_{$this->provinceId}", now()->addHours(1), function () {
            return district::whereIn('id', Collector::where('province', $this->provinceId)
                ->distinct()
                ->pluck('district'))
                ->select('id', 'name')
                ->orderBy('name')
                ->get();
        }) : collect();

        $selectedRegionName = $this->regionId
            ? ($regions->firstWhere('id', (int) $this->regionId)?->name ?? 'Unknown')
            : null;
        $selectedProvinceName = $this->provinceId
            ? ($provinces->firstWhere('id', (int) $this->provinceId)?->name ?? 'Unknown')
            : null;
        $selectedDistrictName = $this->districtId
            ? ($districts->firstWhere('id', (int) $this->districtId)?->name ?? 'Unknown')
            : null;

        return view('livewire.graph.weekly-pest-graph', compact(
            'regions',
            'provinces',
            'districts',
            'selectedRegionName',
            'selectedProvinceName',
            'selectedDistrictName'
        ));
    }
}
