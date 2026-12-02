<?php

namespace App\Providers;

use App\Models\Participant;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Semua jam di aplikasi memakai WIB
        $timezone = env('APP_TIMEZONE', 'Asia/Jakarta');
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);

        // Data peserta yang login tersedia di layout publik
        View::composer('layouts.app', function ($view) {
            $view->with('participant', Participant::current())
                ->with('currentEvent', \App\Models\RaceEvent::current())
                ->with('googleEnabled', Participant::googleEnabled());
        });
    }
}
