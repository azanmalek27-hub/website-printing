<?php

namespace App\Providers;

use App\Models\MediaAsset;
use App\Models\MediaTag;
use App\Models\MediaCollection;
use App\Models\PageStatus;
use App\Policies\MediaAssetPolicy;
use App\Policies\MediaTagPolicy;
use App\Policies\MediaCollectionPolicy;
use App\Policies\PagePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        MediaAsset::class => MediaAssetPolicy::class,
        MediaTag::class => MediaTagPolicy::class,
        MediaCollection::class => MediaCollectionPolicy::class,
        PageStatus::class => PagePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}