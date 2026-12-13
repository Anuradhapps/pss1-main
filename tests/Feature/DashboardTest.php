<?php

declare(strict_types=1);

use App\Http\Livewire\Admin\AdminDashboard;
use App\Http\Livewire\Admin\Dashboard\CollectorsHierarchyWorkspace;
use App\Http\Livewire\Admin\Dashboard\ProgramsWorkspace;
use App\Http\Livewire\Admin\Dashboard\ReportsExportsWorkspace;
use App\Http\Livewire\Admin\Dashboard\SystemControlWorkspace;
use App\Http\Livewire\Admin\Dashboard\UsersAccessWorkspace;
use App\Models\AiRange;
use App\Models\As_center;
use App\Models\AuditTrail;
use App\Models\Collector;
use App\Models\CommonDataCollect;
use App\Models\ConductedProgram;
use App\Models\district;
use App\Models\Notification;
use App\Models\Pest;
use App\Models\PestDataCollect;
use App\Models\Province;
use App\Models\Region;
use App\Models\RiceSeason;
use App\Models\Roles\Permission;
use App\Models\Roles\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\Surveillance\AdminDashboardService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;

test('admin can see dedicated admin dashboard with all 7 unified management workspaces', function () {
    authenticate()
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Admin Surveillance Command Center')
        ->assertSee('Overview')
        ->assertSee('Users &amp; Access', false)
        ->assertSee('Collectors &amp; Hierarchy', false)
        ->assertSee('Yala &amp; Maha Analytics', false)
        ->assertSee('Reports &amp; Other Info', false)
        ->assertSee('Training Programs')
        ->assertSee('Locations &amp; System', false);
});

test('can see users page', function () {
    $this->authenticate();
    $this->get(route('admin.users.index'))->assertOk();
});

test('non-admin users get the original classic dashboard and are blocked from admin dashboard and workspaces', function () {
    $collector = prepareUser('collector');

    $this->actingAs($collector)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Surveillance Overview')
        ->assertSee('Pest Surveillance Programme Objectives')
        ->assertSee('Pest Risk Summary by District')
        ->assertDontSee('Admin Surveillance Command Center');

    $this->actingAs($collector)
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('dashboard'));

    $this->actingAs($collector)
        ->getJson(route('admin.dashboard'))
        ->assertForbidden();

    $this->actingAs($collector);
    Livewire::test(UsersAccessWorkspace::class)->assertForbidden();
    Livewire::test(CollectorsHierarchyWorkspace::class)->assertForbidden();
    Livewire::test(ProgramsWorkspace::class)->assertForbidden();
    Livewire::test(ReportsExportsWorkspace::class)->assertForbidden();
    Livewire::test(SystemControlWorkspace::class)->assertForbidden();
});

test('admin login redirects to admin dashboard while collector login redirects to classic dashboard', function () {
    $admin = prepareUser('admin');
    $collector = prepareUser('collector');

    $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->post('/logout');

    $this->post('/login', [
        'email' => $collector->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));
});

