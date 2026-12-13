<?php

namespace App\Providers;

use App\Listeners\EmailLogger;
use App\Models\Setting;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Routing\UrlGenerator;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        Sanctum::ignoreMigrations();
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(UrlGenerator $url): void
    {
        Schema::defaultStringLength(191);

        if (config('app.env') !== 'local') {
            $url->forceScheme('https');
        }

        Event::listen(
            MessageSending::class,
            EmailLogger::class
        );

        try {
            if (Cache::has('setting_keys')) {
                $keys = json_decode((string) Cache::get('setting_keys'), true);
                if (is_array($keys)) {
                    foreach ($keys as $key) {
                        if ($key === 'app.name') {
                            continue;
                        }
                        config()->set([$key => Cache::get($key)]);
                    }
                }
            } elseif (Schema::hasTable('settings')) {
                $settings = Setting::all();
                $keys = [];

                foreach ($settings as $setting) {
                    $key    = $setting->key;
                    $value  = $setting->value;
                    $keys[] = $key;

                    Cache::forever($key, $value);

                    if ($key !== 'app.name') {
                        config()->set([$key => $value]);
                    }
                }

                if (count($keys) > 0) {
                    Cache::forever('setting_keys', json_encode($keys));
                }
            }
        } catch (\Throwable $e) {
            // Skip settings hydration when database/cache is unavailable (e.g., CLI bootstrap)
        }
    }
}
