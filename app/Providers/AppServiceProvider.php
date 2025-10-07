<?php

namespace App\Providers;

use Illuminate\Contracts\Foundation\MaintenanceMode;
use Illuminate\Foundation\MaintenanceMode as LaravelMaintenanceMode;
use Illuminate\Support\ServiceProvider;
use App\Observers\AuditObserver;
use App\Models\Payment;
use App\Models\StudentFee;
use App\Models\Grade;
use App\Models\Examination;
use App\Models\FeeStructure;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(
            MaintenanceMode::class, 
            LaravelMaintenanceMode::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Route::aliasMiddleware('role', \App\Http\Middleware\CheckRole::class);

        // Register observers for auditing
        Payment::observe(AuditObserver::class);
        StudentFee::observe(AuditObserver::class);
        Grade::observe(AuditObserver::class);
        Examination::observe(AuditObserver::class);
        FeeStructure::observe(AuditObserver::class);
        User::observe(AuditObserver::class);
    }
}
