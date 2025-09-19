<?php

use Illuminate\Support\Facades\Route;
use App\Models\Trilha;
use App\Http\Controllers\Aluno\TrilhaController;

// --- Controllers Públicos ---
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlanoController;

// --- Controllers da Área do Aluno ---
use App\Http\Controllers\Aluno\DashboardController as AlunoDashboardController;
use App\Http\Controllers\Aluno\EstudoController;
use App\Http\Controllers\Aluno\OnboardingController;
use App\Http\Controllers\Aluno\SolicitacaoController;
use App\Http\Controllers\Aluno\AnotacaoController;
use App\Http\Controllers\Aluno\FeedbackController;
use App\Http\Controllers\Aluno\PlanoEstudoController;
use App\Http\Controllers\Aluno\RedacaoController;
use App\Http\Controllers\CategoriaController;      
use App\Http\Controllers\CursoController;
use App\Http\Controllers\AulaController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ChangelogController;
use App\Http\Controllers\CursoController as AlunoCursoController;

// --- CONTROLLERS DEDICADOS PARA AS TRILHAS DO ALUNO ---
use App\Http\Controllers\Aluno\EnemController as AlunoEnemController;
use App\Http\Controllers\Aluno\ObmepController as AlunoObmepController;
use App\Http\Controllers\Aluno\SaebController as AlunoSaebController;
use App\Http\Controllers\Aluno\SpaeceController as AlunoSpaeceController;
use App\Http\Controllers\Aluno\ConcursoController as AlunoConcursoController;

use App\Http\Controllers\AulaController as AlunoAulaController;
use App\Http\Controllers\Aluno\PlanoController as AlunoPlanoController;

// --- Controllers da Área do Admin ---
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CursoController as AdminCursoController;
use App\Http\Controllers\Admin\CategoriaController as AdminCategoriaController;
use App\Http\Controllers\Admin\ModuloController as AdminModuloController;
use App\Http\Controllers\Admin\AulaController as AdminAulaController;
use App\Http\Controllers\Admin\TopicoController as AdminTopicoController;
use App\Http\Controllers\Admin\PlanoController as AdminPlanoController;
use App\Http\Controllers\Admin\SolicitacaoController as AdminSolicitacaoController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;

// --- CONTROLLERS DE GESTÃO DE CONCURSOS ---
use App\Http\Controllers\Admin\BancaController as AdminBancaController;
use App\Http\Controllers\Admin\OrgaoController as AdminOrgaoController;
use App\Http\Controllers\Admin\ConcursoController as AdminConcursoController;
use App\Http\Controllers\Admin\CargoController as AdminCargoController;
use App\Http\Controllers\Admin\CompetenciaController as AdminCompetenciaController;

use App\Http\Controllers\Admin\AreaDeConhecimentoController;
use App\Http\Controllers\Admin\EnemController;
use App\Http\Controllers\Admin\ObmepController;
use App\Http\Controllers\Admin\SaebController;
use App\Http\Controllers\Admin\SpaeceController;
use App\Http\Controllers\Admin\NivelController;
use App\Http\Controllers\Admin\OrdemController;
use App\Http\Controllers\Admin\RedacaoCorrecaoController;
use App\Http\Controllers\Admin\RedacaoTemaController;


use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ROTAS PÚBLICAS
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/planos', [PlanoController::class, 'index'])->name('planos.index');
Route::get('/teste-erro-500', function () {throw new \Exception('Este é um teste de erro 500.'); });

