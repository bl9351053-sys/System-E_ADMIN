<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Family;
use App\Models\Evacuee;
use App\Models\EvacuationArea;
use App\Observers\AuditObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register model observers for audit logging
        Family::observe(AuditObserver::class);
        Evacuee::observe(AuditObserver::class);
        EvacuationArea::observe(AuditObserver::class);
        if (class_exists('App\\Models\\DisasterPrediction')) {
            $klass = 'App\\Models\\DisasterPrediction';
            $klass::observe(AuditObserver::class);
        }
        if (class_exists('App\\Models\\DisasterUpdate')) {
            $klass = 'App\\Models\\DisasterUpdate';
            $klass::observe(AuditObserver::class);
        }
    }
}
