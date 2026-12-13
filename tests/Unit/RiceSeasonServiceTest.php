<?php

declare(strict_types=1);

use App\Services\Surveillance\RiceSeasonService;
use Carbon\Carbon;

beforeEach(function () {
    $this->service = new RiceSeasonService();
});

afterEach(function () {
    Carbon::setTestNow();
});

test('resolves Yala season between March and September', function () {
    Carbon::setTestNow(Carbon::create(2025, 6, 15));

    $season = $this->service->resolveSeason();

    expect($season)->toBe([
        'startDate' => '2025-03-01',
        'endDate' => '2025-09-30',
        'seasonName' => '2025 Yala',
        'seasonId' => '20252025',
    ]);
});

test('resolves Maha season in October to December across year boundary', function () {
    Carbon::setTestNow(Carbon::create(2025, 11, 10));

    $season = $this->service->resolveSeason();

    expect($season)->toBe([
        'startDate' => '2025-10-01',
        'endDate' => '2026-02-28',
        'seasonName' => '2025/2026 Maha',
        'seasonId' => '20252026',
    ]);
});

test('resolves Maha season in January and handles leap year February', function () {
    Carbon::setTestNow(Carbon::create(2024, 1, 20));

    $season = $this->service->resolveSeason();

    expect($season)->toBe([
        'startDate' => '2023-10-01',
        'endDate' => '2024-02-29',
        'seasonName' => '2023/2024 Maha',
        'seasonId' => '20232024',
    ]);
});

test('explicit year and season override resolves expected season metadata', function () {
    $yala = $this->service->resolveSeason(2024, 'yala');
    $maha = $this->service->resolveSeason(2024, 'maha');

    expect($yala['seasonId'])->toBe('20242024');
    expect($yala['seasonName'])->toBe('2024 Yala');
    expect($maha['seasonId'])->toBe('20242025');
    expect($maha['seasonName'])->toBe('2024/2025 Maha');
});
