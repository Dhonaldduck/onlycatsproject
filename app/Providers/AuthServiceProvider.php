<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

// MODELS
use App\Models\Cat;
use App\Models\RescueReport;
use App\Models\MedicalRecord;
use App\Models\AdoptionRequest;

// POLICIES
use App\Policies\CatPolicy;
use App\Policies\RescueReportPolicy;
use App\Policies\MedicalRecordPolicy;
use App\Policies\AdoptionRequestPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Cat::class => CatPolicy::class,
        RescueReport::class => RescueReportPolicy::class,
        MedicalRecord::class => MedicalRecordPolicy::class,
        AdoptionRequest::class => AdoptionRequestPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
