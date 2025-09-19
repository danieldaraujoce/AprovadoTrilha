@extends('layouts.app')

@section('title', 'Meu Dashboard')

@section('content')

    {{-- CABEÇALHO DE BOAS-VINDAS --}}
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-extrabold text-white">Bem-vindo(a) de volta, <span class="text-gradient">{{ $aluno->user->first_name }}</span>!</h1>
        <p class="mt-2 text-lg text-gray-400">Pronto(a) para mais um dia de conquistas na sua trilha de aprovação?</p>
    </div>

    {{-- LÓGICA CONDICIONAL: MOSTRA CONTEÚDO DIFERENTE COM BASE NA ASSINATURA --}}
    @if ($aluno->temAssinaturaAtiva())

    {{-- GRID PRINCIPAL PARA ASSINANTES --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Card 1: Tópicos Concluídos --}}
        <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6 flex items-center space-x-4">
            <div class="bg-green-500/10 p-3 rounded-full">
                <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <p class="text-gray-400 text-sm">Tópicos Concluídos</p>
                <p class="text-2xl font-bold text-white">{{ $statTopicosConcluidos }}</p>
            </div>
        </div>

        {{-- CORREÇÃO: Card "Cursos Iniciados" substituído por "Progresso Geral" --}}
        <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6 flex items-center space-x-4">
            <div class="bg-blue-500/10 p-3 rounded-full">
                <svg class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
            </div>
            <div>
                <p class="text-gray-400 text-sm">Progresso Geral</p>
                <p class="text-2xl font-bold text-white">{{ $progressData['percentagem'] ?? 0 }}%</p>
            </div>
        </div>
        
        {{-- Card 3: Total de Tokens --}}
        <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6 flex items-center space-x-4">
            <div class="bg-yellow-500/10 p-3 rounded-full">
                <svg class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 01-2.25 2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 013 12m18 0v-1.28a2.25 2.25 0 00-2.148-2.245L18.5 8.25l-1.42-1.42a2.25 2.25 0 00-3.182 0l-1.42 1.42-1.152.215a2.25 2.25 0 00-2.148 2.245v1.28m18 0a2.25 2.25 0 01-2.25 2.25h-1.5a3 3 0 11-6 0h-1.5A2.25 2.25 0 013 12m18 0v-1.28" /></svg>
            </div>
            <div>
                <p class="text-gray-400 text-sm">Total de Tokens Ganhos</p>
                <p class="text-2xl font-bold text-white">{{ $statTokensGanhos }}</p>
            </div>
        </div>
    </div>

    {{-- GRID PRINCIPAL (PRÓXIMA MISSÃO E CONQUISTAS) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6">
            <h2 class="text-xs font-bold uppercase text-green-400 tracking-widest mb-4">Sua Próxima Missão</h2>
            @if($proximoTopico)
                <h3 class="text-3xl font-bold text-white">{{ $proximoTopico->nome }}</h3>
                <p class="text-gray-400 mt-2">Área de Conhecimento: {{ $proximoTopico->area_conhecimento }}</p>
                
                {{-- CORREÇÃO APLICADA AQUI --}}
                <a href="{{ route('aluno.estudo.show', $proximoTopico->id) }}" class="mt-6 inline-block bg-green-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-600 transition-all transform hover:scale-105">
                    Começar a Estudar Agora →
                </a>
            @else
                <h3 class="text-3xl font-bold text-white">Parabéns!</h3>
                <p class="text-gray-400 mt-2">Você concluiu todos os tópicos da sua trilha. Explore os cursos abaixo ou aguarde novos desafios!</p>
            @endif
        </div>

        <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6">
            <h2 class="text-xs font-bold uppercase text-gray-400 tracking-widest mb-4">Conquistas Recentes</h2>
            <ul class="space-y-3">
                @forelse($conquistasRecentes as $conquista)
                    <li class="flex items-center space-x-3 text-sm">
                        <svg class="h-5 w-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span class="text-gray-300">Você concluiu <strong class="font-semibold text-white">{{ $conquista->topico->nome }}</strong></span>
                    </li>
                @empty
                    <li class="text-sm text-gray-400">Nenhuma conquista ainda. Complete seu primeiro tópico para começar!</li>
                @endforelse
            </ul>
        </div>
    </div>

    @else

        {{-- BLOCO DE CHAMADA PARA AÇÃO PARA NÃO ASSINANTES --}}
        <div class="bg-gray-800/50 border-2 border-dashed border-gray-700 rounded-2xl p-8 text-center">
            <h2 class="text-3xl font-bold text-white">Ative sua conta para desbloquear sua jornada!</h2>
            <p class="text-gray-400 mt-2 max-w-xl mx-auto">Com uma assinatura, você terá acesso ao seu plano de estudos personalizado, geração de conteúdo com IA e todos os nossos cursos.</p>
            <a href="{{ route('aluno.planos.index') }}" class="mt-6 inline-block bg-green-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-600 transition-all transform hover:scale-105">
                Ver Planos e Assinar
            </a>
        </div>

    @endif


    {{-- SEÇÃO DE CATEGORIAS (SEMPRE VISÍVEL) --}}
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-white mb-6">Explore nossos conteúdos</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($secoesDeConteudo as $secao)
                <a href="{{ $aluno->temAssinaturaAtiva() ? $secao->rota : route('aluno.planos.index') }}" class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6 group hover:border-green-400/50 transition-colors duration-300">
                    <div class="flex items-start space-x-4">
                        <div class="bg-gray-700 p-3 rounded-lg flex-shrink-0">
                            {{-- LÓGICA DE ÍCONES ATUALIZADA --}}
                            @if($secao->slug === 'enem')
                                <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" /></svg>
                            @elseif($secao->slug === 'obmep')
                                <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V16.5L12 14.25l-4.5 2.25V3.75m9 0H18A2.25 2.25 0 0120.25 6v12A2.25 2.25 0 0118 20.25H6A2.25 2.25 0 013.75 18V6A2.25 2.25 0 016 3.75h1.5m9 0h-9" /></svg>
                            @elseif($secao->slug === 'saeb' || $secao->slug === 'spaece')
                                <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                            @elseif($secao->slug === 'redacao')
                                <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                            @elseif($secao->slug === 'concursos')
                                <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5-2.25v8.25M21 12v8.25M3 12v8.25m18-13.5l-9 6-9-6" /></svg>
                            @elseif($secao->slug === 'cursos')
                                <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0l-2.072-2.072a50.57 50.57 0 012.658-.813m15.482 0l2.072-2.072a50.57 50.57 0 00-2.658-.813m-15.482 0A50.57 50.57 0 013 10.147m18 0A50.57 50.57 0 0021 10.147M12 6.75v3.75m0 0l-3.75 3.75M12 10.5l3.75 3.75" /></svg>
                            @endif
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-white group-hover:text-green-400 transition-colors">{{ $secao->titulo }}</h3>
                            <p class="text-sm text-gray-400 mt-1">{{ $secao->descricao }}</p>
                        </div>
                    </div>
                </a>
            @empty
                <div class="md:col-span-3 text-center text-gray-500 py-8">
                    <p>Nenhum conteúdo disponível no momento.</p>
                </div>
            @endforelse
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swipers = document.querySelectorAll('.swiper-container');
        swipers.forEach(function (swiperEl) {
            new Swiper(swiperEl, {
                slidesPerView: 'auto',
                spaceBetween: 24,
                grabCursor: true,
            });
        });
    });
</script>
@endpush