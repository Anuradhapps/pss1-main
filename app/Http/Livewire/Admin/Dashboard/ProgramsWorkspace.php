<?php

declare(strict_types=1);

namespace App\Http\Livewire\Admin\Dashboard;

use App\Models\ConductedProgram;
use App\Models\district;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class ProgramsWorkspace extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public string $search = '';
    public string $districtFilter = '';

    // Create / Edit Modal
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $program_name = '';
    public string $district = '';
    public string $conducted_date = '';
    public string $start_time = '09:00';
    public string $end_time = '12:00';
    public int $participants_count = 0;
    public string $other_details = '';

    // Registered Participants Inspector
    public ?int $inspectProgramId = null;
    public ?string $inspectProgramName = null;
    public array $registeredUsers = [];

    public ?string $feedback = null;

    public function mount(): void
    {
        abort_unless(is_admin(), 403);
    }

    public function updatingSearch(): void
    {
        $this->resetPage('programsPage');
    }

    public function updatingDistrictFilter(): void
    {
        $this->resetPage('programsPage');
    }

    public function openCreate(): void
    {
        abort_unless(is_admin(), 403);
        $this->resetErrorBag();
        $this->editingId = null;
        $this->program_name = '';
        $this->district = '';
        $this->conducted_date = Carbon::today()->toDateString();
        $this->start_time = '09:00';
        $this->end_time = '12:00';
        $this->participants_count = 0;
        $this->other_details = '';
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        abort_unless(is_admin(), 403);
        $this->resetErrorBag();
        $program = ConductedProgram::findOrFail($id);
        $this->editingId = $program->id;
        $this->program_name = (string) $program->program_name;
        $this->district = (string) $program->district;
        $this->conducted_date = (string) $program->conducted_date;
        $this->start_time = substr((string) $program->start_time, 0, 5);
        $this->end_time = substr((string) $program->end_time, 0, 5);
        $this->participants_count = (int) $program->participants_count;
        $this->other_details = (string) ($program->other_details ?? '');
        $this->showModal = true;
    }

    public function save(): void
    {
        abort_unless(is_admin(), 403);

        $this->validate([
            'program_name' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:255'],
            'conducted_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
            'participants_count' => ['required', 'integer', 'min:0'],
            'other_details' => ['nullable', 'string', 'max:1000'],
        ]);

        ConductedProgram::updateOrCreate(
            ['id' => $this->editingId],
            [
                'program_name' => trim($this->program_name),
                'district' => trim($this->district),
                'conducted_date' => $this->conducted_date,
                'start_time' => $this->start_time,
                'end_time' => $this->end_time,
                'participants_count' => $this->participants_count,
                'other_details' => trim($this->other_details) ?: null,
            ]
        );

        $this->feedback = $this->editingId ? 'Training program updated.' : 'Training program recorded.';
        $this->showModal = false;
    }

    public function inspectRegistrations(int $id): void
    {
        abort_unless(is_admin(), 403);

        $program = ConductedProgram::findOrFail($id);
        $this->inspectProgramId = $program->id;
        $this->inspectProgramName = $program->program_name;

        try {
            $start = Carbon::parse("{$program->conducted_date} {$program->start_time}");
            $end = Carbon::parse("{$program->conducted_date} {$program->end_time}");

            $this->registeredUsers = User::whereBetween('created_at', [$start, $end])
                ->get(['id', 'name', 'email', 'created_at'])
                ->map(fn (User $u) => [
                    'name' => $u->name,
                    'email' => $u->email,
                    'joined' => optional($u->created_at)->format('H:i'),
                ])
                ->all();
        } catch (\Throwable) {
            $this->registeredUsers = [];
        }
    }

    public function closeInspector(): void
    {
        $this->inspectProgramId = null;
        $this->inspectProgramName = null;
        $this->registeredUsers = [];
    }

    public function deleteProgram(int $id): void
    {
        abort_unless(is_admin(), 403);
        ConductedProgram::findOrFail($id)->delete();
        $this->feedback = 'Training program removed.';
    }

    public function render(): View
    {
        abort_unless(is_admin(), 403);

        $query = ConductedProgram::orderByDesc('conducted_date')->orderByDesc('created_at');

        if ($this->search !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('program_name', 'like', $term)
                    ->orWhere('district', 'like', $term)
                    ->orWhere('other_details', 'like', $term);
            });
        }

        if ($this->districtFilter !== '') {
            $query->where('district', $this->districtFilter);
        }

        return view('livewire.admin.dashboard.programs-workspace', [
            'programs' => $query->paginate(8, ['*'], 'programsPage'),
            'districts' => district::orderBy('name')->get(['id', 'name']),
            'totalSessions' => ConductedProgram::count(),
            'totalParticipants' => (int) ConductedProgram::sum('participants_count'),
            'districtsCovered' => ConductedProgram::distinct('district')->count('district'),
        ]);
    }
}
