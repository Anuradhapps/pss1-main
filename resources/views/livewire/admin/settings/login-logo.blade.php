<x-form wire:submit.prevent="update" method="put" class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                        <label for="loginLogo" class="cursor-pointer font-medium text-primary hover:underline">
                            Upload a file
                            <input wire:model="loginLogo" id="loginLogo" name="loginLogo" type="file" class="sr-only">
                        </label>
                    </div>
                    <p class="text-xs text-ink-muted">PNG, JPG, or GIF (Max 2MB)</p>
                </div>
            </div>

            <div class="mt-4 rounded-ds-md border border-line bg-subtle p-4 text-center">
                @if ($loginLogo)
                    <p class="mb-2 text-xs font-medium text-ink-secondary">Preview</p>
                    <img src="{{ $loginLogo->temporaryUrl() }}" class="mx-auto max-h-40 rounded-ds-sm">
                @elseif(storage_exists($existingLoginLogo))
                    <img src="{{ storage_url($existingLoginLogo) }}" class="mx-auto max-h-40 rounded-ds-sm">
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
                        <label for="loginLogoDark" class="cursor-pointer font-medium text-primary hover:underline">
                            Upload a file
                            <input wire:model="loginLogoDark" id="loginLogoDark" name="loginLogoDark" type="file" class="sr-only">
                        </label>
                    </div>
                    <p class="text-xs text-ink-muted">PNG, JPG, or GIF (Max 2MB)</p>
                </div>
            </div>

            <div class="mt-4 rounded-ds-md border border-line bg-subtle p-4 text-center">
                @if ($loginLogoDark)
                    <p class="mb-2 text-xs font-medium text-ink-secondary">Preview</p>
                    <img src="{{ $loginLogoDark->temporaryUrl() }}" class="mx-auto max-h-40 rounded-ds-sm">
                @elseif(storage_exists($existingLoginLogoDark))
                    <img src="{{ storage_url($existingLoginLogoDark) }}" class="mx-auto max-h-40 rounded-ds-sm">
                @else
                    <p class="text-sm text-ink-muted">No logo uploaded yet.</p>
                @endif
            </div>
        </div>
    </div>

    <div>
        <x-button>Save Login Logos</x-button>
    </div>
</x-form>

@include('errors.errors')
