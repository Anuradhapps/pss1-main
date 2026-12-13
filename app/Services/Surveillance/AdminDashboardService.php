<?php

declare(strict_types=1);

namespace App\Services\Surveillance;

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
use App\Models\Roles\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Aggregates real-time operational intelligence for the Admin Surveillance Dashboard:
 * pest damage analytics, district/provincial risk matrices, user & role metrics,
 * collector activity, conducted training programs, alerts, and system audit activity.
 */
class AdminDashboardService
{
    public const PEST_CATALOG = [
        'Thrips' => ['key' => 'thrips', 'label' => 'Thrips', 'color' => '#3478A5'],
        'Gall Midge' => ['key' => 'gallMidge', 'label' => 'Gall Midge', 'color' => '#B87922'],
        'Leaffolder' => ['key' => 'leaffolder', 'label' => 'Leaffolder', 'color' => '#176B50'],
        'Yellow Stem Borer' => ['key' => 'yellowStemBorer', 'label' => 'Stem Borer', 'color' => '#172B3A'],
        'BPH+WBPH' => ['key' => 'bphWbph', 'label' => 'BPH / WBPH', 'color' => '#C34D4D'],
        'Paddy Bug' => ['key' => 'paddyBug', 'label' => 'Paddy Bug', 'color' => '#25845A'],
    ];

    public const GROWTH_STAGE_LABELS = [
        '1' => 'Seedling',
        '2' => 'Early Tillering',
        '3' => 'Active Tillering',
        '4' => 'Max Tillering',
        '5' => 'Panicle Initiation',
        '6' => 'Booting',
        '7' => 'Heading',
        '8' => 'Flowering',
        '9' => 'Milk / Dough',
        '10' => 'Maturity',
    ];

    public function __construct(
        protected RiceSeasonService $seasonService,
        protected PestRiskCalculator $riskCalculator,
    ) {
    }

    /**
     * Resolve the start date and human label for a dashboard period key.
     *
     * @return array{key: string, label: string, startDate: ?Carbon, endDate: Carbon, season: array}
     */
    public function resolvePeriod(string $period): array
    {
        $season = $this->seasonService->resolveSeason();
        $now = Carbon::now();

        return match ($period) {
            '7d' => [
                'key' => '7d',
                'label' => 'Last 7 Days',
                'startDate' => $now->copy()->subDays(7)->startOfDay(),
                'endDate' => $now->copy()->endOfDay(),
                'season' => $season,
            ],
            '90d' => [
                'key' => '90d',
                'label' => 'Last 90 Days',
                'startDate' => $now->copy()->subDays(90)->startOfDay(),
                'endDate' => $now->copy()->endOfDay(),
                'season' => $season,
            ],
            'season' => [
                'key' => 'season',
                'label' => $season['seasonName'] . ' Season',
                'startDate' => Carbon::parse($season['startDate'])->startOfDay(),
                'endDate' => Carbon::parse($season['endDate'])->endOfDay(),
                'season' => $season,
            ],
            'all' => [
                'key' => 'all',
                'label' => 'All Recorded Data',
                'startDate' => null,
                'endDate' => $now->copy()->endOfDay(),
                'season' => $season,
            ],
            default => [
                'key' => '30d',
                'label' => 'Last 30 Days',
                'startDate' => $now->copy()->subDays(30)->startOfDay(),
                'endDate' => $now->copy()->endOfDay(),
                'season' => $season,
            ],
        };
    }

    /**
     * Build the full dashboard dataset (cached briefly per filter & role scope).
     */
    public function getDashboardData(string $period = '30d', ?int $districtId = null, bool $isAdmin = false, bool $fresh = false): array
    {
        $periodInfo = $this->resolvePeriod($period);
        $cacheKey = sprintf(
            'npss_admin_dashboard_v4_%s_%s_%s',
            $periodInfo['key'],
            $districtId ? (string) $districtId : 'all',
            $isAdmin ? 'admin' : 'std'
        );

        if ($fresh) {
            Cache::forget($cacheKey);
        }

        return Cache::remember($cacheKey, 120, function () use ($periodInfo, $districtId, $isAdmin) {
            $submissions = $this->fetchScopedSubmissions($periodInfo['startDate'], $districtId);
            $allSubmissions = $periodInfo['startDate'] === null
                ? $submissions
                : $this->fetchScopedSubmissions(null, $districtId);

            $pestAnalytics = $this->buildPestDamageAnalytics($submissions);
            $districtMatrix = $this->buildDistrictMatrix($submissions);
            $environmentAndCrops = $this->buildCropAndEnvironmentStats($submissions);
            $recentSubmissions = $this->buildRecentSubmissions($submissions);
            $network = $this->buildSurveillanceNetworkMetrics($districtId);
            $seasonalComparison = $this->buildSeasonalPestComparisons($allSubmissions);
            $otherInfoFeed = $this->buildOtherInfoFeed($allSubmissions);

            $charts = $this->buildChartPayloads($submissions, $pestAnalytics);
            $charts['yalaComparison'] = $seasonalComparison['charts']['yala'];
            $charts['mahaComparison'] = $seasonalComparison['charts']['maha'];
            $charts['pestBySeason'] = $seasonalComparison['charts']['byPest'];

            $data = [
                'period' => $periodInfo,
                'generatedAt' => Carbon::now()->format('M d, Y · H:i'),
                'kpis' => $this->buildExecutiveKpis($submissions, $pestAnalytics, $network, $isAdmin),
                'network' => $network,
                'pestAnalytics' => $pestAnalytics,
                'districtMatrix' => $districtMatrix,
                'environmentAndCrops' => $environmentAndCrops,
                'recentSubmissions' => $recentSubmissions,
                'seasonalComparison' => $seasonalComparison,
                'otherInfoFeed' => $otherInfoFeed,
                'charts' => $charts,
                'districtsFilter' => district::orderBy('name')->get(['id', 'name']),
            ];

            if ($isAdmin) {
                $userSubmissionAnalytics = $this->buildUserSubmissionAnalytics($submissions);
                $data['usersIntelligence'] = $this->buildUserAndRoleIntelligence();
                $data['userSubmissionAnalytics'] = $userSubmissionAnalytics;
                $data['topCollectors'] = $this->buildTopCollectors($periodInfo['startDate'], $districtId);
                $data['provincialCoverage'] = $this->buildProvincialCoverage($submissions);
                $data['trainingPrograms'] = $this->buildConductedProgramsSummary();
                $data['recentAlerts'] = $this->buildRecentAlerts();
                $data['recentAuditTrails'] = $this->buildRecentAuditTrails();

                $data['charts']['districtSubmissions'] = $userSubmissionAnalytics['charts']['byDistrict'];
                $data['charts']['topSubmitters'] = $userSubmissionAnalytics['charts']['topSubmitters'];
                $data['charts']['submissionPeriods'] = $userSubmissionAnalytics['charts']['byPeriod'];
            }

            return $data;
        });
    }

