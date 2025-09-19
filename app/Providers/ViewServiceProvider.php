<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Services\GamificationService;

class ViewServiceProvider extends ServiceProvider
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
    public function boot(GamificationService $gamificationService): void
    {
        // Este composer será executado sempre que a view 'layouts.partials.sidebar' for renderizada.
        View::composer('layouts.partials.sidebar', function ($view) use ($gamificationService) {
            
            // Verifica se há um utilizador autenticado e se ele tem um perfil de aluno
            if (auth()->check() && $aluno = auth()->user()->aluno) {
                // Se sim, busca os dados de progresso usando o nosso serviço
                $progressData = $gamificationService->getProgressData($aluno);
                
                // Envia a variável $progressData para a view da sidebar
                $view->with('progressData', $progressData);
            }
        });
    }
}