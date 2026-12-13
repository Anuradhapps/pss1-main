@php
    $cards = [
        [
            'title' => 'Combined Seasons',
            'subtitle' => 'Multi-season trend view',
            'icon' => 'layers',
            'tone' => 'bg-primary-light text-primary',
            'route' => route('pest-both-season-combined'),
        ],
        [
            'title' => 'Season Comparison',
            'subtitle' => 'Yala vs Maha analysis',
            'icon' => 'scale',
            'tone' => 'bg-info-light text-info',
            'route' => route('pest-season-comparison'),
        ],
        [
            'title' => 'Weather Matrix',
            'subtitle' => 'Rainfall & temperature impact',
            'icon' => 'cloud-rain',
            'tone' => 'bg-warning-light text-warning',
            'route' => route('pest-rain-comparison'),
        ],
        [
            'title' => 'Rice Variety Data',
            'subtitle' => 'Susceptibility by variety',
            'icon' => 'sprout',
            'tone' => 'bg-success-light text-success',
            'route' => route('pest-rice-variety-comparison'),
        ],
    ];
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach ($cards as $card)
        <a href="{{ $card['route'] }}"
            class="group flex items-center gap-3.5 p-4 bg-surface border border-line rounded-ds-lg shadow-ds-xs transition-all duration-150 hover:border-primary/40 hover:shadow-ds-sm">
            <div class="flex items-center justify-center w-10 h-10 rounded-ds-md shrink-0 {{ $card['tone'] }}">
                <x-icon :name="$card['icon']" size="md" />
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-sm font-semibold text-ink group-hover:text-primary transition-colors truncate">
                    {{ $card['title'] }}
                </h3>
                <p class="text-xs text-ink-secondary truncate mt-0.5">{{ $card['subtitle'] }}</p>
            </div>
            <x-icon name="chevron-right" size="sm" class="text-ink-muted group-hover:text-primary transition-colors shrink-0" />
        </a>
    @endforeach
</div>
