<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin;

use App\Http\Livewire\Base;
use App\Services\Surveillance\AdminDashboardService;
use Illuminate\Contracts\View\View;

class AdminDashboard extends Base
{
    public string $period = 'all';
    public string $districtId = '';
    public string $activeTab = 'overview';
    public string $selectedPest = 'all';
    public string $otherInfoSearch = '';
    public string $otherInfoSeasonType = 'all';

    protected bool $forceRefresh = false;
    protected AdminDashboardService $dashboardService;

    protected $queryString = [
        'period' => ['except' => 'all'],
        'districtId' => ['except' => ''],
        'activeTab' => ['as' => 'tab', 'except' => 'overview'],
        'selectedPest' => ['as' => 'pest', 'except' => 'all'],
    ];

    public function boot(AdminDashboardService $dashboardService): void
    {
        $this->dashboardService = $dashboardService;
    }

    public function setPeriod(string $period): void
    {
        if (in_array($period, ['7d', '30d', '90d', 'season', 'all'], true)) {
            $this->period = $period;
        }
    }

    public function setTab(string $tab): void
    {
        $aliases = [
            'other-info' => 'reports',
            'operations' => 'system',
        ];
        $resolved = $aliases[$tab] ?? $tab;

        $allowed = ['overview', 'users', 'collectors', 'seasons', 'reports', 'programs', 'system'];
        if (in_array($resolved, $allowed, true)) {
            $this->activeTab = $resolved;
        }
    }

    public function setSelectedPest(string $pestKey): void
    {
        $allowed = ['all', 'thrips', 'gallMidge', 'leaffolder', 'yellowStemBorer', 'bphWbph', 'paddyBug'];
        if (in_array($pestKey, $allowed, true)) {
            $this->selectedPest = $pestKey;
        }
    }

    public function setOtherInfoSeasonType(string $seasonType): void
    {
        if (in_array($seasonType, ['all', 'Yala', 'Maha'], true)) {
            $this->otherInfoSeasonType = $seasonType;
        }
    }

    public function resetFilters(): void
    {
        $this->period = 'all';
        $this->districtId = '';
        $this->otherInfoSearch = '';
        $this->otherInfoSeasonType = 'all';
    }

    public function refreshDashboard(): void
    {
        $this->forceRefresh = true;
    }

    public function render(): View
    {
        abort_unless(
            function_exists('is_admin') ? is_admin() : (bool) auth()->user()?->hasRole('admin'),
            403
        );

        // Normalize legacy tab query aliases
        if ($this->activeTab === 'other-info') {
            $this->activeTab = 'reports';
        } elseif ($this->activeTab === 'operations') {
            $this->activeTab = 'system';
        } elseif (! in_array($this->activeTab, ['overview', 'users', 'collectors', 'seasons', 'reports', 'programs', 'system'], true)) {
            $this->activeTab = 'overview';
        }

        $districtFilter = is_numeric($this->districtId) && (int) $this->districtId > 0
            ? (int) $this->districtId
            : null;

        $data = $this->dashboardService->getDashboardData(
            period: $this->period,
            districtId: $districtFilter,
            isAdmin: true,
            fresh: $this->forceRefresh,
        );

        $this->forceRefresh = false;

        $filteredOtherInfo = collect($data['otherInfoFeed']['items'] ?? [])
            ->filter(function (array $item): bool {
                if ($this->otherInfoSeasonType !== 'all' && $item['season_type'] !== $this->otherInfoSeasonType) {
                    return false;
                }

                $term = trim(strtolower($this->otherInfoSearch));
                if ($term === '') {
                    return true;
                }

                $haystack = strtolower(implode(' ', [
                    $item['otherinfo'],
                    $item['district'],
                    $item['ai_range'],
                    $item['collector'],
                    $item['season_name'],
                    $item['rice_variety'],
                ]));

                return str_contains($haystack, $term);
            })
            ->values()
            ->all();

        $this->dispatchBrowserEvent('dashboard-charts-updated', [
            'charts' => $data['charts'],
            'activeTab' => $this->activeTab,
            'selectedPest' => $this->selectedPest,
        ]);

        return view('livewire.admin.admin-dashboard', [
            'dashboard' => $data,
            'isAdmin' => true,
            'filteredOtherInfo' => $filteredOtherInfo,
        ]);
    }
}
