<div
    x-data="{
        show: false,
        message: '',
        type: 'success',
        init() {
            window.addEventListener('notify', event => {
                this.message = event.detail.message;
                this.type = event.detail.type || 'success';
                this.show = true;
                setTimeout(() => this.show = false, 3500);
            });

            @if(session()->has('success'))
                this.message = @js(session('success'));
                this.type = 'success';
                this.show = true;
                setTimeout(() => this.show = false, 3500);
            @elseif(session()->has('error'))
                this.message = @js(session('error'));
                this.type = 'error';
                this.show = true;
                setTimeout(() => this.show = false, 4000);
            @endif
        }
    }"
    x-show="show"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    style="display: none;"
    class="fixed bottom-5 right-5 z-[70] flex w-full max-w-sm flex-col gap-3">
    <div
        :class="{
            'bg-success-light text-success border-success/25': type === 'success',
            'bg-danger-light text-danger border-danger/25': type === 'error',
            'bg-info-light text-info border-info/25': type === 'info'
        }"
        class="flex items-center w-full gap-3 rounded-ds-lg border px-4 py-3.5 shadow-ds-md">
        <div class="flex-shrink-0">
            <span x-show="type === 'success'"><x-icon name="check-circle-2" size="md" /></span>
            <span x-show="type === 'error'" style="display: none;"><x-icon name="alert-circle" size="md" /></span>
            <span x-show="type === 'info'" style="display: none;"><x-icon name="info" size="md" /></span>
        </div>

        <p class="flex-1 text-sm font-medium text-ink" x-text="message"></p>

        <button type="button" @click="show = false" aria-label="Dismiss notification"
            class="flex-shrink-0 inline-flex rounded-ds-sm p-1 text-ink-muted hover:text-ink hover:bg-surface/60 transition-colors">
            <x-icon name="x" size="sm" />
        </button>
    </div>
</div>