    /**
     * Fetch scoped submissions with eager-loaded collector, geography, user, and pest readings.
     */
    protected function fetchScopedSubmissions(?Carbon $startDate, ?int $districtId): Collection
    {
        $query = CommonDataCollect::query()
            ->with([
                'user:id,name,email,image',
                'collector:id,user_id,province,district,asc,ai_range,rice_variety,established_method,village',
                'collector.getDistrict:id,name,province_id',
                'collector.getProvince:id,name',
                'collector.getAiRange:id,name',
                'collector.getAsCenter:id,name',
                'pestDataCollect:id,common_data_collectors_id,pest_name,total,mean,code',
            ])
            ->orderByDesc('c_date')
            ->orderByDesc('created_at');

        if ($startDate !== null) {
            $dateStr = $startDate->toDateString();
            $query->where(function ($q) use ($dateStr, $startDate) {
                $q->where('c_date', '>=', $dateStr)
                    ->orWhere(function ($q2) use ($startDate) {
                        $q2->whereNull('c_date')->where('created_at', '>=', $startDate);
                    });
            });
        }

        if ($districtId !== null) {
            $query->whereHas('collector', fn ($q) => $q->where('district', $districtId));
        }

        return $query->get();
    }

    /**
     * Top-level KPI metrics across surveillance, pest risk, users, and coverage.
     */
    protected function buildExecutiveKpis(Collection $submissions, array $pestAnalytics, array $network, bool $isAdmin): array
    {
        $totalAllSubmissions = CommonDataCollect::count();
        $activeReportingDistricts = $submissions
            ->pluck('collector.district')
            ->filter()
            ->unique()
            ->count();

        $activeCollectorsInPeriod = $submissions
            ->pluck('collector_id')
            ->filter()
            ->unique()
            ->count();

        $unreadNotifications = Notification::where(function ($q) {
            $q->where('viewed', false)->orWhereNull('viewed');
        })->count();

        return [
            'periodSubmissions' => $submissions->count(),
            'totalSubmissions' => $totalAllSubmissions,
            'criticalIncidents' => $pestAnalytics['totals']['criticalReadings'],
            'thresholdIncidents' => $pestAnalytics['totals']['thresholdReadings'],
            'highRiskSubmissions' => $pestAnalytics['totals']['highRiskSubmissions'],
            'overallAvgRisk' => $pestAnalytics['totals']['overallAvgRisk'],
            'dominantPest' => $pestAnalytics['dominantPest'],
            'activeReportingDistricts' => $activeReportingDistricts,
            'totalDistricts' => $network['districts'],
            'activeCollectorsInPeriod' => $activeCollectorsInPeriod,
            'totalCollectors' => $network['collectors'],
            'totalUsers' => $isAdmin ? User::count() : 0,
            'activeUsers' => $isAdmin ? User::where('is_active', 1)->count() : 0,
            'unreadAlerts' => $unreadNotifications,
            'conductedPrograms' => $network['conductedPrograms'],
        ];
    }

    /**
     * Static geographic & infrastructure inventory counts.
     */
    protected function buildSurveillanceNetworkMetrics(?int $districtId): array
    {
        $collectorsQuery = Collector::query();
        if ($districtId !== null) {
            $collectorsQuery->where('district', $districtId);
        }

        return [
            'provinces' => Province::count(),
            'districts' => district::count(),
            'ascs' => As_center::count(),
            'aiRanges' => AiRange::count(),
            'pests' => Pest::count(),
            'collectors' => $collectorsQuery->count(),
            'conductedPrograms' => ConductedProgram::count(),
            'totalParticipants' => (int) ConductedProgram::sum('participants_count'),
        ];
    }

