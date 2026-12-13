<div class="w-full bg-surface border border-line rounded-ds-lg shadow-ds-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-ink">
            <thead class="text-xs font-semibold uppercase tracking-wider border-b border-line bg-subtle text-ink-secondary">
                <tr>
                    {{ $header }}
                </tr>
            </thead>
            <tbody class="divide-y divide-line bg-surface">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if (isset($footer) && $footer->isNotEmpty())
        <div class="px-6 py-3.5 border-t border-line bg-subtle flex items-center justify-between text-xs text-ink-secondary">
            {{ $footer }}
        </div>
    @endif
</div>
