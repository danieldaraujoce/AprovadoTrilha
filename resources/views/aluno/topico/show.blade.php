@extends('layouts.app')

@section('title', 'Estudando: ' . $topico->nome)

@section('content')

<div class="max-w-4xl mx-auto">
    {{-- Navegação e Cabeçalho --}}
    <div class="mb-6">
        <a href="{{ route('aluno.dashboard') }}" class="text-sm text-green-400 hover:underline">&larr; Voltar ao Dashboard</a>
    </div>
    <div class="mb-8 text-center">
        <h1 class="text-4xl font-extrabold text-white">{{ $topico->nome }}</h1>
        <p class="mt-2 text-lg text-gray-400">Área: {{ $topico->area_conhecimento }} | Dificuldade: {{ $topico->nivel_dificuldade }}</p>
    </div>

    @if (session('error'))
        <div class="bg-red-500/20 text-red-300 p-4 rounded-lg mb-6 text-center">{{ session('error') }}</div>
    @endif

    {{-- Lógica para exibir o conteúdo ou o botão de geração --}}
    @if ($conteudo)
        {{-- SE O CONTEÚDO JÁ EXISTE, MOSTRA O MATERIAL DE ESTUDO ESTILIZADO --}}
        <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6 md:p-8 space-y-10">
            
            {{-- Resumo da Matéria --}}
            <div>
                <h2 class="text-2xl font-bold mb-4 border-b-2 border-green-500/30 pb-2 flex items-center space-x-3 text-white">
                    <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" /></svg>
                    <span>Resumo da Matéria</span>
                </h2>
                <div class="prose prose-invert max-w-none text-gray-300 leading-relaxed">
                    {!! Illuminate\Support\Str::markdown($conteudo->conteudo['resumo']) !!}
                </div>
            </div>
            
            {{-- Pontos-Chave --}}
            <div>
                <h2 class="text-2xl font-bold mb-4 border-b-2 border-green-500/30 pb-2 flex items-center space-x-3 text-white">
                    <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                    <span>Pontos-Chave</span>
                </h2>
                <ul class="space-y-2 text-gray-300">
                    @foreach($conteudo->conteudo['pontos_chave'] as $ponto)
                        <li class="flex items-start space-x-3">
                            <svg class="h-5 w-5 mt-1 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span>{{ $ponto }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- SEÇÃO DE ANOTAÇÕES IMPLEMENTADA AQUI --}}
            <div>
                 <h2 class="text-2xl font-bold mb-4 border-b-2 border-green-500/30 pb-2 flex items-center space-x-3 text-white">
                    <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" /></svg>
                    <span>Minhas Anotações</span>
                </h2>
                <form action="{{ route('aluno.topico.anotacao.store', $topico->id) }}" method="POST" class="mt-6">
                    @csrf
                    <textarea name="conteudo" rows="8" class="w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500" placeholder="Escreva aqui seus pensamentos, resumos e pontos importantes sobre este tópico...">{{ $anotacao->conteudo ?? '' }}</textarea>
                    <div class="text-right mt-4">
                        <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-600 transition-colors">
                            Salvar Anotação
                        </button>
                    </div>
                </form>
            </div>

            {{-- Formulário de Exercícios --}}
            <div>
                <h2 class="text-2xl font-bold mb-4 border-b-2 border-green-500/30 pb-2 flex items-center space-x-3 text-white">
                    <svg class="h-6 w-6 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" /></svg>
                    <span>Questões para Fixação</span>
                </h2>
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
            </div>
        </div>
    @else
        {{-- SE O CONTEÚDO NÃO EXISTE, MOSTRA O BOTÃO DE GERAÇÃO ESTILIZADO --}}
        <div class="bg-gray-800/50 border border-gray-700/50 text-center p-12 rounded-2xl">
            <h2 class="text-3xl font-bold text-white mb-4">Pronto para começar?</h2>
            <p class="text-gray-400 mb-8 max-w-xl mx-auto">O material de estudo para este tópico será gerado sob medida para você pela nossa Plataforma.</p>
            <form action="{{ route('aluno.topico.gerar', $topico) }}" method="POST">
                @csrf
                <button type="submit" class="bg-blue-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-blue-600 transition-transform transform hover:scale-105">
                    Gerar Material de Estudo Agora
                </button>
            </form>
        </div>
    @endif
</div>
@endsection