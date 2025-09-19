@extends('layouts.app')

@section('title', 'Estudando: ' . $topico->nome)

@section('content')

<div class="container mx-auto px-4 py-8">

    {{-- Cabeçalho --}}
    <div class="mb-8">
        {{-- **INÍCIO DA CORREÇÃO** --}}
        @php
            // Define uma rota de fallback segura (Dashboard)
            $fallbackRoute = route('aluno.dashboard');
            
            // Tenta construir a rota de volta para a trilha específica dinamicamente
            $trilhaSlug = $topico->pai?->areaDeConhecimento?->conteudo;
            $voltarParaTrilhaRouteName = $trilhaSlug ? 'aluno.' . strtolower($trilhaSlug) . '.index' : null;
            
            // Define a URL final, usando a rota da trilha se ela existir, senão, usa o fallback
            $urlDeVolta = ($voltarParaTrilhaRouteName && Route::has($voltarParaTrilhaRouteName)) 
                ? route($voltarParaTrilhaRouteName) 
                : $fallbackRoute;
        @endphp
        <a href="{{ $urlDeVolta }}" class="text-sm text-green-400 hover:underline">&larr; Voltar para a Trilha</a>
        {{-- **FIM DA CORREÇÃO** --}}

        <p class="mt-4 text-lg font-semibold text-gray-400">{{ $topico->pai->areaDeConhecimento->nome ?? 'Área de Conhecimento' }}</p>
        <h1 class="text-4xl font-bold text-white">{{ $topico->nome }}</h1>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 text-green-300 border border-green-500/30 rounded-lg p-4 mb-6">{{ session('success') }}</div>
    @endif
     @if (session('info'))
        <div class="bg-blue-500/10 text-blue-300 border border-blue-500/30 rounded-lg p-4 mb-6">{{ session('info') }}</div>
    @endif
     @if (session('error'))
        <div class="bg-red-500/10 text-red-300 border border-red-500/30 rounded-lg p-4 mb-6">{{ session('error') }}</div>
    @endif

    {{-- Lógica de Status (Gerar Conteúdo / Conteúdo Gerado / etc.) --}}
    @if ($conteudo)
        @if ($conteudo->status === 'concluido')
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    {{-- Resumo e Pontos-Chave --}}
                    <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6">
                        <div class="prose prose-invert max-w-none">
                            <h2 class="text-2xl font-semibold text-green-300">Resumo do Tópico</h2>
                            <p class="leading-relaxed">{!! nl2br(e($conteudo->conteudo['resumo'] ?? 'Resumo não disponível.')) !!}</p>
                            
                            <h3 class="text-xl font-semibold text-green-300 mt-6">Pontos-Chave</h3>
                            <ul class="list-disc pl-5 space-y-2">
                                @forelse($conteudo->conteudo['pontos_chave'] ?? [] as $ponto)
                                    <li>{{ $ponto }}</li>
                                @empty
                                    <li>Nenhum ponto-chave disponível.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    {{-- Formulário de Exercícios --}}
                    <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6">
                        <h2 class="text-2xl font-semibold text-green-300 mb-4">Questões para Fixação</h2>
                        @if (!empty($conteudo->conteudo['questoes']))
                            <form action="{{ route('aluno.topico.avaliar') }}" method="POST">
                                @csrf
                                <input type="hidden" name="topico_id" value="{{ $topico->id }}">
                                <input type="hidden" name="conteudo_id" value="{{ $conteudo->id }}">
                                <div class="space-y-6 mt-6">
                                    @foreach ($conteudo->conteudo['questoes'] as $index => $questao)
                                        <div class="border border-gray-700 rounded-lg p-4">
                                            <p class="font-semibold mb-4 text-white">{{ $index + 1 }}. {{ $questao['pergunta'] }}</p>
                                            <div class="space-y-3">
                                                @foreach ($questao['opcoes'] as $letra => $opcao)
                                                    <label class="flex items-center p-3 rounded-md border border-gray-700 cursor-pointer hover:bg-gray-700/50 has-[:checked]:bg-green-500/10 has-[:checked]:border-green-500">
                                                        <input type="radio" name="respostas[{{ $index }}]" value="{{ $letra }}" required class="h-4 w-4 bg-gray-600 border-gray-500 text-green-500 focus:ring-green-500">
                                                        <span class="ms-3 font-semibold text-gray-300">{{ $letra }})</span>
                                                        <span class="ms-2 text-gray-400">{{ $opcao }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="submit" class="mt-8 w-full bg-green-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-600 transition-colors">
                                    Finalizar e Corrigir
                                </button>
                            </form>
                        @else
                            <p class="text-gray-500">Nenhuma questão disponível para este tópico.</p>
                        @endif
                    </div>
                </div>

                {{-- Coluna Lateral (Anotações) --}}
                <div class="lg:col-span-1">
                    <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6 sticky top-8">
                        <h2 class="text-2xl font-semibold text-green-300 mb-4">Minhas Anotações</h2>
                        <form action="{{ route('aluno.topico.anotacao.store', $topico->id) }}" method="POST">
                            @csrf
                            <textarea name="conteudo" rows="15" class="w-full bg-gray-900/50 text-gray-300 rounded-md border-gray-600 focus:ring-green-500 focus:border-green-500" placeholder="Escreva aqui seus insights, dúvidas ou pontos importantes...">{{ $anotacao->conteudo ?? '' }}</textarea>
                            <button type="submit" class="mt-4 w-full bg-blue-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-600">
                                Salvar Anotação
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        @elseif ($conteudo->status === 'pendente')
            <div class="bg-gray-800/50 border border-gray-700/50 text-center p-12 rounded-2xl">
                <h2 class="text-2xl font-bold text-yellow-400">Aguarde, por favor...</h2>
                <p class="text-gray-300 mt-2">A nossa Plataforma está a preparar o seu material de estudo personalizado.</p>
                <p class="text-gray-400 mt-1">Esta página será atualizada automaticamente em breve.</p>
                <script>
                    setTimeout(() => window.location.reload(), 15000); // Recarrega a página a cada 15 segundos
                </script>
            </div>

        @else {{-- Status é 'falha' --}}
             <div class="bg-gray-800/50 border border-red-700/50 text-center p-12 rounded-2xl">
                <h2 class="text-2xl font-bold text-red-400">Ocorreu um Erro</h2>
                <p class="text-gray-300 mt-2">Não foi possível gerar o seu material de estudo neste momento.</p>
                <p class="text-gray-400 mt-1">Por favor, tente novamente mais tarde ou contacte o suporte.</p>
            </div>
        @endif

    @else
        {{-- Botão de Geração Inicial --}}
        <div class="bg-gray-800/50 border border-gray-700/50 text-center p-12 rounded-2xl">
            <h2 class="text-3xl font-bold text-white mb-4">Pronto para começar?</h2>
            <p class="text-gray-400 mb-8 max-w-xl mx-auto">O material de estudo para este tópico será gerado sob medida para si pela nossa Plataforma.</p>
            <form action="{{ route('aluno.estudo.gerar-conteudo', $topico->id) }}" method="POST">
                @csrf
                <button type="submit" class="bg-blue-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-blue-600 transition-transform transform hover:scale-105">
                    Gerar Material de Estudo Agora
                </button>
            </form>
        </div>
    @endif
</div>

@endsection