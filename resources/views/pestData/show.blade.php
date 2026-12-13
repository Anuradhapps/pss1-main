<x-app-layout>
    @section('title', 'Pest Data Details')
    <div class="space-y-5">
        <!-- Header -->
        <x-headings.top-heading title="Pest Data Overview" subtitle="Detailed weekly field observation record" icon="fas fa-file-lines"
            buttonText="Back" :buttonAction="is_admin()
                ? route('admin.collector.pest.view', $commonData->collector_id)
                : route('pestdata.view', $commonData->collector_id)" buttonIcon="fas fa-arrow-left" buttonColor="gray" />

        <!-- Meta Information Cards -->
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
            @php
                $items = [
                    [
                        'label' => 'Recorded At',
                        'value' => $commonData->created_at?->format('Y-m-d H:i') ?? $commonData->created_at,
                        'icon' => 'clock',
                        'bgClass' => 'bg-subtle',
                        'textClass' => 'text-ink-secondary',
                    ],
                    [
                        'label' => 'Collected Date',
                        'value' => $commonData->c_date,
                        'icon' => 'calendar',
                        'bgClass' => 'bg-info-light',
                        'textClass' => 'text-info',
                    ],
                    [
                        'label' => 'Temperature',
                        'value' => $commonData->temperature . ' °C',
                        'icon' => 'thermometer',
                        'bgClass' => 'bg-warning-light',
                        'textClass' => 'text-warning',
                    ],
                    [
                        'label' => 'Rainy Days',
                        'value' => $commonData->numbrer_r_day,
                        'icon' => 'cloud-rain',
                        'bgClass' => 'bg-info-light',
                        'textClass' => 'text-info',
                    ],
                    [
                        'label' => 'Growth Stage Code',
                        'value' => $commonData->growth_s_c,
                        'icon' => 'sprout',
                        'bgClass' => 'bg-primary-light',
                        'textClass' => 'text-primary',
                    ],
                ];
            @endphp

            @foreach ($items as $item)
                <div class="bg-surface rounded-ds-lg p-4 border border-line shadow-ds-xs flex items-center gap-3">
                    <div class="w-10 h-10 rounded-ds-md {{ $item['bgClass'] }} {{ $item['textClass'] }} flex items-center justify-center flex-shrink-0">
                        <x-icon :name="$item['icon']" size="md" />
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-ink-secondary truncate">{{ $item['label'] }}</p>
                        <p class="text-sm font-bold text-ink tabular-nums truncate mt-0.5">{{ $item['value'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pest Table Card -->
        <div
            class="bg-surface border border-line shadow-sm rounded-xl overflow-hidden">
            <div class="p-5 border-b border-line bg-subtle">
                <h3 class="text-lg font-bold text-ink flex items-center gap-2">
                    <x-icon name="bug" size="sm" class="text-amber-500" /> Pest Observations
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead
                        class="text-xs text-ink-secondary uppercase bg-subtle border-b border-line">
                        <tr>
                            <th class="px-6 py-4 font-bold">Pest Name</th>
                            @for ($i = 1; $i <= 10; $i++)
                                <th class="hidden px-2 py-4 text-center sm:table-cell">SP-{{ $i }}</th>
                            @endfor
                            <th class="px-6 py-4 text-center font-bold">Total</th>
                            <th class="px-6 py-4 text-center font-bold">Severity Code</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($pestsData as $pestData)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                <td class="px-6 py-4 font-medium text-ink">
                                    {{ str_replace('_', ' ', $pestData->pest_name) }}</td>
                                @for ($i = 1; $i <= 10; $i++)
                                    <td
                                        class="hidden px-2 py-4 text-center text-ink-secondary sm:table-cell">
                                        {{ $pestData->pest_name == 'Thrips' ? '-' : $pestData->{'location_' . $i} }}
                                    </td>
                                @endfor
                                <td class="px-6 py-4 text-center font-bold text-ink">
                                    {{ $pestData->pest_name == 'Thrips' ? '-' : $pestData->total }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $colorClass = match ($pestData->code) {
                                            0
                                                => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400',
                                            1 => 'bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-400',
                                            3
                                                => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/20 dark:text-yellow-400',
                                            5
                                                => 'bg-orange-100 text-orange-800 dark:bg-orange-500/20 dark:text-orange-400',
                                            7 => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400',
                                            9 => 'bg-rose-100 text-rose-800 dark:bg-rose-500/20 dark:text-rose-400',
                                            default
                                                => 'bg-slate-100 text-slate-800 dark:bg-slate-500/20 dark:text-slate-400',
                                        };
                                    @endphp
                                    <span
                                        class="inline-flex items-center justify-center px-3 py-1 text-xs font-bold rounded-full {{ $colorClass }}">
                                        {{ $pestData->code }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Other Info Card -->
        @if ($commonData->otherinfo)
            <div
                class="bg-primary-light dark:bg-primary border border-indigo-100 dark:border-primary/30 rounded-xl p-5 shadow-sm">
                <h3 class="text-lg font-bold text-indigo-900 dark:text-primary flex items-center gap-2 mb-3">
                    <x-icon name="clipboard-list" size="sm" /> Other Information
                </h3>
                <p class="text-primary dark:text-primary whitespace-pre-line">{{ $commonData->otherinfo }}</p>
            </div>
        @endif
    </div>
</x-app-layout>
