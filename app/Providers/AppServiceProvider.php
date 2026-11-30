<?php

namespace App\Providers;

use App\Models\ClassProfile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
        View::composer(['layouts.app', 'public.*'], function ($view) {
            if (! array_key_exists('profile', $view->getData())) {
                $profile = Schema::hasTable('class_profiles') ? ClassProfile::first() : null;
                $view->with('profile', $profile);
            }
        });
    }
}
