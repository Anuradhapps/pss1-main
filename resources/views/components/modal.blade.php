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
    <div x-show="on" class="fixed inset-0 z-40 transition-opacity bg-slate-950/60 backdrop-blur-xs"
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="on = false"
        style="display: none;">
    </div>

    <!-- Modal panel -->
    <div x-show="on" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
        x-transition:enter="transition ease-out duration-200 transform"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150 transform"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-2" style="display: none;">

        <div class="bg-white dark:bg-slate-900 shadow-xl rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 {{ $height }} max-w-full transition-colors duration-200"
            @click.away="on = false">

            <div class="flex flex-col h-full">
                <!-- Header -->
                <header class="flex items-center justify-between px-6 py-4 border-b border-slate-200/80 dark:border-slate-800">
                    <h2 id="modal-title" class="text-base font-bold text-slate-900 dark:text-white tracking-tight">
                        {{ $title }}
                    </h2>
                    <button type="button" @click="on = false" aria-label="Close modal"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <i class="fas fa-times text-sm" aria-hidden="true"></i>
                    </button>
                </header>

                <!-- Content -->
                <main id="modal-desc"
                    class="flex-grow px-6 py-5 overflow-y-auto text-sm text-slate-700 dark:text-slate-300">
                    {{ $content }}
                </main>

                <!-- Footer -->
                <footer
                    class="flex items-center justify-end gap-3 px-6 py-3.5 border-t border-slate-200/80 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/60">
                    {{ $footer }}
                </footer>
            </div>

        </div>
    </div>
</div>