// ROTAS DA ÁREA DO ALUNO
Route::middleware(['auth', 'verified'])->group(function () {
        
    Route::post('/changelog-seen', [ChangelogController::class, 'markAsSeen'])->name('changelog.seen');

    Route::prefix('aluno')->name('aluno.')->group(function() {
        // --- ROTAS QUE NÃO PRECISAM DE ASSINATURA ATIVA ---
        Route::get('/onboarding', [OnboardingController::class, 'create'])->name('onboarding.create');
        Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');
        Route::get('/planos', [AlunoPlanoController::class, 'index'])->name('planos.index');
        Route::get('/portal-assinatura', [PortalController::class, 'redirect'])->name('subscription.portal');
        Route::get('/checkout/{plano}', [CheckoutController::class, 'show'])->name('checkout.show');
        Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
        Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
        Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');
        Route::get('/solicitar-plano-gratuito', [SolicitacaoController::class, 'create'])->name('solicitacao.create');
        Route::post('/solicitar-plano-gratuito', [SolicitacaoController::class, 'store'])->name('solicitacao.store');
        
        // --- ROTAS QUE PRECISAM DE ASSINATURA ATIVA ---
        Route::middleware(\App\Http\Middleware\CheckActiveSubscription::class)->group(function () {   

            Route::get('/dashboard', [AlunoDashboardController::class, 'index'])->name('dashboard');
            Route::get('/ranking', [RankingController::class, 'index'])->name('ranking.index');
            
            // Estudo e Tópicos (individuais)
            Route::get('/estudo/{topico}', [EstudoController::class, 'show'])->name('aluno.estudo.show');
            Route::get('/estudo/{topico}', [EstudoController::class, 'show'])->name('estudo.show');
            Route::post('/estudo/{topico}/gerar', [EstudoController::class, 'gerarConteudo'])->name('aluno.topico.gerar');
            Route::post('/estudo/{topico}/gerar', [EstudoController::class, 'gerarConteudo'])->name('estudo.gerar-conteudo');
            Route::post('/topico/avaliar', [EstudoController::class, 'storeAvaliacao'])->name('topico.avaliar');
            Route::get('/topico/resultado/{historico}', [EstudoController::class, 'mostrarResultado'])->name('topico.resultado');

            Route::post('/plano-de-estudo/adicionar/{masterTopico}', [PlanoEstudoController::class, 'adicionarTopico'])->name('plano.adicionar-topico');
            
            // Cursos e Aulas
            Route::get('/cursos', [AlunoCursoController::class, 'index'])->name('cursos.index');
            Route::get('/cursos/{curso:slug}', [AlunoCursoController::class, 'show'])->name('cursos.show');
            Route::get('/aula/{aula}', [AlunoAulaController::class, 'show'])->name('aulas.show');
            Route::post('/aula/{aula}/concluir', [AlunoAulaController::class, 'marcarComoConcluida'])->name('aulas.concluir');

            // Categorias
            Route::get('/categoria/{categoria:slug}', [CategoriaController::class, 'show'])->name('categoria.show');

            // Anotações e Feedback
            Route::post('/topico/{topico}/anotacao', [AnotacaoController::class, 'storeOrUpdate'])->name('topico.anotacao.store');
            Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
            
            // CORREÇÃO: ROTAS DEDICADAS PARA CADA TRILHA
            Route::get('/enem', [AlunoEnemController::class, 'index'])->name('enem.index');
            Route::get('/obmep', [AlunoObmepController::class, 'index'])->name('obmep.index');
            Route::get('/saeb', [AlunoSaebController::class, 'index'])->name('saeb.index');
            Route::get('/spaece', [AlunoSpaeceController::class, 'index'])->name('spaece.index');

            // ROTAS PARA O HUB DE CONCURSOS
            Route::get('/concursos', [AlunoConcursoController::class, 'index'])->name('concursos.index');
            Route::get('/concursos/{concurso}', [AlunoConcursoController::class, 'show'])->name('concursos.show');
            Route::post('/concursos/{concurso}/iniciar', [AlunoConcursoController::class, 'iniciarPlano'])->name('concursos.iniciar');
            
            // ROTAS PARA O MÓDULO DE REDAÇÃO
            Route::get('/redacao', [RedacaoController::class, 'index'])->name('redacao.index');
            Route::get('/redacao/tema/{redacaoTema}', [RedacaoController::class, 'escrever'])->name('redacao.escrever');
            Route::post('/redacao/tema/{redacaoTema}', [RedacaoController::class, 'salvar'])->name('redacao.salvar');
            Route::get('/redacao/correcao/{redacaoAluno}', [RedacaoController::class, 'verCorrecao'])->name('redacao.correcao');


        });
    });
});

