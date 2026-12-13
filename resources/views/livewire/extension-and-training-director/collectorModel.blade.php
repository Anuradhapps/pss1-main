@if ($showModal && $selectedCollector)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-80"
        wire:key="modal-{{ $selectedCollector->id }}">

        <div
            class="relative w-full max-w-md sm:max-w-2xl mx-2 p-4 sm:p-6 bg-surface text-ink border border-line overflow-y-auto max-h-[90vh] sm:max-h-screen">

            {{-- Close Button --}}
            <button wire:click="closeModal"
                class="absolute top-2 right-2 text-ink-secondary hover:text-red-500 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:h-6 sm:w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            {{-- Header --}}
            <h2
                class="text-xl sm:text-2xl font-bold text-center text-green-400 mb-4 sm:mb-6 border-b border-line pb-2 tracking-wide uppercase select-none">
                Collector Details
            </h2>

            {{-- Collector Info --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 text-sm mb-4 sm:mb-6">
                <div><span class="text-ink-secondary">Name:</span> {{ $selectedCollector->user->name ?? 'N/A' }}</div>
                <div><span class="text-ink-secondary">Email:</span> {{ $selectedCollector->user->email ?? 'N/A' }}</div>
                <div><span class="text-ink-secondary">AI Range:</span> {{ $selectedCollector->getAiRange->name ?? 'N/A' }}
                </div>
                <div><span class="text-ink-secondary">Season:</span> {{ $selectedCollector->riceSeason->name ?? 'N/A' }}
                </div>
                <div><span class="text-ink-secondary">Phone:</span> {{ $selectedCollector->phone_no ?? 'N/A' }}</div>
                <div><span class="text-ink-secondary">Total Entries:</span>
                    {{ $selectedCollector->commonDataCollect->count() }}</div>
            </div>

            {{-- Data Timeline --}}
            <div class="text-sm">
                @if ($selectedCollector->commonDataCollect->isEmpty())
                    <div class="flex items-center gap-2 rounded-ds-md bg-danger-light border border-danger/25 text-danger px-3.5 py-2.5">
                        <x-icon name="alert-circle" size="sm" />
                        <span>No data submitted for this season.</span>
                    </div>
                @else
                    <h3 class="flex items-center gap-2 text-base font-semibold text-ink mb-3 border-b border-line pb-2">
                        <x-icon name="calendar" size="sm" class="text-primary" />
                        <span>Data Collection Timeline</span>
                    </h3>
                    <ul class="space-y-2">
                        @foreach ($selectedCollector->commonDataCollect as $entry)
                            <li class="bg-subtle border border-line rounded-ds-md px-3 py-2.5 flex items-start gap-2.5">
                                <span class="text-primary font-semibold">{{ $loop->iteration }}.</span>
                                <div class="flex flex-col sm:flex-row justify-between gap-2 w-full">
                                    <p class="m-0 text-ink"><span class="text-ink-secondary">Field Date:</span>
                                        {{ $entry->c_date }}</p>
                                    <p class="m-0 text-ink"><span class="text-ink-secondary">Submitted:</span>
                                        {{ \Carbon\Carbon::parse($entry->created_at)->format('Y-m-d H:i') }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Footer Close Button --}}
            <div class="mt-6 text-right">
                <x-ui.button variant="outline" wire:click="closeModal">
                    <x-icon name="x" size="sm" />
                    <span>Close</span>
                </x-ui.button>
            </div>
        </div>
    </div>
@endif
