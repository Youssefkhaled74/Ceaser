<?php

namespace App\Providers;

use App\Models\Branch;
use App\Models\BranchUpdate;
use App\Observers\BranchObserver;
use App\Observers\BranchUpdateObserver;
use Illuminate\Support\ServiceProvider;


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
        $this->observers();
    }

    private function observers(): void
    {
        Branch::observe(BranchObserver::class);
        BranchUpdate::observe(BranchUpdateObserver::class);
    }
}