// ROTAS DO PAINEL DE ADMINISTRAÇÃO
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/alunos', [App\Http\Controllers\Admin\AlunoController::class, 'index'])->name('alunos.index');
    Route::get('/alunos/{user}', [App\Http\Controllers\Admin\AlunoController::class, 'show'])->name('alunos.show');
    Route::get('/alunos/{user}/edit', [App\Http\Controllers\Admin\AlunoController::class, 'edit'])->name('alunos.edit');
    Route::put('/alunos/{user}', [App\Http\Controllers\Admin\AlunoController::class, 'update'])->name('alunos.update');
   
    // Rotas de Conteúdo Padrão
    Route::resource('cursos', AdminCursoController::class);
    Route::resource('categorias', AdminCategoriaController::class);
    Route::resource('niveis', NivelController::class)->except(['show']);
    Route::resource('planos', AdminPlanoController::class)->except(['show']);
    Route::resource('topicos', AdminTopicoController::class)->except(['show']);
    Route::resource('areas-de-conhecimento', AreaDeConhecimentoController::class)->except(['show']);

    // Rotas de Trilhas Específicas
    Route::resource('enem', EnemController::class)->except(['show']);
    Route::resource('obmep', ObmepController::class)->except(['show']);
    Route::resource('saeb', SaebController::class)->except(['show']);
    Route::resource('spaece', SpaeceController::class)->except(['show']);

    // --- Módulo de Redação (Limpo) ---
    Route::resource('redacao-temas', RedacaoTemaController::class)->parameters(['redacao-temas' => 'redacao_tema']);
    Route::get('redacao-correcoes', [RedacaoCorrecaoController::class, 'index'])->name('redacao-correcoes.index');
    Route::get('redacao-correcoes/{redacao}/edit', [RedacaoCorrecaoController::class, 'edit'])->name('redacao-correcoes.edit');
    Route::put('redacao-correcoes/{redacao}', [RedacaoCorrecaoController::class, 'update'])->name('redacao-correcoes.update');
    
    // ROTAS PARA GESTÃO DE CONCURSOS
    Route::resource('bancas', AdminBancaController::class)->except(['show']);
    Route::resource('orgaos', AdminOrgaoController::class)->except(['show']);
    Route::resource('concursos', AdminConcursoController::class);
    Route::resource('cargos', AdminCargoController::class)->except(['show']);
    Route::resource('competencias', AdminCompetenciaController::class)->except(['show']);
    
    // Rotas de Módulos e Aulas
    Route::get('/cursos/{curso}/modulos/criar', [AdminModuloController::class, 'create'])->name('cursos.modulos.create');
    Route::post('/cursos/{curso}/modulos', [AdminModuloController::class, 'store'])->name('cursos.modulos.store');
    Route::get('/modulos/{modulo}/editar', [AdminModuloController::class, 'edit'])->name('modulos.edit');
    Route::put('/modulos/{modulo}', [AdminModuloController::class, 'update'])->name('modulos.update');
    Route::delete('/modulos/{modulo}', [AdminModuloController::class, 'destroy'])->name('modulos.destroy');
    Route::get('/modulos/{modulo}/aulas/criar', [AdminAulaController::class, 'create'])->name('modulos.aulas.create');
    Route::post('/modulos/{modulo}/aulas', [AdminAulaController::class, 'store'])->name('modulos.aulas.store');
    Route::get('/aulas/{aula}/editar', [AdminAulaController::class, 'edit'])->name('aulas.edit');
    Route::put('/aulas/{aula}', [AdminAulaController::class, 'update'])->name('aulas.update');
    Route::delete('/aulas/{aula}', [AdminAulaController::class, 'destroy'])->name('aulas.destroy');
    
    // Rotas de Utilidades
    Route::post('/atualizar-ordem', [OrdemController::class, 'update'])->name('ordem.update');
    Route::get('/solicitacoes', [AdminSolicitacaoController::class, 'index'])->name('solicitacoes.index');
    Route::patch('/solicitacoes/{solicitacao}', [AdminSolicitacaoController::class, 'update'])->name('solicitacoes.update');
    Route::get('/feedback', [AdminFeedbackController::class, 'index'])->name('feedback.index');


});


// ROTAS DE AUTENTICAÇÃO
require __DIR__.'/auth.php';