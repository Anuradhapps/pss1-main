<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin\Dashboard;

use App\Models\AiRange;
use App\Models\As_center;
use App\Models\AuditTrail;
use App\Models\district;
use App\Models\Pest;
use App\Models\Province;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class SystemControlWorkspace extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $subTab = 'locations'; // locations | settings | audit

    // 4-Level Cascading Location Builder
    public ?int $selectedProvinceId = null;
    public ?int $selectedDistrictId = null;
    public ?int $selectedAscId = null;
    public string $newProvinceName = '';
    public string $newDistrictName = '';
    public string $newAscName = '';
    public string $newAiRangeName = '';

    // System Settings & Pest Catalog
    public string $siteName = '';
    public bool $isForced2Fa = false;
    public string $newPestName = '';

    // Audit Trails Filter
    public string $auditSearch = '';
    public string $auditSection = '';

    public ?string $feedback = null;
    public string $feedbackType = 'success';

    public function mount(): void
    {
        abort_unless(is_admin(), 403);

        $this->siteName = (string) (Setting::where('key', 'app.name')->value('value') ?: config('app.name', 'NPSS'));
        $this->isForced2Fa = (bool) Setting::where('key', 'is_forced_2fa')->value('value');

        $firstProvince = Province::orderBy('name')->first();
        if ($firstProvince) {
            $this->selectProvince($firstProvince->id);
        }
    }

    public function setSubTab(string $tab): void
    {
        if (in_array($tab, ['locations', 'settings', 'audit'], true)) {
            $this->subTab = $tab;
            $this->feedback = null;
        }
    }

    public function updatingAuditSearch(): void
    {
        $this->resetPage('auditPage');
    }

    public function updatingAuditSection(): void
    {
        $this->resetPage('auditPage');
    }

    // ---- LOCATION BUILDER ACTIONS ----

    public function selectProvince(int $provinceId): void
    {
        $this->selectedProvinceId = $provinceId;
        $firstDistrict = district::where('province_id', $provinceId)->orderBy('name')->first();
        if ($firstDistrict) {
            $this->selectDistrict($firstDistrict->id);
        } else {
            $this->selectedDistrictId = null;
            $this->selectedAscId = null;
        }
    }

    public function selectDistrict(int $districtId): void
    {
        $this->selectedDistrictId = $districtId;
        $firstAsc = As_center::where('district_id', $districtId)->orderBy('name')->first();
        $this->selectedAscId = $firstAsc?->id;
    }

    public function selectAsc(int $ascId): void
    {
        $this->selectedAscId = $ascId;
    }

    public function addProvince(): void
    {
        abort_unless(is_admin(), 403);
        $this->validate(['newProvinceName' => ['required', 'string', 'min:2', 'max:120', Rule::unique('provinces', 'name')]]);
        $p = Province::create(['name' => trim($this->newProvinceName)]);
        $this->newProvinceName = '';
        $this->selectProvince($p->id);
        $this->setFeedback("Province \"{$p->name}\" added.");
    }

    public function addDistrict(): void
    {
        abort_unless(is_admin(), 403);
        if (! $this->selectedProvinceId) {
            return;
        }
        $this->validate(['newDistrictName' => ['required', 'string', 'min:2', 'max:120', Rule::unique('districts', 'name')]]);
        $d = district::create(['name' => trim($this->newDistrictName), 'province_id' => $this->selectedProvinceId]);
        $this->newDistrictName = '';
        $this->selectDistrict($d->id);
        $this->setFeedback("District \"{$d->name}\" added.");
    }

    public function addAsc(): void
    {
        abort_unless(is_admin(), 403);
        if (! $this->selectedDistrictId) {
            return;
        }
        $this->validate(['newAscName' => ['required', 'string', 'min:2', 'max:120']]);
        $a = As_center::create(['name' => trim($this->newAscName), 'district_id' => $this->selectedDistrictId]);
        $this->newAscName = '';
        $this->selectAsc($a->id);
        $this->setFeedback("ASC \"{$a->name}\" added.");
    }

    public function addAiRange(): void
    {
        abort_unless(is_admin(), 403);
        if (! $this->selectedAscId) {
            return;
        }
        $this->validate(['newAiRangeName' => ['required', 'string', 'min:2', 'max:120']]);
        $ai = AiRange::create(['name' => trim($this->newAiRangeName), 'as_center_id' => $this->selectedAscId]);
        $this->newAiRangeName = '';
        $this->setFeedback("AI Range \"{$ai->name}\" added.");
    }

    // ---- SETTINGS & PEST CATALOG ACTIONS ----

    public function saveSettings(): void
    {
        abort_unless(is_admin(), 403);
        $this->validate(['siteName' => ['required', 'string', 'min:2', 'max:120']]);

        Setting::updateOrCreate(['key' => 'app.name'], ['value' => trim($this->siteName)]);
        Setting::updateOrCreate(['key' => 'is_forced_2fa'], ['value' => $this->isForced2Fa ? '1' : '']);
        Cache::forget('app.name');

        if (function_exists('add_user_log')) {
            add_user_log([
                'title' => 'Updated application settings from Admin Dashboard',
                'link' => route('admin.dashboard', ['tab' => 'system']),
                'reference_id' => auth()->id(),
                'section' => 'Settings',
                'type' => 'Update',
            ]);
        }

        $this->setFeedback('System settings saved successfully.');
    }

    public function addPest(): void
    {
        abort_unless(is_admin(), 403);
        $this->validate(['newPestName' => ['required', 'string', 'min:2', 'max:120', Rule::unique('pests', 'name')]]);
        $pest = Pest::create(['name' => trim($this->newPestName)]);
        $this->newPestName = '';
        $this->setFeedback("Pest species \"{$pest->name}\" added to catalog.");
    }

    public function deletePest(int $pestId): void
    {
        abort_unless(is_admin(), 403);
        $pest = Pest::findOrFail($pestId);
        $name = $pest->name;
        $pest->delete();
        $this->setFeedback("Pest species \"{$name}\" removed.");
    }

    protected function setFeedback(string $message, string $type = 'success'): void
    {
        $this->feedback = $message;
        $this->feedbackType = $type;
    }

    public function render(): View
    {
        abort_unless(is_admin(), 403);

        $provinces = Province::orderBy('name')->get(['id', 'name']);
        $districts = $this->selectedProvinceId
            ? district::where('province_id', $this->selectedProvinceId)->orderBy('name')->get(['id', 'name'])
            : collect();
        $ascs = $this->selectedDistrictId
            ? As_center::where('district_id', $this->selectedDistrictId)->orderBy('name')->get(['id', 'name'])
            : collect();
        $aiRanges = $this->selectedAscId
            ? AiRange::where('as_center_id', $this->selectedAscId)->orderBy('name')->get(['id', 'name'])
            : collect();

        $pests = $this->subTab === 'settings'
            ? Pest::orderBy('name')->get(['id', 'name'])
            : collect();

        $auditQuery = AuditTrail::with('user:id,name,email')->orderByDesc('created_at');
        if ($this->auditSearch !== '') {
            $term = '%' . trim($this->auditSearch) . '%';
            $auditQuery->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('section', 'like', $term)
                    ->orWhere('type', 'like', $term)
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term));
            });
        }
        if ($this->auditSection !== '') {
            $auditQuery->where('section', $this->auditSection);
        }

        $auditLogs = $this->subTab === 'audit'
            ? $auditQuery->paginate(12, ['*'], 'auditPage')
            : null;

        $auditSections = $this->subTab === 'audit'
            ? AuditTrail::select('section')->whereNotNull('section')->distinct()->orderBy('section')->pluck('section')
            : collect();

        return view('livewire.admin.dashboard.system-control-workspace', [
            'provinces' => $provinces,
            'districts' => $districts,
            'ascs' => $ascs,
            'aiRanges' => $aiRanges,
            'pests' => $pests,
            'auditLogs' => $auditLogs,
            'auditSections' => $auditSections,
        ]);
    }
}
