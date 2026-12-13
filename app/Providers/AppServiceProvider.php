<?php

namespace App\Providers;

use App\Listeners\EmailLogger;
use App\Models\Notification;
use App\Models\Setting;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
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

        View::composer('layouts.app.navigation', function ($view) {
            $request = request();
            if (! $request->attributes->has('npss_unread_notifications_count')) {
                $userId = Auth::id();
                $count = ($userId && Schema::hasTable('notifications'))
                    ? Notification::forUser((string) $userId)->unread()->count()
                    : 0;
                $request->attributes->set('npss_unread_notifications_count', $count);
            }

            $view->with('unreadNotificationsCount', $request->attributes->get('npss_unread_notifications_count', 0));
        });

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

                Cache::put('setting_keys', json_encode($keys), 600);
            }
        } catch (\Throwable $e) {
            // Skip settings hydration when database/cache is unavailable (e.g., CLI bootstrap)
        }
    }
}