    /**
     * Per-species pest damage metrics, risk tier distribution, and critical hotspot feed.
     */
    protected function buildPestDamageAnalytics(Collection $submissions): array
    {
        $perPest = [];
        foreach (self::PEST_CATALOG as $name => $meta) {
            $perPest[$name] = [
                'name' => $name,
                'key' => $meta['key'],
                'label' => $meta['label'],
                'color' => $meta['color'],
                'readings' => 0,
                'codeSum' => 0,
                'totalCount' => 0,
                'maxCode' => 0,
                'criticalCount' => 0,
                'thresholdCount' => 0,
                'lowCount' => 0,
                'noneCount' => 0,
                'avgCode' => 0,
            ];
        }

        $tiers = ['none' => 0, 'low' => 0, 'threshold' => 0, 'critical' => 0];
        $hotspots = [];
        $highRiskSubmissionIds = [];
        $allCodeSum = 0;
        $allCodeCount = 0;

        foreach ($submissions as $submission) {
            $districtName = $submission->collector?->getDistrict?->name ?? 'Unassigned';
            $aiRangeName = $submission->collector?->getAiRange?->name ?? '—';
            $collectorName = $submission->user?->name ?? 'Field Collector';
            $date = $submission->c_date ?: optional($submission->created_at)->toDateString();

            foreach ($submission->pestDataCollect as $row) {
                $pestName = (string) $row->pest_name;
                if (! isset($perPest[$pestName])) {
                    continue;
                }

                $code = (int) $row->code;
                $total = (int) $row->total;

                $perPest[$pestName]['readings']++;
                $perPest[$pestName]['codeSum'] += $code;
                $perPest[$pestName]['totalCount'] += $total;
                $perPest[$pestName]['maxCode'] = max($perPest[$pestName]['maxCode'], $code);

                $allCodeSum += $code;
                $allCodeCount++;

                if ($code >= 7) {
                    $perPest[$pestName]['criticalCount']++;
                    $tiers['critical']++;
                    $highRiskSubmissionIds[$submission->id] = true;
                } elseif ($code >= 5) {
                    $perPest[$pestName]['thresholdCount']++;
                    $tiers['threshold']++;
                    $highRiskSubmissionIds[$submission->id] = true;
                } elseif ($code >= 1) {
                    $perPest[$pestName]['lowCount']++;
                    $tiers['low']++;
                } else {
                    $perPest[$pestName]['noneCount']++;
                    $tiers['none']++;
                }

                if ($code >= 5) {
                    $hotspots[] = [
                        'submission_id' => $submission->id,
                        'pest_label' => self::PEST_CATALOG[$pestName]['label'],
                        'pest_color' => self::PEST_CATALOG[$pestName]['color'],
                        'code' => $code,
                        'total' => $total,
                        'mean' => round((float) $row->mean, 2),
                        'district' => $districtName,
                        'ai_range' => $aiRangeName,
                        'collector' => $collectorName,
                        'date' => $date,
                    ];
                }
            }
        }

        foreach ($perPest as $name => &$stats) {
            $rawAvg = $stats['readings'] > 0
                ? ($stats['codeSum'] / $stats['readings'])
                : 0.0;
            $stats['avgCode'] = $this->riskCalculator->snapAverageCode($rawAvg);
        }
        unset($stats);

        // Sort pests by average risk descending to highlight highest threat first
        $rankedPests = collect($perPest)
            ->sortByDesc(fn ($p) => [$p['criticalCount'], $p['avgCode'], $p['maxCode']])
            ->values();

        $topPest = $rankedPests->first();
        $dominantPest = ($topPest && ($topPest['avgCode'] > 0 || $topPest['maxCode'] > 0))
            ? ['label' => $topPest['label'], 'avgCode' => $topPest['avgCode'], 'maxCode' => $topPest['maxCode']]
            : null;

        // Sort hotspots by risk code desc, then date desc
        usort($hotspots, function ($a, $b) {
            return [$b['code'], $b['date']] <=> [$a['code'], $a['date']];
        });

        return [
            'bySpecies' => array_values($perPest),
            'rankedSpecies' => $rankedPests->all(),
            'tiers' => $tiers,
            'hotspots' => array_slice($hotspots, 0, 10),
            'dominantPest' => $dominantPest,
            'totals' => [
                'totalReadings' => $allCodeCount,
                'criticalReadings' => $tiers['critical'],
                'thresholdReadings' => $tiers['threshold'],
                'highRiskSubmissions' => count($highRiskSubmissionIds),
                'overallAvgRisk' => $allCodeCount > 0
                    ? $this->riskCalculator->snapAverageCode($allCodeSum / $allCodeCount)
                    : 0,
            ],
        ];
    }

    /**
     * District-by-pest risk matrix calculated via PestRiskCalculator across the selected period.
     */
    protected function buildDistrictMatrix(Collection $submissions): array
    {
        $byDistrict = [];

        foreach ($submissions as $submission) {
            $districtModel = $submission->collector?->getDistrict;
            if (! $districtModel) {
                continue;
            }

            $dId = $districtModel->id;
            if (! isset($byDistrict[$dId])) {
                $byDistrict[$dId] = [
                    'id' => $dId,
                    'name' => $districtModel->name,
                    'submissions' => 0,
                    'collectors' => [],
                    'pestCodes' => [],
                    'criticalCount' => 0,
                ];
            }

            $byDistrict[$dId]['submissions']++;
            if ($submission->collector_id) {
                $byDistrict[$dId]['collectors'][$submission->collector_id] = true;
            }

            foreach ($submission->pestDataCollect as $row) {
                $name = (string) $row->pest_name;
                if (! isset(self::PEST_CATALOG[$name])) {
                    continue;
                }
                $key = self::PEST_CATALOG[$name]['key'];
                $code = (int) $row->code;
                $byDistrict[$dId]['pestCodes'][$key][] = $code;
                if ($code >= 7) {
                    $byDistrict[$dId]['criticalCount']++;
                }
            }
        }

        $matrix = [];
        foreach ($byDistrict as $entry) {
            $pests = [];
            $worstCode = 0;

            foreach (self::PEST_CATALOG as $meta) {
                $key = $meta['key'];
                $codes = $entry['pestCodes'][$key] ?? [];
                $avg = ! empty($codes) ? array_sum($codes) / count($codes) : 0.0;
                $nearest = $this->riskCalculator->snapAverageCode($avg);
                $pests[$key] = $nearest;
                $worstCode = max($worstCode, $nearest);
            }

            $matrix[] = [
                'id' => $entry['id'],
                'name' => $entry['name'],
                'submissions' => $entry['submissions'],
                'collectorCount' => count($entry['collectors']),
                'criticalCount' => $entry['criticalCount'],
                'worstCode' => $worstCode,
                'pests' => $pests,
            ];
        }

        // Order by worst risk descending, then submissions descending, then alphabetically
        usort($matrix, function ($a, $b) {
            return [$b['worstCode'], $b['criticalCount'], $b['submissions'], $a['name']]
                <=> [$a['worstCode'], $a['criticalCount'], $a['submissions'], $b['name']];
        });

        return $matrix;
    }

