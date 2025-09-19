<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Topico;
use App\Policies\TopicoPolicy;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
       
        Topico::class => TopicoPolicy::class, 
    ];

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
        //
    }
}
