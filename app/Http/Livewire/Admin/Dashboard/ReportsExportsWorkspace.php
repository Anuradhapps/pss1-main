<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin\Dashboard;

use App\Models\Collector;
use App\Models\Province;
use App\Services\Surveillance\RiceSeasonService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class ReportsExportsWorkspace extends Component
{
    public string $exportStartDate = '';
    public string $exportEndDate = '';

    public function mount(RiceSeasonService $seasonService): void
    {
        abort_unless(is_admin(), 403);
        $season = $seasonService->resolveSeason();
        $this->exportStartDate = $season['startDate'];
        $this->exportEndDate = Carbon::today()->toDateString();
    }

    public function render(RiceSeasonService $seasonService): View
    {
        abort_unless(is_admin(), 403);

        $season = $seasonService->resolveSeason();

        $activeProvinceIds = Collector::where('rice_season_id', $season['seasonId'])
            ->join('common_data_collects', 'collectors.id', '=', 'common_data_collects.collector_id')
            ->join('pest_data_collects', 'common_data_collects.id', '=', 'pest_data_collects.common_data_collectors_id')
            ->where('common_data_collects.c_date', '>=', Carbon::now()->subWeeks(2)->toDateString())
            ->pluck('collectors.province')
            ->unique()
            ->values()
            ->all();

        $provinces = Province::orderBy('name')->get(['id', 'name']);

        return view('livewire.admin.dashboard.reports-exports-workspace', [
            'season' => $season,
            'provinces' => $provinces,
            'activeProvinceIds' => $activeProvinceIds,
        ]);
    }
}
