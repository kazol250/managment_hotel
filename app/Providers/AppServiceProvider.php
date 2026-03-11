<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Backend\Floor;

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
         View::composer('Frontend.layouts.partials.fixedbookingbutton', function ($view) {
        $floors = Floor::with(['rooms' => function ($q) {
            $q->orderBy('room_no', 'asc');
        }])->get();

        $view->with('floors', $floors);
    });

    }

    

}
