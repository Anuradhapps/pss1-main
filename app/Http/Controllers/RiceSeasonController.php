<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Surveillance\RiceSeasonService;

/**
 * Legacy controller facade retained for backwards compatibility.
 * Delegates all season calculation logic to RiceSeasonService.
 */
class RiceSeasonController extends Controller
{
    public function getSeasson($year = null, $season = null): array
    {
        return app(RiceSeasonService::class)->resolveSeason(
            $year !== null ? (int) $year : null,
            $season !== null ? (string) $season : null
        );
    }
}
