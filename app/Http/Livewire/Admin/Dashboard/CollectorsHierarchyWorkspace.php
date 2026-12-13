<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin\Dashboard;

use App\Models\Collector;
use App\Models\district;
use App\Models\RiceSeason;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class CollectorsHierarchyWorkspace extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $subTab = 'directory'; // directory | hierarchy

    // Directory filters
    public string $search = '';
    public string $districtFilter = '';
    public string $seasonFilter = '';
    public string $sortField = 'common_data_collect_count';
    public bool $sortAsc = false;

    // Hierarchy Explorer filter
    public string $hierarchySeasonId = '';

    public ?string $feedback = null;

    public function mount(): void
    {
        abort_unless(is_admin(), 403);

        // Default hierarchy season to latest season that has registered collectors (or latest season)
        $latestWithData = Collector::select('rice_season_id')
            ->whereNotNull('rice_season_id')
            ->orderByDesc('rice_season_id')
            ->value('rice_season_id');

        if ($latestWithData) {
            $this->hierarchySeasonId = (string) $latestWithData;
        } else {
            $firstSeason = RiceSeason::orderByDesc('id')->value('id');
            $this->hierarchySeasonId = $firstSeason ? (string) $firstSeason : '';
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage('collectorsPage');
    }

    public function updatingDistrictFilter(): void
    {
        $this->resetPage('collectorsPage');
    }

    public function updatingSeasonFilter(): void
    {
        $this->resetPage('collectorsPage');
    }

    public function setSubTab(string $tab): void
    {
        if (in_array($tab, ['directory', 'hierarchy'], true)) {
            $this->subTab = $tab;
        }
    }

    public function sortBy(string $field): void
    {
        $allowed = ['id', 'rice_variety', 'common_data_collect_count', 'created_at'];
        if (! in_array($field, $allowed, true)) {
            return;
        }

        if ($this->sortField === $field) {
            $this->sortAsc = ! $this->sortAsc;
        } else {
            $this->sortField = $field;
            $this->sortAsc = $field !== 'common_data_collect_count';
        }
    }

    public function deleteCollector(int $collectorId): void
    {
        abort_unless(is_admin(), 403);

        $collector = Collector::with('user:id,name')->findOrFail($collectorId);
        $label = $collector->user?->name ?? "Collector #{$collector->id}";
        $collector->delete();

        if (function_exists('add_user_log')) {
            add_user_log([
                'title' => "Deleted collector record for {$label}",
                'link' => route('admin.dashboard', ['tab' => 'collectors']),
                'reference_id' => (string) $collectorId,
                'section' => 'Collectors',
                'type' => 'Delete',
            ]);
        }

        $this->feedback = "Collector record for \"{$label}\" removed.";
    }

    public function render(): View
    {
        abort_unless(is_admin(), 403);

        $districts = district::orderBy('name')->get(['id', 'name']);
        $seasons = RiceSeason::orderByDesc('id')->get(['id', 'name']);

        // Directory Query
        $query = Collector::query()
            ->with([
                'user:id,name,email,image',
                'getProvince:id,name',
                'getDistrict:id,name',
                'getAsCenter:id,name',
                'getAiRange:id,name',
                'riceSeason:id,name',
            ])
            ->withCount('commonDataCollect')
            ->withMax('commonDataCollect as last_report_date', 'c_date');

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('rice_variety', 'like', $term)
                    ->orWhere('phone_no', 'like', $term)
                    ->orWhere('village', 'like', $term)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term)->orWhere('email', 'like', $term))
                    ->orWhereHas('getDistrict', fn ($d) => $d->where('name', 'like', $term))
                    ->orWhereHas('getAsCenter', fn ($a) => $a->where('name', 'like', $term))
                    ->orWhereHas('getAiRange', fn ($ai) => $ai->where('name', 'like', $term));
            });
        }

        if ($this->districtFilter !== '') {
            $query->where('district', (int) $this->districtFilter);
        }

        if ($this->seasonFilter !== '') {
            $query->where('rice_season_id', (int) $this->seasonFilter);
        }

        $allowedSort = ['id', 'rice_variety', 'common_data_collect_count', 'created_at'];
        $sortCol = in_array($this->sortField, $allowedSort, true) ? $this->sortField : 'common_data_collect_count';
        $collectors = $query
            ->orderBy($sortCol, $this->sortAsc ? 'asc' : 'desc')
            ->paginate(10, ['*'], 'collectorsPage');

        // Hierarchy Tree (only computed when hierarchy subTab is active)
        $hierarchyTree = [];
        if ($this->subTab === 'hierarchy') {
            $hQuery = Collector::query()
                ->with([
                    'region:id,name',
                    'getProvince:id,name',
                    'getDistrict:id,name',
                    'getAsCenter:id,name',
                    'getAiRange:id,name',
                    'user:id,name,email',
                    'commonDataCollect' => fn ($q) => $q->with('pestDataCollect:id,common_data_collectors_id,pest_name,code')->orderByDesc('c_date'),
                ]);

            if ($this->hierarchySeasonId !== '') {
                $hQuery->where('rice_season_id', (int) $this->hierarchySeasonId);
            }

            $hCollectors = $hQuery->get();

            foreach ($hCollectors as $c) {
                $regionName = $c->region?->name ?? 'Unspecified Region';
                $provName = $c->getProvince?->name ?? 'Unspecified Province';
                $distName = $c->getDistrict?->name ?? 'Unspecified District';
                $ascName = $c->getAsCenter?->name ?? 'Unspecified ASC';
                $aiName = $c->getAiRange?->name ?? 'Unspecified AI Range';

                $peakCode = 0;
                foreach ($c->commonDataCollect as $sub) {
                    foreach ($sub->pestDataCollect as $p) {
                        if ($p->pest_name !== 'Number_Of_Tillers') {
                            $peakCode = max($peakCode, (int) $p->code);
                        }
                    }
                }

                $hierarchyTree[$regionName][$provName][$distName][$ascName][$aiName][] = [
                    'id' => $c->id,
                    'name' => $c->user?->name ?? 'Collector #' . $c->id,
                    'email' => $c->user?->email ?? '',
                    'variety' => $c->rice_variety ?: '—',
                    'reports_count' => $c->commonDataCollect->count(),
                    'peak_code' => $peakCode,
                    'latest_date' => $c->commonDataCollect->first()?->c_date ?? 'No reports',
                ];
            }
            ksort($hierarchyTree);
        }

        return view('livewire.admin.dashboard.collectors-hierarchy-workspace', [
            'districts' => $districts,
            'seasons' => $seasons,
            'collectors' => $collectors,
            'hierarchyTree' => $hierarchyTree,
        ]);
    }
}
