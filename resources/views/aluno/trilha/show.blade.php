@extends('layouts.app') 

@section('title', 'Plano de Estudos: ' . $trilha->nome)

@section('content')

<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-white mb-2">Plano de Estudos: <span class="text-green-400">{{ $trilha->nome }}</span></h1>
    <p class="text-lg text-gray-400 mb-8">Olá, {{ $aluno->user->name }}. Aqui está seu roteiro de estudos personalizado.</p>

    <div class="space-y-8">
        @forelse ($topicosAgrupados as $areaNome => $topicos)
            <div class="bg-gray-800 rounded-lg p-6">
                <h2 class="text-2xl font-semibold text-green-400 mb-4">{{ $areaNome ?: 'Tópicos Gerais' }}</h2>
                <div class="space-y-4" x-data="{ openTopic: null }">
                    @foreach ($topicos as $topico)
                        <div class="border border-gray-700 rounded-lg">
                            {{-- Cabeçalho do Acordeão --}}
                            <div class="flex justify-between items-center p-4 cursor-pointer hover:bg-gray-700/50" @click="openTopic = openTopic === {{ $topico->id }} ? null : {{ $topico->id }}">
                                <div class="flex items-center">
                                    {{-- Ícone de Status (Exemplo) --}}
                                    @if($topico->status == 'concluido')
                                        <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @else
                                        <svg class="w-6 h-6 text-gray-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @endif
                                    <h3 class="text-lg font-medium text-white">{{ $topico->nome }}</h3>
                                </div>
                                <svg class="w-6 h-6 text-gray-400 transition-transform" :class="{ 'transform rotate-180': openTopic === {{ $topico->id }} }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>

                            {{-- Conteúdo do Acordeão (Expansível) --}}
                            <div class="p-6 border-t border-gray-700" x-show="openTopic === {{ $topico->id }}" x-collapse>
                                @if($topico->conteudosGerados->isNotEmpty())
                                    @php
                                        // Pega o primeiro conteúdo gerado para este tópico
                                        $conteudo = $topico->conteudosGerados->first()->conteudo;
                                    @endphp
                                    <div class="prose prose-invert max-w-none">
                                        {{-- 1. Resumo --}}
                                        <h4 class="text-xl font-semibold text-green-300">Resumo</h4>
                                        <p>{!! nl2br(e($conteudo['resumo'] ?? 'Resumo não disponível.')) !!}</p>
                                        
                                        {{-- 2. Pontos-Chave --}}
                                        <h4 class="text-xl font-semibold text-green-300 mt-6">Pontos-Chave</h4>
                                        <ul class="list-disc pl-5">
                                            @foreach($conteudo['pontos_chave'] ?? [] as $ponto)
                                                <li>{{ $ponto }}</li>
                                            @endforeach
                                        </ul>

                                        {{-- 3. Questões --}}
                                        <h4 class="text-xl font-semibold text-green-300 mt-6">Questões Práticas</h4>
                                        <div class="space-y-4">
                                            @foreach($conteudo['questoes'] ?? [] as $index => $questao)
                                                <div class="bg-gray-900/50 p-4 rounded-md">
                                                    <p class="font-semibold"><strong>Questão {{ $index + 1 }}:</strong> {{ $questao['pergunta'] }}</p>
                                                    <ul class="list-none mt-2 space-y-1">
                                                        @foreach($questao['opcoes'] as $letra => $opcao)
                                                            <li><strong>{{ $letra }})</strong> {{ $opcao }}</li>
                                                        @endforeach
                                                    </ul>
                                                    <p class="mt-2 text-green-400"><strong>Resposta Correta:</strong> {{ $questao['resposta_correta'] }}</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center text-gray-500">
                                        <p>O conteúdo para este tópico ainda está sendo gerado pela nossa Plataforma.</p>
                                        <p>Por favor, volte em alguns instantes.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-gray-800 rounded-lg p-8 text-center">
                <p class="text-gray-400">Nenhum tópico encontrado para esta trilha. O administrador está preparando seu conteúdo.</p>
            </div>
        @endforelse
    </div>
</div>

@endsection