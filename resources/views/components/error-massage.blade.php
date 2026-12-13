@if (session('error'))
    <div id="error-message"
        class="flex items-start sm:items-center p-4 mb-5 gap-3 text-danger border border-danger/25 rounded-ds-md bg-danger-light shadow-ds-xs transition-all duration-300"
        role="alert">
        <x-icon name="alert-circle" size="md" class="shrink-0 mt-0.5 sm:mt-0" />
        <div class="font-medium text-sm leading-snug">{{ session('error') }}</div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const errorMessage = document.getElementById('error-message');
            if (errorMessage) {
                setTimeout(() => {
                    errorMessage.style.opacity = '0';
                    errorMessage.style.transform = 'translateY(-8px)';
                    setTimeout(() => errorMessage.remove(), 300);
                }, 6000);
            }
        });
    </script>
@endif
