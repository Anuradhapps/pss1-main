@props([
    'title' => '',
    'content' => '',
    'footer' => '',
    'height' => 'max-h-[85vh] w-full sm:max-w-lg lg:max-w-xl',
])

<div x-data="{ on: false }" x-init="$watch('on', value => document.body.classList.toggle('overflow-hidden', value))" @keydown.escape.window="on = false"
    x-on:close-modal.window="on = false" aria-modal="true" role="dialog" aria-labelledby="modal-title"
    aria-describedby="modal-desc">

    {{ $trigger }}

    <!-- Modal backdrop -->
    <div x-show="on" class="fixed inset-0 z-50 transition-opacity bg-secondary/60 backdrop-blur-xs"
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="on = false"
        style="display: none;">
    </div>

    <!-- Modal panel -->
    <div x-show="on" class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-6"
        x-transition:enter="transition ease-out duration-200 transform"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150 transform"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-2" style="display: none;">

        <div class="bg-surface shadow-ds-md rounded-ds-lg overflow-hidden border border-line {{ $height }} max-w-full"
            @click.away="on = false">

            <div class="flex flex-col h-full">
                <!-- Header -->
                <header class="flex items-center justify-between px-6 py-4 border-b border-line bg-surface">
                    <h2 id="modal-title" class="text-base font-semibold text-ink tracking-tight">
                        {{ $title }}
                    </h2>
                    <button type="button" @click="on = false" aria-label="Close modal"
                        class="p-1.5 rounded-ds-md text-ink-muted hover:text-ink hover:bg-subtle transition-colors">
                        <x-icon name="x" size="sm" />
                    </button>
                </header>

                <!-- Content -->
                <main id="modal-desc"
                    class="flex-grow px-6 py-5 overflow-y-auto text-sm text-ink-secondary">
                    {{ $content }}
                </main>

                <!-- Footer -->
                <footer
                    class="flex items-center justify-end gap-3 px-6 py-3.5 border-t border-line bg-subtle">
                    {{ $footer }}
                </footer>
            </div>

        </div>
    </div>
</div>
