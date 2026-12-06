<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\ProductSubmission;
use App\Models\WorkerTask;
use App\Policies\OrderPolicy;
use App\Policies\ProductSubmissionPolicy;
use App\Policies\WorkerTaskPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Order::class => OrderPolicy::class,
        ProductSubmission::class => ProductSubmissionPolicy::class,
        WorkerTask::class => WorkerTaskPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
