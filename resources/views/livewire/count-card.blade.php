<x-ui.card padding="p-4"
    class="relative group border-l-4 overflow-hidden hover:-translate-y-0.5
           {{ str_replace('from-', 'border-', explode(' ', $color)[0]) }}">
    {{-- Subtle background accent --}}
    <div
        class="absolute right-0 top-0 w-20 h-20
               bg-gradient-to-br {{ $color }}
               opacity-[0.08] rounded-bl-full
               -mr-4 -mt-4
               transition-transform duration-300
               group-hover:scale-125">
    </div>

    <div class="relative z-10 flex items-center justify-between gap-3" wire:key="{{ $cardName }}">
        <div class="min-w-0 flex-1">
            <p
                class="text-[11px] font-semibold uppercase tracking-wider
                       text-slate-500 dark:text-slate-400
                       truncate">
                {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', $cardName) }}
            </p>

            <h3
                class="mt-1.5 text-2xl sm:text-3xl
                       font-extrabold leading-none tracking-tight tabular-nums
                       text-slate-900 dark:text-white">
                {{ number_format((int) $userCount) }}
            </h3>
        </div>

        <div
            class="shrink-0 w-10 h-10 sm:w-11 sm:h-11
                   rounded-xl flex items-center justify-center
                   bg-gradient-to-br {{ $color }}
                   text-white shadow-sm
                   group-hover:shadow-md group-hover:scale-105
                   transition-all duration-300">
            <i class="{{ $iconName }} text-sm sm:text-base"></i>
        </div>
    </div>
</x-ui.card>