    /**
     * Crop growth stage, rice variety, and micro-climate summary (temperature & rainy days).
     */
    protected function buildCropAndEnvironmentStats(Collection $submissions): array
    {
        $temps = [];
        $rainDays = [];
        $varieties = [];
        $growthStages = [];

        foreach ($submissions as $submission) {
            if (is_numeric($submission->temperature)) {
                $temps[] = (float) $submission->temperature;
            }
            if (is_numeric($submission->numbrer_r_day)) {
                $rainDays[] = (float) $submission->numbrer_r_day;
            }

            $variety = trim((string) ($submission->collector?->rice_variety ?? ''));
            if ($variety !== '') {
                $varieties[$variety] = ($varieties[$variety] ?? 0) + 1;
            }

            $stageCode = trim((string) ($submission->growth_s_c ?? ''));
            if ($stageCode !== '') {
                $stageLabel = self::GROWTH_STAGE_LABELS[$stageCode] ?? ('Stage ' . $stageCode);
                $growthStages[$stageLabel] = ($growthStages[$stageLabel] ?? 0) + 1;
            }
        }

        arsort($varieties);
        arsort($growthStages);

        return [
            'avgTemperature' => ! empty($temps) ? round(array_sum($temps) / count($temps), 1) : null,
            'minTemperature' => ! empty($temps) ? round(min($temps), 1) : null,
            'maxTemperature' => ! empty($temps) ? round(max($temps), 1) : null,
            'avgRainDays' => ! empty($rainDays) ? round(array_sum($rainDays) / count($rainDays), 1) : null,
            'topVarieties' => array_slice($varieties, 0, 5, true),
            'growthStages' => array_slice($growthStages, 0, 6, true),
        ];
    }

    /**
     * Latest 8 field submissions formatted for the recent activity table.
     */
    protected function buildRecentSubmissions(Collection $submissions): array
    {
        return $submissions->take(8)->map(function (CommonDataCollect $submission) {
            $peakCode = 0;
            $peakPest = 'None';
            $criticalCount = 0;

            foreach ($submission->pestDataCollect as $row) {
                $name = (string) $row->pest_name;
                if (! isset(self::PEST_CATALOG[$name])) {
                    continue;
                }
                $code = (int) $row->code;
                if ($code >= 7) {
                    $criticalCount++;
                }
                if ($code > $peakCode) {
                    $peakCode = $code;
                    $peakPest = self::PEST_CATALOG[$name]['label'];
                }
            }

            $stageCode = trim((string) ($submission->growth_s_c ?? ''));

            return [
                'id' => $submission->id,
                'date' => $submission->c_date ?: optional($submission->created_at)->toDateString(),
                'collector' => $submission->user?->name ?? 'Unknown Collector',
                'district' => $submission->collector?->getDistrict?->name ?? '—',
                'ai_range' => $submission->collector?->getAiRange?->name ?? '—',
                'rice_variety' => $submission->collector?->rice_variety ?: '—',
                'growth_stage' => self::GROWTH_STAGE_LABELS[$stageCode] ?? ($stageCode !== '' ? "Stage {$stageCode}" : '—'),
                'temperature' => is_numeric($submission->temperature) ? round((float) $submission->temperature, 1) : null,
                'rain_days' => is_numeric($submission->numbrer_r_day) ? (int) $submission->numbrer_r_day : null,
                'peak_code' => $peakCode,
                'peak_pest' => $peakPest,
                'critical_count' => $criticalCount,
                'notes' => $submission->otherinfo,
            ];
        })->values()->all();
    }

    /**
     * Chart.js payloads for timeline trend, per-pest severity, and risk tier breakdown.
     */
    protected function buildChartPayloads(Collection $submissions, array $pestAnalytics): array
    {
        // 1. Timeline Trend (grouped by submission date ascending, up to 14 most recent active dates)
        $byDate = [];
        foreach ($submissions as $submission) {
            $date = $submission->c_date ?: optional($submission->created_at)->toDateString();
            if (! $date) {
                continue;
            }
            if (! isset($byDate[$date])) {
                $byDate[$date] = ['submissions' => 0, 'critical' => 0, 'peakSum' => 0];
            }
            $byDate[$date]['submissions']++;

            $subPeak = 0;
            foreach ($submission->pestDataCollect as $row) {
                if (! isset(self::PEST_CATALOG[(string) $row->pest_name])) {
                    continue;
                }
                $code = (int) $row->code;
                $subPeak = max($subPeak, $code);
                if ($code >= 7) {
                    $byDate[$date]['critical']++;
                }
            }
            $byDate[$date]['peakSum'] += $subPeak;
        }

        ksort($byDate);
        if (count($byDate) > 14) {
            $byDate = array_slice($byDate, -14, 14, true);
        }

        $trendLabels = [];
        $trendSubmissions = [];
        $trendAvgPeakRisk = [];
        $trendCritical = [];

        foreach ($byDate as $date => $vals) {
            $trendLabels[] = Carbon::parse($date)->format('M d');
            $trendSubmissions[] = $vals['submissions'];
            $trendAvgPeakRisk[] = $vals['submissions'] > 0
                ? $this->riskCalculator->snapAverageCode($vals['peakSum'] / $vals['submissions'])
                : 0;
            $trendCritical[] = $vals['critical'];
        }

        // 2. Per-Pest Damage Bar Chart
        $pestLabels = [];
        $pestAvgCodes = [];
        $pestMaxCodes = [];
        $pestColors = [];

        foreach ($pestAnalytics['bySpecies'] as $species) {
            $pestLabels[] = $species['label'];
            $pestAvgCodes[] = $species['avgCode'];
            $pestMaxCodes[] = $species['maxCode'];
            $pestColors[] = $species['color'];
        }

        // 3. Risk Distribution Donut Chart
        $tiers = $pestAnalytics['tiers'];

        return [
            'trend' => [
                'labels' => $trendLabels,
                'submissions' => $trendSubmissions,
                'avgPeakRisk' => $trendAvgPeakRisk,
                'critical' => $trendCritical,
            ],
            'pestSeverity' => [
                'labels' => $pestLabels,
                'avgCodes' => $pestAvgCodes,
                'maxCodes' => $pestMaxCodes,
                'colors' => $pestColors,
            ],
            'riskTiers' => [
                'labels' => ['Critical (7–9)', 'Threshold (5)', 'Low (1–3)', 'None (0)'],
                'values' => [$tiers['critical'], $tiers['threshold'], $tiers['low'], $tiers['none']],
                'colors' => ['#C34D4D', '#B87922', '#176B50', '#CBD6CE'],
            ],
        ];
    }