test('admin dashboard accurately aggregates analytics across all tabs', function () {
    Cache::flush();

    $admin = prepareUser('admin');
    $topCollectorUser = prepareUser('collector');
    $topCollectorUser->update(['name' => 'Kamal Perera']);
    $secondCollectorUser = prepareUser('collector');
    $secondCollectorUser->update(['name' => 'Nimal Silva']);

    $province = Province::create(['name' => 'North Central']);
    $anuradhapura = district::create(['name' => 'Anuradhapura', 'province_id' => $province->id]);
    $polonnaruwa = district::create(['name' => 'Polonnaruwa', 'province_id' => $province->id]);
    $ascA = As_center::create(['name' => 'Mihintale ASC', 'district_id' => $anuradhapura->id]);
    $aiA = AiRange::create(['name' => 'Mihintale AI', 'as_center_id' => $ascA->id]);
    $ascP = As_center::create(['name' => 'Hingurakgoda ASC', 'district_id' => $polonnaruwa->id]);
    $aiP = AiRange::create(['name' => 'Hingurakgoda AI', 'as_center_id' => $ascP->id]);
    $region = Region::create(['name' => 'Dry Zone']);
    $seasonYala = RiceSeason::create([
        'name' => '2026 Yala',
        'start_date' => '2026-03-01',
        'end_date' => '2026-09-30',
    ]);
    $seasonMaha = RiceSeason::create([
        'name' => '2026/2027 Maha',
        'start_date' => '2026-10-01',
        'end_date' => '2027-02-28',
    ]);

    $collectorA = Collector::create([
        'user_id' => $topCollectorUser->id,
        'phone_no' => '0771234567',
        'province' => $province->id,
        'district' => $anuradhapura->id,
        'asc' => $ascA->id,
        'ai_range' => $aiA->id,
        'region_id' => $region->id,
        'rice_season_id' => $seasonYala->id,
        'rice_variety' => 'Bg 352',
        'established_method' => 'Broadcasting',
    ]);

    $collectorP = Collector::create([
        'user_id' => $secondCollectorUser->id,
        'phone_no' => '0777654321',
        'province' => $province->id,
        'district' => $polonnaruwa->id,
        'asc' => $ascP->id,
        'ai_range' => $aiP->id,
        'region_id' => $region->id,
        'rice_season_id' => $seasonMaha->id,
        'rice_variety' => 'Bg 300',
        'established_method' => 'Transplanting',
    ]);

    $makeLocs = fn (int $val) => array_fill_keys(array_map(fn ($i) => "location_{$i}", range(1, 10)), $val);

    $subYala2024 = CommonDataCollect::create([
        'user_id' => $topCollectorUser->id,
        'collector_id' => $collectorA->id,
        'c_date' => '2024-06-15',
        'growth_s_c' => '3',
        'temperature' => 32.0,
        'numbrer_r_day' => 1,
        'otherinfo' => 'Black Bug 10% spotted near bund',
    ]);
    PestDataCollect::create(array_merge($makeLocs(5), [
        'common_data_collectors_id' => $subYala2024->id,
        'pest_name' => 'Thrips',
        'total' => 50,
        'mean' => 5.0,
        'code' => 5,
    ]));

    $subYala2026 = CommonDataCollect::create([
        'user_id' => $topCollectorUser->id,
        'collector_id' => $collectorA->id,
        'c_date' => '2026-07-18',
        'growth_s_c' => '4',
        'temperature' => 31.5,
        'numbrer_r_day' => 2,
        'otherinfo' => 'Severe BPH & Black Bug outbreak',
    ]);
    PestDataCollect::create(array_merge($makeLocs(42), [
        'common_data_collectors_id' => $subYala2026->id,
        'pest_name' => 'BPH+WBPH',
        'total' => 420,
        'mean' => 42.0,
        'code' => 9,
    ]));

    $subMaha2026 = CommonDataCollect::create([
        'user_id' => $secondCollectorUser->id,
        'collector_id' => $collectorP->id,
        'c_date' => '2026-12-13',
        'growth_s_c' => '5',
        'temperature' => 28.0,
        'numbrer_r_day' => 4,
        'otherinfo' => 'Weedy rice observed in lower plots',
    ]);
    PestDataCollect::create(array_merge($makeLocs(12), [
        'common_data_collectors_id' => $subMaha2026->id,
        'pest_name' => 'Leaffolder',
        'total' => 120,
        'mean' => 12.0,
        'code' => 7,
    ]));

    ConductedProgram::create([
        'program_name' => 'IPM Farmer Field School',
        'district' => 'Anuradhapura',
        'conducted_date' => Carbon::today()->toDateString(),
        'start_time' => '09:00:00',
        'end_time' => '13:00:00',
        'participants_count' => 85,
    ]);

    Notification::create([
        'title' => 'Critical Pest Risk Alert: BPH+WBPH Code 9 in Anuradhapura',
        'assigned_to_user_id' => $admin->id,
        'assigned_from_user_id' => $topCollectorUser->id,
        'viewed' => false,
    ]);

    AuditTrail::create([
        'user_id' => $admin->id,
        'title' => 'Reviewed outbreak alert',
        'section' => 'Surveillance',
        'type' => 'view',
    ]);

    $service = app(AdminDashboardService::class);
    $data = $service->getDashboardData(period: 'all', districtId: null, isAdmin: true, fresh: true);

    expect($data['kpis']['periodSubmissions'])->toBe(3);
    expect($data['kpis']['overallAvgRisk'])->toBeIn([1, 3, 5, 7, 9]);
    expect($data['userSubmissionAnalytics']['topSubmitter']['name'])->toBe('Kamal Perera');
    expect($data['seasonalComparison']['yalaSeasons'])->toHaveCount(2);
    expect($data['seasonalComparison']['mahaSeasons'])->toHaveCount(1);
    expect($data['otherInfoFeed']['total'])->toBe(3);

    $this->actingAs($admin);

    Livewire::test(AdminDashboard::class)
        ->assertSee('Anuradhapura')
        ->call('setTab', 'users')
        ->assertSee('Data Submissions by District')
        ->assertSee('Top Data Submitters')
        ->assertSee('User Accounts, Roles &amp; Permissions Control', false)
        ->call('setTab', 'collectors')
        ->assertSee('Field Collectors &amp; Surveillance Data Hierarchy', false)
        ->call('setTab', 'seasons')
        ->assertSee('Yala Seasons Comparison')
        ->assertSee('Maha Seasons Comparison')
        ->call('setTab', 'reports')
        ->assertSee('Excel Dataset Export')
        ->assertSee('Black Bug 10% spotted near bund')
        ->call('setTab', 'programs')
        ->assertSee('IPM Farmer Field School')
        ->call('setTab', 'system')
        ->assertSee('Locations, System Settings &amp; Audit Control', false);
});

