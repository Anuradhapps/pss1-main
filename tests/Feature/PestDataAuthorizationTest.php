<?php

declare(strict_types=1);

use App\Models\AiRange;
use App\Models\As_center;
use App\Models\Collector;
use App\Models\CommonDataCollect;
use App\Models\district;
use App\Models\Province;
use App\Models\Region;
use App\Models\RiceSeason;
use App\Models\Roles\Role;
use App\Models\Roles\RoleUser;
use App\Models\User;

function createSurveillanceFixture(User $owner): array
{
    $region = Region::firstOrCreate(['id' => 1], ['name' => 'Provincial']);
    $province = Province::firstOrCreate(['id' => 1], ['name' => 'Central']);
    $dist = district::firstOrCreate(['id' => 1], ['name' => 'Kandy', 'province_id' => $province->id]);
    $asc = As_center::firstOrCreate(['id' => 1], ['name' => 'Peradeniya', 'district_id' => $dist->id]);
    $aiRange = AiRange::firstOrCreate(['id' => 1], ['name' => 'Range A', 'as_center_id' => $asc->id]);
    $season = RiceSeason::firstOrCreate(
        ['id' => 20252025],
        ['name' => '2025 Yala', 'start_date' => '2025-03-01', 'end_date' => '2025-09-30']
    );

    $collector = Collector::create([
        'user_id' => $owner->id,
        'rice_season_id' => $season->id,
        'phone_no' => '0771234567',
        'region_id' => $region->id,
        'province' => $province->id,
        'district' => $dist->id,
        'asc' => $asc->id,
        'ai_range' => $aiRange->id,
        'village' => 'Gannoruwa',
        'gps_lati' => '7.27',
        'gps_long' => '80.60',
        'rice_variety' => 'Bg 300',
        'date_establish' => '2025-04-01',
        'established_method' => 'Broadcasting',
    ]);

    $commonData = CommonDataCollect::create([
        'user_id' => $owner->id,
        'collector_id' => $collector->id,
        'c_date' => '2025-05-01',
        'temperature' => 28,
        'growth_s_c' => 3,
        'numbrer_r_day' => 2,
        'otherinfo' => 'Routine inspection',
    ]);

    return [$collector, $commonData];
}

function assignUserRole(User $user, string $roleName): void
{
    $role = Role::firstOrCreate(['name' => $roleName], ['label' => ucfirst($roleName)]);
    RoleUser::firstOrCreate(['role_id' => $role->id, 'user_id' => $user->id]);
}

test('collector cannot view edit or delete another collectors pest data record', function () {
    $owner = User::factory()->create();
    assignUserRole($owner, 'collector');

    $otherCollector = User::factory()->create();
    assignUserRole($otherCollector, 'collector');

    [, $commonData] = createSurveillanceFixture($owner);

    $this->actingAs($otherCollector)
        ->get(route('pestdata.show', $commonData->id))
        ->assertForbidden();

    $this->actingAs($otherCollector)
        ->get(route('pestdata.edit', $commonData->id))
        ->assertForbidden();

    $this->actingAs($otherCollector)
        ->delete(route('pestdata.destroy', $commonData->id))
        ->assertForbidden();
});

test('owner collector can view and delete their own pest data record', function () {
    $owner = User::factory()->create();
    assignUserRole($owner, 'collector');

    [$collector, $commonData] = createSurveillanceFixture($owner);

    $this->actingAs($owner)
        ->get(route('pestdata.show', $commonData->id))
        ->assertOk();

    $this->actingAs($owner)
        ->delete(route('pestdata.destroy', $commonData->id))
        ->assertRedirect(route('pestdata.view', $collector->id));

    expect(CommonDataCollect::find($commonData->id))->toBeNull();
});

test('admin can view and delete any collectors pest data record', function () {
    $owner = User::factory()->create();
    assignUserRole($owner, 'collector');

    $admin = User::factory()->create();
    assignUserRole($admin, 'admin');

    [, $commonData] = createSurveillanceFixture($owner);

    $this->actingAs($admin)
        ->get(route('admin.collector.pest.show', $commonData->id))
        ->assertOk();

    $this->actingAs($admin)
        ->delete(route('admin.pestdata.destroy', $commonData->id))
        ->assertRedirect();

    expect(CommonDataCollect::find($commonData->id))->toBeNull();
});