    /**
     * Admin-only User, Role, Security & Recent Account intelligence.
     */
    protected function buildUserAndRoleIntelligence(): array
    {
        $total = User::count();
        $active = User::where('is_active', 1)->count();
        $inactive = max(0, $total - $active);
        $twoFaEnabled = User::where('two_fa_active', 'Yes')->count();
        $pendingInvites = User::whereNotNull('invite_token')->whereNull('joined_at')->count();
        $activeLast7Days = User::where('last_logged_in_at', '>=', Carbon::now()->subDays(7))->count();
        $newLast30Days = User::where('created_at', '>=', Carbon::now()->subDays(30))->count();

        // Role breakdown via single aggregated join
        $roleCounts = DB::table('roles')
            ->leftJoin('role_user', 'roles.id', '=', 'role_user.role_id')
            ->leftJoin('users', function ($join) {
                $join->on('role_user.user_id', '=', 'users.id')
                    ->whereNull('users.deleted_at');
            })
            ->select('roles.id', 'roles.name', 'roles.label', DB::raw('COUNT(users.id) as user_count'))
            ->groupBy('roles.id', 'roles.name', 'roles.label')
            ->orderByDesc('user_count')
            ->get()
            ->map(function ($row) use ($total) {
                $count = (int) $row->user_count;
                return [
                    'id' => $row->id,
                    'name' => $row->name,
                    'label' => $row->label ?: ucfirst($row->name),
                    'count' => $count,
                    'percent' => $total > 0 ? round(($count / $total) * 100, 1) : 0.0,
                ];
            })
            ->all();

        $recentUsers = User::with('roles:id,name,label')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get(['id', 'name', 'email', 'image', 'is_active', 'two_fa_active', 'last_logged_in_at', 'created_at'])
            ->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'image' => $u->image,
                'is_active' => (bool) $u->is_active,
                'two_fa' => $u->two_fa_active === 'Yes',
                'roles' => $u->roles->map(fn ($r) => $r->label ?: ucfirst($r->name))->all(),
                'last_login' => $u->last_logged_in_at ? Carbon::parse($u->last_logged_in_at)->diffForHumans() : 'Never',
                'joined' => optional($u->created_at)->format('M d, Y'),
            ])
            ->all();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
            'twoFaEnabled' => $twoFaEnabled,
            'twoFaPercent' => $total > 0 ? round(($twoFaEnabled / $total) * 100, 1) : 0.0,
            'pendingInvites' => $pendingInvites,
            'activeLast7Days' => $activeLast7Days,
            'newLast30Days' => $newLast30Days,
            'roleBreakdown' => $roleCounts,
            'recentUsers' => $recentUsers,
        ];
    }

    /**
     * Top contributing field collectors ranked by surveillance submissions.
     */
    protected function buildTopCollectors(?Carbon $startDate, ?int $districtId): array
    {
        $query = Collector::query()
            ->with([
                'user:id,name,email,image',
                'getDistrict:id,name',
                'getAiRange:id,name',
            ])
            ->withCount(['commonDataCollect as submissions_count' => function ($q) use ($startDate) {
                if ($startDate !== null) {
                    $dateStr = $startDate->toDateString();
                    $q->where(function ($sub) use ($dateStr, $startDate) {
                        $sub->where('c_date', '>=', $dateStr)
                            ->orWhere(function ($sub2) use ($startDate) {
                                $sub2->whereNull('c_date')->where('created_at', '>=', $startDate);
                            });
                    });
                }
            }])
            ->withMax('commonDataCollect as last_submission_date', 'c_date');

        if ($districtId !== null) {
            $query->where('district', $districtId);
        }

        return $query
            ->orderByDesc('submissions_count')
            ->limit(6)
            ->get()
            ->map(fn (Collector $c) => [
                'id' => $c->id,
                'name' => $c->user?->name ?? 'Unnamed Collector',
                'district' => $c->getDistrict?->name ?? '—',
                'ai_range' => $c->getAiRange?->name ?? '—',
                'rice_variety' => $c->rice_variety ?: '—',
                'submissions_count' => (int) $c->submissions_count,
                'last_submission' => $c->last_submission_date ?: 'No reports yet',
            ])
            ->all();
    }

    /**
     * Provincial distribution of registered collectors and scoped submissions.
     */
    protected function buildProvincialCoverage(Collection $submissions): array
    {
        $collectorsByProvince = Collector::query()
            ->select('province', DB::raw('COUNT(*) as collector_count'))
            ->whereNotNull('province')
            ->groupBy('province')
            ->pluck('collector_count', 'province');

        $submissionsByProvince = [];
        $criticalByProvince = [];

        foreach ($submissions as $submission) {
            $provId = $submission->collector?->province;
            if (! $provId) {
                continue;
            }
            $submissionsByProvince[$provId] = ($submissionsByProvince[$provId] ?? 0) + 1;
            $hasCritical = $submission->pestDataCollect->contains(fn ($r) => isset(self::PEST_CATALOG[(string) $r->pest_name]) && (int) $r->code >= 7);
            if ($hasCritical) {
                $criticalByProvince[$provId] = ($criticalByProvince[$provId] ?? 0) + 1;
            }
        }

        return Province::orderBy('name')
            ->get(['id', 'name'])
            ->map(function (Province $province) use ($collectorsByProvince, $submissionsByProvince, $criticalByProvince) {
                return [
                    'id' => $province->id,
                    'name' => $province->name,
                    'collectors' => (int) ($collectorsByProvince[$province->id] ?? 0),
                    'submissions' => (int) ($submissionsByProvince[$province->id] ?? 0),
                    'criticalSubmissions' => (int) ($criticalByProvince[$province->id] ?? 0),
                ];
            })
            ->sortByDesc(fn ($p) => [$p['submissions'], $p['collectors']])
            ->values()
            ->all();
    }

    /**
     * Conducted farmer training & awareness programs summary.
     */
    protected function buildConductedProgramsSummary(): array
    {
        $total = ConductedProgram::count();
        $participants = (int) ConductedProgram::sum('participants_count');

        $latest = ConductedProgram::orderByDesc('conducted_date')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get(['id', 'program_name', 'district', 'conducted_date', 'participants_count'])
            ->map(fn (ConductedProgram $p) => [
                'id' => $p->id,
                'name' => $p->program_name,
                'district' => $p->district ?: '—',
                'date' => $p->conducted_date ?: '—',
                'participants' => (int) $p->participants_count,
            ])
            ->all();

        return [
            'total' => $total,
            'participants' => $participants,
            'latest' => $latest,
        ];
    }

    /**
     * Recent high-priority notifications / alerts for admin awareness.
     */
    protected function buildRecentAlerts(): array
    {
        $unreadCount = Notification::where(function ($q) {
            $q->where('viewed', false)->orWhereNull('viewed');
        })->count();

        $latest = Notification::with('assignedTo:id,name')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get(['id', 'title', 'link', 'viewed', 'assigned_to_user_id', 'created_at'])
            ->map(fn (Notification $n) => [
                'id' => $n->id,
                'title' => $n->title,
                'link' => $n->link,
                'unread' => ! (bool) $n->viewed,
                'severity' => $n->severity,
                'recipient' => $n->assignedTo?->name ?? 'System',
                'time' => optional($n->created_at)->diffForHumans(),
            ])
            ->all();

        return [
            'unreadCount' => $unreadCount,
            'latest' => $latest,
        ];
    }

    /**
     * Recent system audit trail events for governance visibility.
     */
    protected function buildRecentAuditTrails(): array
    {
        return AuditTrail::with('user:id,name')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get(['id', 'user_id', 'title', 'section', 'type', 'created_at'])
            ->map(fn (AuditTrail $log) => [
                'id' => $log->id,
                'title' => $log->title,
                'section' => $log->section ?: 'System',
                'type' => $log->type ?: 'event',
                'user' => $log->user?->name ?? 'System',
                'time' => optional($log->created_at)->diffForHumans(),
            ])
            ->all();
    }

    /**
     * Resolve season metadata (seasonId, seasonName, seasonType: Yala|Maha) for a submission.
     *
     * @return array{seasonId: string, seasonName: string, seasonType: string}
     */
    protected function resolveSubmissionSeason(CommonDataCollect $submission): array
    {
        $rawDate = $submission->c_date ?: optional($submission->created_at)->toDateString();
        $date = $rawDate ? Carbon::parse($rawDate) : Carbon::now();
        $resolved = $this->seasonService->resolveSeason(referenceDate: $date);
        $type = str_contains($resolved['seasonName'], 'Yala') ? 'Yala' : 'Maha';

        return [
            'seasonId' => $resolved['seasonId'],
            'seasonName' => $resolved['seasonName'],
            'seasonType' => $type,
        ];
    }

    /**
     * Admin-only submission analytics answering:
     * 1. How much data each district submits (and how many contributors)
     * 2. Who submits the most data (ranked user leaderboard)
     * 3. During which time periods (months & seasons) data was submitted
     */
    protected function buildUserSubmissionAnalytics(Collection $submissions): array
    {
        $totalSubmissions = $submissions->count();
        $byDistrict = [];
        $byUser = [];
        $byMonth = [];

        foreach ($submissions as $submission) {
            $rawDate = $submission->c_date ?: optional($submission->created_at)->toDateString();
            $date = $rawDate ? Carbon::parse($rawDate) : null;
            $season = $this->resolveSubmissionSeason($submission);

            $districtId = $submission->collector?->district ?? 0;
            $districtName = $submission->collector?->getDistrict?->name ?? 'Unassigned District';
            $aiRangeName = $submission->collector?->getAiRange?->name ?? '—';

            $userKey = (string) ($submission->user_id ?: ('collector_' . $submission->collector_id));
            $userName = $submission->user?->name ?? 'Unknown Collector';
            $userEmail = $submission->user?->email ?? '';
            $userImage = $submission->user?->image;

            $hasCritical = $submission->pestDataCollect->contains(
                fn ($r) => isset(self::PEST_CATALOG[(string) $r->pest_name]) && (int) $r->code >= 7
            );

            // 1. District submission counts & distinct contributors
            if (! isset($byDistrict[$districtId])) {
                $byDistrict[$districtId] = [
                    'district_id' => $districtId,
                    'district_name' => $districtName,
                    'submissions' => 0,
                    'submitters' => [],
                    'critical_reports' => 0,
                    'latest_date' => $rawDate,
                ];
            }
            $byDistrict[$districtId]['submissions']++;
            $byDistrict[$districtId]['submitters'][$userKey] = true;
            if ($hasCritical) {
                $byDistrict[$districtId]['critical_reports']++;
            }
            if ($rawDate && (! $byDistrict[$districtId]['latest_date'] || $rawDate > $byDistrict[$districtId]['latest_date'])) {
                $byDistrict[$districtId]['latest_date'] = $rawDate;
            }

            // 2. Top submitters (grouped by user)
            if (! isset($byUser[$userKey])) {
                $byUser[$userKey] = [
                    'user_id' => $submission->user_id,
                    'collector_id' => $submission->collector_id,
                    'name' => $userName,
                    'email' => $userEmail,
                    'image' => $userImage,
                    'districts' => [],
                    'ai_ranges' => [],
                    'submissions' => 0,
                    'critical_reports' => 0,
                    'months' => [],
                    'seasons' => [],
                    'last_submission' => $rawDate,
                ];
            }
            $byUser[$userKey]['submissions']++;
            $byUser[$userKey]['districts'][$districtName] = true;
            if ($aiRangeName !== '—') {
                $byUser[$userKey]['ai_ranges'][$aiRangeName] = true;
            }
            if ($hasCritical) {
                $byUser[$userKey]['critical_reports']++;
            }
            if ($date) {
                $byUser[$userKey]['months'][$date->format('Y-m')] = $date->format('M Y');
            }
            $byUser[$userKey]['seasons'][$season['seasonId']] = $season['seasonName'];
            if ($rawDate && (! $byUser[$userKey]['last_submission'] || $rawDate > $byUser[$userKey]['last_submission'])) {
                $byUser[$userKey]['last_submission'] = $rawDate;
            }

            // 3. Submission periods (by YYYY-MM)
            if ($date) {
                $monthKey = $date->format('Y-m');
                if (! isset($byMonth[$monthKey])) {
                    $byMonth[$monthKey] = [
                        'month_key' => $monthKey,
                        'month_label' => $date->format('M Y'),
                        'season_name' => $season['seasonName'],
                        'season_type' => $season['seasonType'],
                        'submissions' => 0,
                        'submitters' => [],
                        'districts' => [],
                        'critical_reports' => 0,
                    ];
                }
                $byMonth[$monthKey]['submissions']++;
                $byMonth[$monthKey]['submitters'][$userKey] = true;
                $byMonth[$monthKey]['districts'][$districtName] = true;
                if ($hasCritical) {
                    $byMonth[$monthKey]['critical_reports']++;
                }
            }
        }

        // Finalize district list sorted descending by submissions
        $districtList = collect($byDistrict)
            ->map(function ($row) use ($totalSubmissions) {
                return [
                    'district_id' => $row['district_id'],
                    'district_name' => $row['district_name'],
                    'submissions' => $row['submissions'],
                    'unique_submitters' => count($row['submitters']),
                    'critical_reports' => $row['critical_reports'],
                    'share_percent' => $totalSubmissions > 0 ? round(($row['submissions'] / $totalSubmissions) * 100, 1) : 0.0,
                    'latest_date' => $row['latest_date'] ?: '—',
                ];
            })
            ->sortByDesc(fn ($r) => [$r['submissions'], $r['unique_submitters']])
            ->values()
            ->all();

        // Finalize top submitters ranked descending by submissions
        $submittersList = collect($byUser)
            ->map(function ($row) use ($totalSubmissions) {
                ksort($row['months']);
                ksort($row['seasons']);

                return [
                    'user_id' => $row['user_id'],
                    'collector_id' => $row['collector_id'],
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'image' => $row['image'],
                    'district' => implode(', ', array_keys($row['districts'])),
                    'ai_range' => ! empty($row['ai_ranges']) ? implode(', ', array_keys($row['ai_ranges'])) : '—',
                    'submissions' => $row['submissions'],
                    'critical_reports' => $row['critical_reports'],
                    'share_percent' => $totalSubmissions > 0 ? round(($row['submissions'] / $totalSubmissions) * 100, 1) : 0.0,
                    'active_months' => array_values($row['months']),
                    'seasons' => array_values($row['seasons']),
                    'last_submission' => $row['last_submission'] ?: '—',
                ];
            })
            ->sortByDesc(fn ($r) => [$r['submissions'], $r['last_submission']])
            ->values()
            ->all();

        // Finalize timeline chronologically ascending
        ksort($byMonth);
        $periodList = collect($byMonth)
            ->map(fn ($row) => [
                'month_key' => $row['month_key'],
                'month_label' => $row['month_label'],
                'season_name' => $row['season_name'],
                'season_type' => $row['season_type'],
                'submissions' => $row['submissions'],
                'unique_submitters' => count($row['submitters']),
                'districts_count' => count($row['districts']),
                'critical_reports' => $row['critical_reports'],
            ])
            ->values()
            ->all();

        $top10Districts = array_slice($districtList, 0, 12);
        $top10Submitters = array_slice($submittersList, 0, 10);

        return [
            'totalSubmissions' => $totalSubmissions,
            'uniqueSubmittersCount' => count($submittersList),
            'activeDistrictsCount' => count($districtList),
            'activePeriodsCount' => count($periodList),
            'topSubmitter' => $submittersList[0] ?? null,
            'topDistrict' => $districtList[0] ?? null,
            'byDistrict' => $districtList,
            'topSubmitters' => $submittersList,
            'byPeriod' => $periodList,
            'charts' => [
                'byDistrict' => [
                    'labels' => array_column($top10Districts, 'district_name'),
                    'submissions' => array_column($top10Districts, 'submissions'),
                    'submitters' => array_column($top10Districts, 'unique_submitters'),
                ],
                'topSubmitters' => [
                    'labels' => array_column($top10Submitters, 'name'),
                    'submissions' => array_column($top10Submitters, 'submissions'),
                ],
                'byPeriod' => [
                    'labels' => array_column($periodList, 'month_label'),
                    'submissions' => array_column($periodList, 'submissions'),
                    'submitters' => array_column($periodList, 'unique_submitters'),
                    'seasons' => array_column($periodList, 'season_name'),
                ],
            ],
        ];
    }

    /**
     * Seasonal pest comparison analytics:
     * - Separate Yala seasons comparison (all Yala seasons side-by-side)
     * - Separate Maha seasons comparison (all Maha seasons side-by-side)
     * - Per-pest seasonal progression across every chronological season
     * All averaged damage codes strictly snapped to 0 or 1, 3, 5, 7, 9.
     */
    protected function buildSeasonalPestComparisons(Collection $allSubmissions): array
    {
        $buckets = [];

        foreach ($allSubmissions as $submission) {
            $season = $this->resolveSubmissionSeason($submission);
            $sId = $season['seasonId'];

            if (! isset($buckets[$sId])) {
                $pestInit = [];
                foreach (self::PEST_CATALOG as $meta) {
                    $pestInit[$meta['key']] = [
                        'codes' => [],
                        'maxCode' => 0,
                        'criticalCount' => 0,
                        'totalCount' => 0,
                    ];
                }

                $buckets[$sId] = [
                    'season_id' => $sId,
                    'season_name' => $season['seasonName'],
                    'season_type' => $season['seasonType'],
                    'submissions' => 0,
                    'submitters' => [],
                    'districts' => [],
                    'pests' => $pestInit,
                ];
            }

            $buckets[$sId]['submissions']++;
            $userKey = (string) ($submission->user_id ?: ('c_' . $submission->collector_id));
            $buckets[$sId]['submitters'][$userKey] = true;
            if ($submission->collector?->district) {
                $buckets[$sId]['districts'][$submission->collector->district] = true;
            }

            foreach ($submission->pestDataCollect as $row) {
                $name = (string) $row->pest_name;
                if (! isset(self::PEST_CATALOG[$name])) {
                    continue;
                }
                $key = self::PEST_CATALOG[$name]['key'];
                $code = (int) $row->code;
                $buckets[$sId]['pests'][$key]['codes'][] = $code;
                $buckets[$sId]['pests'][$key]['maxCode'] = max($buckets[$sId]['pests'][$key]['maxCode'], $code);
                $buckets[$sId]['pests'][$key]['totalCount'] += (int) $row->total;
                if ($code >= 7) {
                    $buckets[$sId]['pests'][$key]['criticalCount']++;
                }
            }
        }

        // Chronological order by season_id (e.g., 20242024 < 20242025 < 20262026 < 20262027)
        ksort($buckets);

        $allSeasons = [];
        $yalaSeasons = [];
        $mahaSeasons = [];

        foreach ($buckets as $bucket) {
            $pestsSummary = [];
            $worstCode = 0;
            $worstPest = 'None';

            foreach (self::PEST_CATALOG as $meta) {
                $key = $meta['key'];
                $p = $bucket['pests'][$key];
                $rawAvg = ! empty($p['codes']) ? array_sum($p['codes']) / count($p['codes']) : 0.0;
                $avgCode = $this->riskCalculator->snapAverageCode($rawAvg);

                $pestsSummary[$key] = [
                    'label' => $meta['label'],
                    'color' => $meta['color'],
                    'avgCode' => $avgCode,
                    'maxCode' => $p['maxCode'],
                    'criticalCount' => $p['criticalCount'],
                    'totalCount' => $p['totalCount'],
                    'readings' => count($p['codes']),
                ];

                if ($avgCode > $worstCode) {
                    $worstCode = $avgCode;
                    $worstPest = $meta['label'];
                }
            }

            $entry = [
                'season_id' => $bucket['season_id'],
                'season_name' => $bucket['season_name'],
                'season_type' => $bucket['season_type'],
                'submissions' => $bucket['submissions'],
                'contributors' => count($bucket['submitters']),
                'districts' => count($bucket['districts']),
                'worst_code' => $worstCode,
                'worst_pest' => $worstPest,
                'pests' => $pestsSummary,
            ];

            $allSeasons[] = $entry;
            if ($entry['season_type'] === 'Yala') {
                $yalaSeasons[] = $entry;
            } else {
                $mahaSeasons[] = $entry;
            }
        }

        $pestLabels = array_values(array_map(fn ($m) => $m['label'], self::PEST_CATALOG));
        $pestKeys = array_values(array_map(fn ($m) => $m['key'], self::PEST_CATALOG));
        $seasonPalette = ['#176B50', '#3478A5', '#B87922', '#172B3A', '#C34D4D', '#25845A'];

        $buildSeasonGroupDatasets = static function (array $seasons) use ($pestKeys, $seasonPalette): array {
            $datasets = [];
            foreach (array_values($seasons) as $idx => $season) {
                $datasets[] = [
                    'label' => $season['season_name'],
                    'data' => array_map(fn ($k) => $season['pests'][$k]['avgCode'] ?? 0, $pestKeys),
                    'backgroundColor' => $seasonPalette[$idx % count($seasonPalette)],
                ];
            }

            return $datasets;
        };

        $byPestSeries = [];
        foreach (self::PEST_CATALOG as $meta) {
            $key = $meta['key'];
            $byPestSeries[$key] = [
                'label' => $meta['label'],
                'color' => $meta['color'],
                'avgCodes' => array_map(fn ($s) => $s['pests'][$key]['avgCode'] ?? 0, $allSeasons),
                'maxCodes' => array_map(fn ($s) => $s['pests'][$key]['maxCode'] ?? 0, $allSeasons),
                'criticalCounts' => array_map(fn ($s) => $s['pests'][$key]['criticalCount'] ?? 0, $allSeasons),
                'totalCounts' => array_map(fn ($s) => $s['pests'][$key]['totalCount'] ?? 0, $allSeasons),
            ];
        }

        return [
            'allSeasons' => $allSeasons,
            'yalaSeasons' => $yalaSeasons,
            'mahaSeasons' => $mahaSeasons,
            'charts' => [
                'yala' => [
                    'labels' => $pestLabels,
                    'datasets' => $buildSeasonGroupDatasets($yalaSeasons),
                ],
                'maha' => [
                    'labels' => $pestLabels,
                    'datasets' => $buildSeasonGroupDatasets($mahaSeasons),
                ],
                'byPest' => [
                    'seasonLabels' => array_column($allSeasons, 'season_name'),
                    'seasonTypes' => array_column($allSeasons, 'season_type'),
                    'series' => $byPestSeries,
                ],
            ],
        ];
    }

    /**
     * Separate "Other Info" field observations feed (e.g., Black Bug, Weedy Rice, unusual damage notes).
     */
    protected function buildOtherInfoFeed(Collection $allSubmissions): array
    {
        $items = [];
        $yalaCount = 0;
        $mahaCount = 0;
        $districtsSet = [];

        foreach ($allSubmissions as $submission) {
            $note = trim((string) ($submission->otherinfo ?? ''));
            if ($note === '') {
                continue;
            }

            $season = $this->resolveSubmissionSeason($submission);
            if ($season['seasonType'] === 'Yala') {
                $yalaCount++;
            } else {
                $mahaCount++;
            }

            $districtName = $submission->collector?->getDistrict?->name ?? 'Unassigned';
            $districtsSet[$districtName] = true;

            $peakCode = 0;
            $peakPest = 'None';
            foreach ($submission->pestDataCollect as $row) {
                $name = (string) $row->pest_name;
                if (! isset(self::PEST_CATALOG[$name])) {
                    continue;
                }
                $code = (int) $row->code;
                if ($code > $peakCode) {
                    $peakCode = $code;
                    $peakPest = self::PEST_CATALOG[$name]['label'];
                }
            }

            $items[] = [
                'submission_id' => $submission->id,
                'date' => $submission->c_date ?: optional($submission->created_at)->toDateString(),
                'season_id' => $season['seasonId'],
                'season_name' => $season['seasonName'],
                'season_type' => $season['seasonType'],
                'district' => $districtName,
                'ai_range' => $submission->collector?->getAiRange?->name ?? '—',
                'collector' => $submission->user?->name ?? 'Field Collector',
                'rice_variety' => $submission->collector?->rice_variety ?: '—',
                'otherinfo' => $note,
                'peak_code' => $peakCode,
                'peak_pest' => $peakPest,
            ];
        }

        return [
            'total' => count($items),
            'yalaCount' => $yalaCount,
            'mahaCount' => $mahaCount,
            'districtsCount' => count($districtsSet),
            'items' => $items,
        ];
    }
}
