@if (session('success'))
    <div id="success-message"
        class="flex items-start sm:items-center p-4 mb-5 gap-3 text-success border border-success/25 rounded-ds-md bg-success-light shadow-ds-xs transition-all duration-300"
        role="alert">
        <x-icon name="check-circle-2" size="md" class="shrink-0 mt-0.5 sm:mt-0" />
        <div class="font-medium text-sm leading-snug">{{ session('success') }}</div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const successMessage = document.getElementById('success-message');
            if (successMessage) {
                setTimeout(() => {
                    successMessage.style.opacity = '0';
                    successMessage.style.transform = 'translateY(-8px)';
                    setTimeout(() => successMessage.remove(), 300);
                }, 5000);
            }
        });
    </script>
@endif
