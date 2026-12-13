<!-- Errors -->
@include('errors.messages')

<!-- Form -->
<x-form wire:submit.prevent="update" method="put" class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Light Mode Logo -->
        <div class="rounded-ds-lg border border-line bg-surface p-6 shadow-ds-xs">
            <h4 class="mb-4 flex items-center gap-2 text-base font-semibold text-ink">
                <x-icon name="sun" size="md" class="text-warning" />
                <span>Light Mode Logo</span>
            </h4>

            <div class="flex items-center justify-center rounded-ds-md border-2 border-dashed border-line-strong bg-subtle px-6 py-6">
                <div class="text-center space-y-2">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-ds-md bg-surface border border-line text-ink-muted">
                        <x-icon name="download" size="lg" />
                    </div>
                    <div class="text-sm text-ink-secondary">
                        <label for="applicationLogo" class="cursor-pointer font-medium text-primary hover:underline">
                            Upload a file
                            <input wire:model="applicationLogo" id="applicationLogo" name="applicationLogo"
                                type="file" class="sr-only">
                        </label>
                    </div>
                    <p class="text-xs text-ink-muted">PNG, JPG, or GIF (Max 2MB)</p>
                </div>
            </div>

            <div class="mt-4 rounded-ds-md border border-line bg-subtle p-4 text-center">
                @if ($applicationLogo)
                    <p class="mb-2 text-xs font-medium text-ink-secondary">Preview</p>
                    <img src="{{ $applicationLogo->temporaryUrl() }}" class="mx-auto max-h-40 rounded-ds-sm">
                @elseif(storage_exists($existingApplicationLogo))
                    <img src="{{ storage_url($existingApplicationLogo) }}" class="mx-auto max-h-40 rounded-ds-sm">
                @else
                    <p class="text-sm text-ink-muted">No logo uploaded yet.</p>
                @endif
            </div>
        </div>

        <div class="rounded-ds-lg border border-line bg-surface p-6 shadow-ds-xs">
            <h4 class="mb-4 flex items-center gap-2 text-base font-semibold text-ink">
                <x-icon name="moon" size="md" class="text-info" />
                <span>Dark Mode Logo</span>
            </h4>

            <div class="flex items-center justify-center rounded-ds-md border-2 border-dashed border-line-strong bg-subtle px-6 py-6">
                <div class="text-center space-y-2">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-ds-md bg-surface border border-line text-ink-muted">
                        <x-icon name="download" size="lg" />
                    </div>
                    <div class="text-sm text-ink-secondary">
                        <label for="applicationLogoDark"
                            class="cursor-pointer font-medium text-primary hover:underline">
                            Upload a file
                            <input wire:model="applicationLogoDark" id="applicationLogoDark" name="applicationLogoDark"
                                type="file" class="sr-only">
                        </label>
                    </div>
                    <p class="text-xs text-ink-muted">PNG, JPG, or GIF (Max 2MB)</p>
                </div>
            </div>

            <div class="mt-4 rounded-ds-md border border-line bg-subtle p-4 text-center">
                @if ($applicationLogoDark)
                    <p class="mb-2 text-xs font-medium text-ink-secondary">Preview</p>
                    <img src="{{ $applicationLogoDark->temporaryUrl() }}" class="mx-auto max-h-40 rounded-ds-sm">
                @elseif(storage_exists($existingApplicationLogoDark))
                    <img src="{{ storage_url($existingApplicationLogoDark) }}" class="mx-auto max-h-40 rounded-ds-sm">
                @else
                    <p class="text-sm text-ink-muted">No logo uploaded yet.</p>
                @endif
            </div>
        </div>
    </div>

    <div>
        <x-button class="rounded-md bg-primary px-6 py-2 text-white hover:bg-primary-hover">
            Save Logos
        </x-button>
    </div>

</x-form>
