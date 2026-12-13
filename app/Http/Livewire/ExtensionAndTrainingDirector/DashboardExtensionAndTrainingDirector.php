<?php

namespace App\Http\Livewire\ExtensionAndTrainingDirector;

use App\Http\Controllers\PestDataCollectController;
use App\Http\Controllers\RiceSeasonController;
use App\Models\AuditTrail;
use App\Models\Collector;
use App\Models\district;
use App\Models\Region;
use App\Models\RiceSeason;
use App\Services\Surveillance\CollectorDirectoryService;
use App\Services\Surveillance\RiceSeasonService;
use App\Services\toPDFService;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;

class DashboardExtensionAndTrainingDirector extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';


    // Filters and Search
    public $sortDirection = 'desc'; // or 'desc'
    public $selectedSeason = '';
    public $selectedSeasonName = null;
    public $selectedDistrict = '';
    public $search = '';
    public $searchNumber = null;

    // Data Stats
    public $seasonUserCount = 0;
    public $selectedSeasonUserCount = null;
    public $totalUsersCount = 0;

    // View Data
    public $districts = [];
    public $seasons;
    public $regionId = 2; // 1 - provincial, 2 - inter-provincial, 3 - mahaweli

    // Modal
    public $selectedCollector = null;
    public $showModal = false;
    public $recentActivities = [];
    public $pestData = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedDistrict' => ['except' => ''],
        'selectedSeason' => ['except' => ''],
        'searchNumber' => ['except' => null],
    ];

    public function mount()
    {
        $this->seasons = RiceSeason::all();

        $currentSeasonId = app(RiceSeasonService::class)->resolveSeason()['seasonId'] ?? null;

        if ($currentSeasonId) {
            $this->seasonUserCount = $this->getSeasonUserCount($currentSeasonId);
        }

        $this->recentActivities = $this->getRecentActivities();
        $this->districts = $this->getDistricts();



        $this->totalUsersCount = $this->getTotalUsers();
        $this->updatedSelectedSeason($this->selectedSeason);
    }

    public function getDistricts()
    {
        $districtIds = Collector::where('region_id', $this->regionId)->distinct()->pluck('district');

        return district::whereIn('id', $districtIds)->orderBy('name')->get();
    }
    public function toggleSortDirection()
    {
        $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['searchNumber', 'search', 'selectedDistrict', 'selectedSeason'])) {
            $this->resetPage();
            $this->selectedSeasonUserCount = $this->getFilteredCollectorsCount();
        }
    }


    public function updatedSelectedSeason($value)
    {
        $season = RiceSeason::find((int) $value);
        $this->selectedSeasonName = $season?->name;
    }


    public function updatedselectedDistrict($value)
    {
        if ($this->selectedSeasonName == null) {
            $this->selectedSeasonName = 'All Season';
        }
    }


    public function resetFilters()
    {
        $this->reset(['search', 'selectedDistrict', 'selectedSeason', 'searchNumber', 'selectedSeasonName', 'selectedSeasonUserCount']);
        $this->resetPage();
    }
    public function downloadCollectorsList(toPDFService $pdfService, CollectorDirectoryService $directoryService)
    {
        $seasonModel = RiceSeason::find($this->selectedSeason);
        $seasonName = $seasonModel ? $seasonModel->name : 'All Season';

        $region = Region::find($this->regionId);
        $regionName = $region->name ?? 'Unknown Region';

        $rawResult = $pdfService->collectorsList(null, $this->regionId, $this->selectedSeason);
        $formattedData = $directoryService->formatCollectorsForPdf($rawResult, $seasonName, (int) $this->regionId);

        $pdf = Pdf::loadView('report.collectorsList', [
            'data' => $formattedData,
            'region' => $regionName,
            'seasonName' => $seasonName,
        ])->setPaper('a4', 'portrait');

        $regionSlug = Str::slug($regionName);
        $timestamp = now()->format('Y-m-d_H-i-s');

        return response()->streamDownload(
            fn() => print($pdf->output()),
            "Collectors_List_{$regionSlug}_{$timestamp}.pdf"
        );
    }

    public function viewCollector($collectorId)
    {
        $collector = Collector::with([
            'user',
            'getAiRange',
            'riceSeason',
            'commonDataCollect',
            'region'
        ])->where('region_id', $this->regionId)->find($collectorId);

        if (! $collector) {
            return;
        }

        $this->selectedCollector = $collector;
        $this->showModal = true;
        $this->pestData = app(PestDataCollectController::class)->avarageCalculate(collect([$this->selectedCollector]));
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->selectedCollector = null;
    }

    public function getFilteredCollectorsProperty()
    {
        return Collector::with(['user', 'getAiRange', 'riceSeason', 'region'])
            ->where('region_id', $this->regionId)
            ->when($this->search, fn($q) => $q->whereHas('user', fn($q2) => $q2->where('name', 'like', "%{$this->search}%")))
            ->when($this->selectedDistrict, fn($q) => $q->where('district', $this->selectedDistrict))
            ->when($this->selectedSeason, fn($q) => $q->where('rice_season_id', $this->selectedSeason))
            ->when($this->searchNumber, fn($q) => $q->where('phone_no', 'like', "%{$this->searchNumber}%"))
            ->paginate(5);
    }

    public function getFilteredCollectorsByProperty()
    {
        return Collector::with(['user', 'getAiRange', 'riceSeason', 'region'])
            ->withCount('commonDataCollect')
            ->where('region_id', $this->regionId)
            ->whereHas('commonDataCollect') // Ensures only collectors with at least one related commonDataCollect
            ->when($this->search, function ($q) {
                $q->whereHas('user', function ($q2) {
                    $q2->where('name', 'like', "%{$this->search}%");
                });
            })
            ->when($this->selectedDistrict, function ($q) {
                $q->where('district', $this->selectedDistrict);
            })
            ->when($this->selectedSeason, function ($q) {
                $q->where('rice_season_id', $this->selectedSeason);
            })
            ->when($this->searchNumber, function ($q) {
                $q->where('phone_no', 'like', "%{$this->searchNumber}%");
            })
            ->orderBy('common_data_collect_count', $this->sortDirection)
            ->take(10)
            ->get();
    }


    public function getCollectorsProperty()
    {
        return Collector::with(['user', 'getAiRange', 'riceSeason', 'region'])
            ->where('region_id', $this->regionId)
            ->get();
    }



    public function getFilteredCollectorsCount()
    {
        return Collector::where('region_id', $this->regionId)
            ->when($this->search, fn($q) => $q->whereHas('user', fn($q2) => $q2->where('name', 'like', "%{$this->search}%")))
            ->when($this->selectedDistrict, fn($q) => $q->where('district', $this->selectedDistrict))
            ->when($this->selectedSeason, fn($q) => $q->where('rice_season_id', $this->selectedSeason))
            ->when($this->searchNumber, fn($q) => $q->where('phone_no', 'like', "%{$this->searchNumber}%"))
            ->count();
    }


    public function getSeasonUserCount($seasonId)
    {
        return Collector::where('rice_season_id', $seasonId)
            ->where('region_id', $this->regionId)
            ->count();
    }

    public function getTotalUsers()
    {
        return Collector::where('region_id', $this->regionId)->count();
    }

    public function getRecentActivities()
    {
        return AuditTrail::whereHas('user.collector', fn($q) => $q->where('region_id', $this->regionId))
            ->latest()
            ->limit(10)
            ->get();
    }

    public function render()
    {
        $selectedDistrictName = $this->selectedDistrict
            ? ($this->districts->firstWhere('id', (int) $this->selectedDistrict)?->name ?? 'All Provinces')
            : 'All Provinces';

        return view('livewire.extension-and-training-director.dashboard-extensionandtraining-director', [
            'filteredCollectors' => $this->filteredCollectors,
            'filteredCollectorsBy' => $this->filteredCollectorsBy,
            'totalUsersCount' => $this->totalUsersCount,
            'seasonUserCount' => $this->seasonUserCount,
            'recentActivities' => $this->recentActivities,
            'selectedDistrictName' => $selectedDistrictName,
        ]);
    }
}
