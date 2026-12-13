<?php

namespace App\Http\Livewire;

use App\Models\AiRange;
use App\Models\As_center;
use App\Models\Collector;
use App\Models\district;
use App\Models\Province;
use App\Models\RiceSeason;
use Livewire\Component;

class SeasonSelect extends Component
{
    public $seasons;
    public $liveProvinces;
    public $liveDistricts;
    public $liveAsCenters;
    public $liveAiRanges;
    public $selectedSeason;
    public $provinces;
    public $districts;
    public $asCenters;
    public $aiRanges;
    public $selectedProvince;
    public $selectedDistrict;
    public $selectedAsCenter;
    public $selectedAiRange;
    public array $seasonCounts = [];
    public array $provinceCounts = [];
    public array $districtCounts = [];
    public array $ascCounts = [];
    public array $aiRangeCounts = [];

    public function mount(){
        $this->seasons = RiceSeason::all();
        $this->seasonCounts = Collector::selectRaw('rice_season_id, COUNT(*) as total')
            ->groupBy('rice_season_id')
            ->pluck('total', 'rice_season_id')
            ->toArray();
    }

    public function updatedselectedSeason(){
        $this->selectedProvince = null;
        $this->selectedDistrict = null;
        $this->selectedAsCenter = null;
        $this->selectedAiRange = null;
        $this->districts = collect();
        $this->asCenters = collect();
        $this->aiRanges = collect();

        $this->provinces = Province::all();
        $liveCollectors = Collector::where('rice_season_id', $this->selectedSeason)
            ->get(['province', 'district', 'asc', 'ai_range']);

        $this->liveProvinces = $liveCollectors->pluck('province')->filter()->unique()->values()->all();
        $this->liveDistricts = $liveCollectors->pluck('district')->filter()->unique()->values()->all();
        $this->liveAsCenters = $liveCollectors->pluck('asc')->filter()->unique()->values()->all();
        $this->liveAiRanges = $liveCollectors->pluck('ai_range')->filter()->unique()->values()->all();

        $this->provinceCounts = $liveCollectors->countBy('province')->toArray();
        $this->districtCounts = $liveCollectors->countBy('district')->toArray();
        $this->ascCounts = $liveCollectors->countBy('asc')->toArray();
        $this->aiRangeCounts = $liveCollectors->countBy('ai_range')->toArray();
    }
    public function updatedselectedProvince()
    {
        $this->selectedDistrict = null;
        $this->selectedAsCenter = null;
        $this->selectedAiRange = null;
        $this->asCenters = collect();
        $this->aiRanges = collect();
        $this->districts = district::where('province_id', $this->selectedProvince)->get();
    }
    public function updatedselectedDistrict()
    {
        $this->selectedAsCenter = null;
        $this->selectedAiRange = null;
        $this->aiRanges = collect();
        $this->asCenters = As_center::where('district_id', $this->selectedDistrict)->get();
    }
    public function updatedselectedAsCenter()
    {
        $this->selectedAiRange = null;
        $this->aiRanges = AiRange::where('as_center_id', $this->selectedAsCenter)->get();
    }
    public function render()
    {
        return view('livewire.season-select');
    }
}