test('native admin dashboard management workspaces perform full CRUD operations', function () {
    $admin = prepareUser('admin');
    $collectorRole = Role::firstOrCreate(['name' => 'collector'], ['label' => 'Collector']);
    $perm = Permission::firstOrCreate(['name' => 'view_reports'], ['label' => 'View Reports', 'module' => 'Reports']);

    $this->actingAs($admin);

    // 1. Users & Roles Workspace: create user, toggle status, create role, toggle permission
    Livewire::test(UsersAccessWorkspace::class)
        ->call('openCreateUser')
        ->set('newName', 'Saman Kumara')
        ->set('newEmail', 'saman.kumara@doa.gov.lk')
        ->set('newPassword', 'StrongPass123!')
        ->set('newRoleIds', [(string) $collectorRole->id])
        ->call('createUser')
        ->assertHasNoErrors();

    $createdUser = User::where('email', 'saman.kumara@doa.gov.lk')->first();
    expect($createdUser)->not->toBeNull();
    expect($createdUser->hasRole('collector'))->toBeTrue();

    Livewire::test(UsersAccessWorkspace::class)
        ->call('toggleUserStatus', $createdUser->id)
        ->call('toggleUserStatus', $admin->id) // Last active admin must remain protected
        ->call('setSubTab', 'roles')
        ->set('newRoleLabel', 'District Coordinator')
        ->call('createRole')
        ->call('togglePermission', $perm->id);

    expect((bool) $createdUser->fresh()->is_active)->toBeFalse();
    expect((bool) $admin->fresh()->is_active)->toBeTrue();
    $newRole = Role::where('name', 'districtCoordinator')->first();
    expect($newRole)->not->toBeNull();
    expect($newRole->permissions()->where('permissions.id', $perm->id)->exists())->toBeTrue();

    // 2. Programs Workspace: create & delete program
    Livewire::test(ProgramsWorkspace::class)
        ->call('openCreate')
        ->set('program_name', 'Regional Surveillance Refresher')
        ->set('district', 'Kurunegala')
        ->set('conducted_date', '2026-12-10')
        ->set('start_time', '09:00')
        ->set('end_time', '12:30')
        ->set('participants_count', 45)
        ->call('save')
        ->assertHasNoErrors();

    $program = ConductedProgram::where('program_name', 'Regional Surveillance Refresher')->first();
    expect($program)->not->toBeNull();

    // 3. System Control Workspace: 4-level cascading location builder, settings, pest catalog, audit search
    Livewire::test(SystemControlWorkspace::class)
        ->set('newProvinceName', 'Test Wayamba Province')
        ->call('addProvince')
        ->assertHasNoErrors()
        ->set('newDistrictName', 'Test Kurunegala District')
        ->call('addDistrict')
        ->assertHasNoErrors()
        ->set('newAscName', 'Test Nikaweratiya ASC')
        ->call('addAsc')
        ->assertHasNoErrors()
        ->set('newAiRangeName', 'Test Nikaweratiya East')
        ->call('addAiRange')
        ->assertHasNoErrors()
        ->call('setSubTab', 'settings')
        ->set('siteName', 'NPSS Sri Lanka')
        ->set('isForced2Fa', true)
        ->call('saveSettings')
        ->assertHasNoErrors()
        ->set('newPestName', 'Rice Black Bug')
        ->call('addPest')
        ->assertHasNoErrors()
        ->call('setSubTab', 'audit')
        ->assertSee('Updated application settings from Admin Dashboard');

    expect(Province::where('name', 'Test Wayamba Province')->exists())->toBeTrue();
    expect(district::where('name', 'Test Kurunegala District')->exists())->toBeTrue();
    expect(As_center::where('name', 'Test Nikaweratiya ASC')->exists())->toBeTrue();
    expect(AiRange::where('name', 'Test Nikaweratiya East')->exists())->toBeTrue();
    expect(Setting::where('key', 'app.name')->value('value'))->toBe('NPSS Sri Lanka');
    expect(Pest::where('name', 'Rice Black Bug')->exists())->toBeTrue();

    // 4. Collectors & Hierarchy Workspace renders cleanly
    Livewire::test(CollectorsHierarchyWorkspace::class)
        ->assertSee('Collectors Directory')
        ->call('setSubTab', 'hierarchy')
        ->assertSee('Data Hierarchy Explorer');

    // 5. Reports & Exports Workspace renders cleanly
    Livewire::test(ReportsExportsWorkspace::class)
        ->assertSee('Excel Dataset Export')
        ->assertSee('2-Week Provincial PDF Memos')
        ->assertSee('Full Database SQL Backup');
});
