<?php

namespace App\Providers;

use App\Interfaces\APICallRepositoryInterface;
use App\Interfaces\APIRepositoryInterface;
use App\Interfaces\AuthRepositoryInterface;
use App\Interfaces\LogsRepositoryInterface;
use App\Repositories\APICallRepository;
use App\Repositories\APIRepository;
use App\Repositories\AuthRepository;
use App\Repositories\LogsRepository;
use App\Services\APIService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LogsRepositoryInterface::class, LogsRepository::class);
        $this->app->bind(APIRepositoryInterface::class, APIRepository::class);
        $this->app->bind(APICallRepositoryInterface::class, APICallRepository::class);
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->scoped(APIService::class);
    }

    public function boot(): void
    {
        // Pages are worded for the legislature LegiTrack serves (Parliament or a county assembly).
        View::composer(['app.*', 'layouts.*', 'partials.*', 'auth.*'], function ($view) {
            if (! $view->offsetExists('legislature')) {
                $view->with('legislature', app(APIService::class)->getLegislature());
            }
            // Branding, contact details and switches from LegiTrack's System Settings.
            if (! $view->offsetExists('site')) {
                $view->with('site', app(APIService::class)->getSiteSettings());
            }
        });
    }
}
