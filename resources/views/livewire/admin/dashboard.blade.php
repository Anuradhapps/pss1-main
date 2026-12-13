@section('title', 'Dashboard')

<div class="space-y-6">

    {{-- Header --}}
    <x-headings.basic_heading
        title="Surveillance Overview"
        description="National Plant Protection Service — Real-time Rice Pest Intelligence"
        icon="shield-check" />

    {{-- Programme Objectives Brief --}}
    <div class="rounded-ds-lg border border-line border-l-4 border-l-primary bg-surface shadow-ds-xs">
        <div class="p-5 sm:p-6">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-ink flex items-center gap-2">
                <x-icon name="target" size="sm" class="text-primary" />
                <span>Pest Surveillance Programme Objectives</span>
            </h2>

            <div class="grid md:grid-cols-2 gap-4 mt-3.5">
                <div class="flex items-start gap-3">
                    <span class="w-6 h-6 shrink-0 rounded-ds-sm bg-primary-light text-primary text-xs font-semibold flex items-center justify-center mt-0.5">
                        1
                    </span>
                    <p class="text-ink-secondary leading-relaxed text-sm">
                        Enables the National Plant Protection Service to efficiently gather field data via a
                        mobile-friendly web application focused on pest surveillance.
                    </p>
                </div>

                <div class="flex items-start gap-3">
                    <span class="w-6 h-6 shrink-0 rounded-ds-sm bg-primary-light text-primary text-xs font-semibold flex items-center justify-center mt-0.5">
                        2
                    </span>
                    <p class="text-ink-secondary leading-relaxed text-sm">
                        Records pest density and damage intensity weekly throughout the cropping season across
                        selected locations.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Executive KPI Count Cards (4-Column Grid) --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <livewire:count-card :cardName="'Users'" :iconName="'users'" :color="'primary'" />
        <livewire:count-card :cardName="'Collectors'" :iconName="'user-check'" :color="'primary'" />
        <livewire:count-card :cardName="'Provinces'" :iconName="'map'" :color="'info'" />
        <livewire:count-card :cardName="'Districts'" :iconName="'map-pin'" :color="'primary'" />
        <livewire:count-card :cardName="'ASC'" :iconName="'building-2'" :color="'secondary'" />
        <livewire:count-card :cardName="'AiRanges'" :iconName="'compass'" :color="'success'" />
        <livewire:count-card :cardName="'Pests'" :iconName="'bug'" :color="'warning'" />
        <livewire:count-card :cardName="'ConductedPrograms'" :iconName="'graduation-cap'" :color="'info'" />
    </div>

    @php
        $pestMeta = [
            'thrips' => ['label' => 'Thrips'],
            'gallMidge' => ['label' => 'Gall Midge'],
            'leaffolder' => ['label' => 'Leaffolder'],
            'yellowStemBorer' => ['label' => 'Stem Borer'],
            'bphWbph' => ['label' => 'BPH / WBPH'],
            'paddyBug' => ['label' => 'Paddy Bug'],
        ];

        $riskLevel = function ($code) {
            return match (true) {
                $code >= 7 => [
                    'badge' => 'bg-danger-light text-danger ring-danger/25 font-bold',
                    'dot' => 'bg-danger',
                    'label' => 'Critical',
                ],
                $code >= 5 => [
                    'badge' => 'bg-warning-light text-warning ring-warning/25 font-bold',
                    'dot' => 'bg-warning',
                    'label' => 'Threshold',
                ],
                $code >= 1 => [
                    'badge' => 'bg-primary-light text-primary ring-primary/20 font-semibold',
                    'dot' => 'bg-primary',
                    'label' => 'Low',
                ],
                default => [
                    'badge' => 'bg-subtle text-ink-muted ring-line font-medium',
                    'dot' => 'bg-ink-muted',
                    'label' => 'None',
                ],
            };
        };
    @endphp

    {{-- 7-Day District Pest Risk Summary --}}
    <div class="rounded-ds-lg border border-line bg-surface shadow-ds-xs overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-6 py-4 border-b border-line bg-surface">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 shrink-0 rounded-ds-md bg-warning-light text-warning flex items-center justify-center">
                    <x-icon name="calendar" size="sm" />
                </div>
                <div class="min-w-0">
                    <h2 class="text-base font-semibold text-ink leading-tight truncate">
                        Pest Risk Summary by District
                    </h2>
                    <p class="text-xs text-ink-secondary mt-0.5">
                        Last 7 days · averaged risk codes (0–9 scale)
                    </p>
                </div>
            </div>

            @if (!empty($districtSummaries))
                <div class="flex flex-wrap items-center gap-4 shrink-0">
                    @foreach ([7 => 'Critical (7–9)', 5 => 'Threshold (5)', 1 => 'Low (1–3)', 0 => 'None (0)'] as $code => $label)
                        @php $lvl = $riskLevel($code); @endphp
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-ink-secondary">
                            <span class="w-2 h-2 rounded-full {{ $lvl['dot'] }}"></span>
                            {{ $label }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        @if (empty($districtSummaries))
            <div class="p-6">
                <x-data.empty-state
                    icon="folder-open"
                    title="No Recent Data"
                    description="No pest surveillance records were uploaded in the past 7 days." />
            </div>
        @else
            {{-- Desktop / Tablet Matrix --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="ds-table">
                    <thead>
                        <tr>
                            <th scope="col" class="sticky left-0 z-10 bg-subtle">District</th>
                            @foreach ($pestMeta as $meta)
                                <th scope="col" class="text-center min-w-[100px]">
                                    {{ $meta['label'] }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($districtSummaries as $district => $pests)
                            <tr>
                                <td class="sticky left-0 z-10 bg-surface font-semibold text-ink whitespace-nowrap">
                                    <span class="inline-flex items-center gap-2">
                                        <x-icon name="map-pin" size="xs" class="text-primary" />
                                        {{ $district }}
                                    </span>
                                </td>
                                @foreach ($pestMeta as $pestKey => $meta)
                                    @php
                                        $code = $pests[$pestKey] ?? 0;
                                        $lvl = $riskLevel($code);
                                    @endphp
                                    <td class="text-center">
                                        <span title="{{ $meta['label'] }}: {{ $lvl['label'] }} risk (code {{ $code }})"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-ds-sm text-sm tabular-nums ring-1 ring-inset {{ $lvl['badge'] }}">
                                            {{ $code }}
                                        </span>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Accordion --}}
            <div class="md:hidden divide-y divide-line">
                @foreach ($districtSummaries as $district => $pests)
                    @php
                        $worstCode = max(array_map(fn ($k) => $pests[$k] ?? 0, array_keys($pestMeta)));
                        $worstLvl = $riskLevel($worstCode);
                    @endphp
                    <details class="group">
                        <summary class="list-none flex items-center justify-between gap-2 px-4 py-3 cursor-pointer select-none active:bg-subtle">
                            <div class="flex items-center gap-2 min-w-0">
                                <x-icon name="map-pin" size="sm" class="text-primary shrink-0" />
                                <span class="font-semibold text-ink text-sm truncate">{{ $district }}</span>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-0.5 rounded-full ring-1 ring-inset {{ $worstLvl['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $worstLvl['dot'] }}"></span>
                                    {{ $worstCode > 0 ? $worstLvl['label'] : 'No risk' }}
                                </span>
                                <x-icon name="chevron-down" size="sm" class="text-ink-muted transition-transform duration-150 group-open:rotate-180" />
                            </div>
                        </summary>

                        <div class="px-4 pb-4 pt-1 bg-canvas">
                            <div class="grid grid-cols-2 gap-2">
                                @foreach ($pestMeta as $pestKey => $meta)
                                    @php
                                        $code = $pests[$pestKey] ?? 0;
                                        $lvl = $riskLevel($code);
                                    @endphp
                                    <div class="flex items-center justify-between gap-2 rounded-ds-md bg-surface border border-line px-3 py-2">
                                        <span class="text-xs font-medium text-ink truncate">{{ $meta['label'] }}</span>
                                        <span class="inline-flex items-center justify-center w-7 h-7 shrink-0 rounded-ds-sm text-xs tabular-nums ring-1 ring-inset {{ $lvl['badge'] }}">
                                            {{ $code }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </details>
                @endforeach
            </div>
        @endif
    </div>
</div>
