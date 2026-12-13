<!-- GPS Location Refresh Section -->
<div
    class="flex flex-col items-start gap-3 p-4 mb-6 text-ink bg-info-light border border-info/25 border-l-4 border-l-info rounded-ds-md shadow-ds-xs sm:flex-row sm:items-center">
    <button type="button" id="fill-location"
        class="inline-flex items-center gap-2 h-10 px-4 text-sm font-medium text-ink-inverse transition-colors duration-150 bg-primary rounded-ds-md hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/40 shrink-0">
        <span id="refresh-icon"><x-icon name="refresh-cw" size="sm" /></span>
        <span id="refresh-text">Refresh Location</span>
    </button>
    <p class="text-[13px] text-ink-secondary">Click 'Refresh Location' to auto-fill your current GPS coordinates. You may
        enter them manually if needed.</p>
</div>

<!-- Latitude and Longitude Input Fields -->
@if (isset($collector))
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-form.input name="gps_lati" id="gps_lati" label="GPS Latitude:">
            {{ old('gps_lati', $collector->gps_lati) }}
        </x-form.input>
        <x-form.input name="gps_long" id="gps_long" label="GPS Longitude:">
            {{ old('gps_long', $collector->gps_long) }}
        </x-form.input>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-form.input name="gps_lati" id="gps_lati" label="GPS Latitude:">
            {{ old('gps_lati') }}
        </x-form.input>
        <x-form.input name="gps_long" id="gps_long" label="GPS Longitude:">
            {{ old('gps_long') }}
        </x-form.input>
    </div>
@endif

<!-- GPS Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const button = document.getElementById('fill-location');
        const icon = document.getElementById('refresh-icon');
        const text = document.getElementById('refresh-text');

        button.addEventListener('click', function() {
            icon.classList.add('animate-spin');
            text.textContent = 'Locating...';
            button.disabled = true;

            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                resetButton();
                return;
            }

            // Timeout if it takes too long
            const timeout = setTimeout(() => {
                alert('GPS request timed out. Please enter location manually.');
                resetButton();
            }, 10000);

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    clearTimeout(timeout);

                    const latitude = position.coords.latitude.toFixed(6);
                    const longitude = position.coords.longitude.toFixed(6);

                    document.getElementById('gps_lati').value = latitude;
                    document.getElementById('gps_long').value = longitude;

                    resetButton('Location Set');
                },
                function(error) {
                    clearTimeout(timeout);
                    console.error('Location Error:', error.message);
                    alert('Unable to retrieve your location. Please enter manually.');
                    resetButton();
                }
            );

            function resetButton(status = 'Refresh Location') {
                icon.classList.remove('animate-spin');
                text.textContent = status;
                button.disabled = false;

                // Reset back to original text after 3 seconds
                if (status !== 'Refresh Location') {
                    setTimeout(() => text.textContent = 'Refresh Location', 3000);
                }
            }
        });
    });
</script>
