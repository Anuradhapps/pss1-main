<?php

namespace App\Http\Livewire\Admin;

use App\Http\Livewire\Base;
use App\Services\PestInfoService;
use Illuminate\Contracts\View\View;
use App\Models\district;
use App\Models\CommonDataCollect;
use Carbon\Carbon;

class Dashboard extends Base
{
    protected PestInfoService $service;

    public function boot(PestInfoService $service)
    {
        $this->service = $service;
    }

    public function render(): View
    {
        $days = 7;

        $districtSummaries = \Illuminate\Support\Facades\Cache::remember(
            "npss_dashboard_district_summaries_{$days}d",
            300,
            function () use ($days) {
                $districts = CommonDataCollect::with('collector.getDistrict')
                    ->where('created_at', '>=', Carbon::now()->subDays($days))
                    ->get()
                    ->pluck('collector.getDistrict')
                    ->filter()
                    ->unique('id');

                $summaries = [];

                foreach ($districts as $district) {
                    $average = $this->service->avaragePestCodeByDistrictAndDuration(
                        $district->id,
                        $days
                    );

                    $summaries[$district->name] = $average['pests'] ?? [];
                }

                ksort($summaries);

                return $summaries;
            }
        );

        return view('livewire.admin.dashboard', [
            'districtSummaries' => $districtSummaries,
        ]);
    }
}
