<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Borrow;
use App\Observers\BorrowObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Borrow::observe(BorrowObserver::class);
    }
}
