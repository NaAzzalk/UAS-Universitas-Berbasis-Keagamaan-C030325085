<?php

namespace App\Providers;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\News;
use App\Policies\AgendaPolicy;
use App\Policies\AnnouncementPolicy;
use App\Policies\NewsPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(Agenda::class, AgendaPolicy::class);
        Gate::policy(News::class, NewsPolicy::class);
        Gate::policy(Announcement::class, AnnouncementPolicy::class);
    }
}
