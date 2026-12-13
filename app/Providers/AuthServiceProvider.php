<?php

namespace App\Providers;

use App\Models\Collector;
use App\Models\CommonDataCollect;
use App\Models\Pest;
use App\Policies\CollectorPolicy;
use App\Policies\CommonDataCollectPolicy;
use App\Policies\PestPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Collector::class => CollectorPolicy::class,
        CommonDataCollect::class => CommonDataCollectPolicy::class,
        Pest::class => PestPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
    }
}
