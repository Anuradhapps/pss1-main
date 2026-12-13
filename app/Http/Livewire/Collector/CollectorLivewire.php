<?php

namespace App\Http\Livewire\Collector;

use App\Http\Controllers\RiceSeasonController;
use App\Models\As_center;
use App\Models\Collector;
use App\Models\district;
use Livewire\WithPagination;
use Livewire\Component;

class CollectorLivewire extends Component
{
    use WithPagination;

    public $paginate  = '';
    public $query     = '';
    public $nameSearch = '';
    public $selectedDistricts = [];
    public $sortField = 'name';
    public $sortAsc   = true;

    public function render()
    {
        $allDistricts = district::orderBy('name')->get(['id', 'name']);

        return view('livewire.collector.collector', [
            'allDistricts' => $allDistricts,
            'mapCollectors' => Collector::with(['user', 'getAiRange'])->get(),
        ]);
    }
    public function updatedQuery()
    {
        $this->resetPage();
    }
    public function updatedNameSearch()
    {
        $this->resetPage();
    }
    public function updatedSelectedDistricts()
    {
        $this->resetPage();
    }

    public function resetAllFilters(): void
    {
        $this->query = '';
        $this->nameSearch = '';
        $this->selectedDistricts = [];
        $this->resetPage();
    }

    public function edit(Collector $collector)
    {


        $districts = district::all();
        $selected_asc = $collector->asc;
        $ascs = As_center::where('district_id', $collector->district)->get();

        return view('collector.edit', compact('collector', 'districts', 'selected_asc', 'ascs'));
    }
    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortAsc = !$this->sortAsc;
        } else {
            $this->sortAsc = true;
        }

        $this->sortField = $field;
    }

    public function collectors(): object
    {
        $query = $this->builder();

        if ($this->query) {
            $query->where(function($q) {
                $q->where('email', 'like', '%' . $this->query . '%')
                  ->orWhere('users.name', 'like', '%' . $this->query . '%')
                  ->orWhere('districts.name', 'like', '%' . $this->query . '%')
                  ->orWhere('as_centers.name', 'like', '%' . $this->query . '%')
                  ->orWhere('ai_ranges.name', 'like', '%' . $this->query . '%');
            });
        }

        if ($this->nameSearch) {
            $query->where('users.name', 'like', '%' . $this->nameSearch . '%');
        }

        if (!empty($this->selectedDistricts)) {
            $query->whereIn('collectors.district', $this->selectedDistricts);
        }

        return $query->paginate($this->paginate);
    }
    public function builder()
    {
        $allowedSortFields = [
            'name', 'email', 'dname', 'asname', 'ainame', 'riceSeasonName',
            'regionName', 'phone_no', 'village', 'rice_variety', 'date_establish',
            'common_data_collect_count', 'id',
        ];
        $sortField = in_array($this->sortField, $allowedSortFields, true) ? $this->sortField : 'name';

        return Collector::join('users', 'collectors.user_id', '=', 'users.id')
            ->join('districts', 'collectors.district', '=', 'districts.id')
            ->join('regions', 'collectors.region_id', '=', 'regions.id')
            ->join('as_centers', 'collectors.asc', '=', 'as_centers.id')
            ->join('ai_ranges', 'collectors.ai_range', '=', 'ai_ranges.id')
            ->join('rice_seasons', 'collectors.rice_season_id', '=', 'rice_seasons.id')
            ->withCount('commonDataCollect')
            ->select('collectors.user_id', 'rice_seasons.name as riceSeasonName', 'regions.name as regionName', 'collectors.phone_no', 'collectors.id', 'collectors.ai_range', 'collectors.village', 'collectors.gps_lati', 'collectors.gps_long', 'collectors.rice_variety', 'collectors.date_establish', 'users.name', 'users.email', 'districts.name as dname', 'as_centers.name as asname', 'ai_ranges.name as ainame')
            ->orderBy($sortField, $this->sortAsc ? 'asc' : 'desc');
    }
}
