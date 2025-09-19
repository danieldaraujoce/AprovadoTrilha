@extends('layouts.app')

@section('title', 'Correção da sua Redação')

@section('content')

<div class="container mx-auto px-4 py-8">

    @if (session('success'))
        <div class="bg-green-500/10 text-green-300 border border-green-500/30 rounded-lg p-4 mb-6">{{ session('success') }}</div>
    @endif

    {{-- Cabeçalho da Correção --}}
    <div class="mb-8">
        <a href="{{ route('aluno.redacao.index') }}" class="text-sm text-green-400 hover:underline">&larr; Voltar ao Hub de Redação</a>
        <h1 class="text-4xl font-bold text-white mt-4">Correção da sua Redação</h1>
        <p class="text-lg text-gray-400">Tema: "{{ $redacao->tema->titulo }}"</p>
    </div>

    @if ($redacao->ultimaCorrecao)
        @php
            $correcao = $redacao->ultimaCorrecao;
        @endphp
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Coluna Esquerda: Notas e Feedbacks --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Card da Nota Final --}}
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-8 text-center">
                    <p class="text-lg text-gray-400">Sua Nota Final</p>
                    <p class="text-7xl font-extrabold text-green-400">{{ $correcao->nota_final }}</p>
                    <p class="text-gray-500">de 1000 pontos</p>
                </div>

                {{-- Card do Desempenho por Competência --}}
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6">
                    <h2 class="text-2xl font-semibold text-green-300 mb-4">Desempenho por Competência</h2>
                    <div class="space-y-4">
                        @foreach (range(1, 5) as $i)
                        <div>
                            <div class="flex justify-between mb-1">
                                <span class="text-base font-medium text-gray-300">Competência {{ $i }}</span>
                                <span class="text-sm font-medium text-white">{{ $correcao->{'nota_c'.$i} }} / 200</span>
                            </div>
                            <div class="w-full bg-gray-700 rounded-full h-2.5">
                                <div class="bg-green-500 h-2.5 rounded-full" style="width: {{ ($correcao->{'nota_c'.$i} / 200) * 100 }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Card de Feedbacks Detalhados --}}
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6 prose prose-invert max-w-none">
                    <h2 class="text-2xl font-semibold text-green-300">Análise Detalhada</h2>
                    
                    <h3>Feedback Geral</h3>
                    <p>{{ $correcao->feedback_geral }}</p>

                    @foreach ($correcao->feedback_competencias as $key => $feedback)
                        <h4 class="mt-6 font-bold">Feedback da Competência {{ substr($key, 1) }}:</h4>
                        <p>{{ $feedback }}</p>
                    @endforeach
                </div>
            </div>

            {{-- Coluna Direita: Sua Redação e Próximos Passos --}}
            <div class="lg:col-span-1">
                <div class="sticky top-8 space-y-6">
                    <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6">
                        <h2 class="text-2xl font-semibold text-green-300 mb-4">Sua Redação (Versão {{ $redacao->versao }})</h2>
                        <div class="prose prose-invert max-w-none text-gray-300 h-96 overflow-y-auto pr-2">
                           <p>{!! nl2br(e($redacao->conteudo)) !!}</p>
                        </div>
                    </div>
                    <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6 text-center">
                         <h2 class="text-xl font-semibold text-white mb-2">Pronto para melhorar?</h2>
                         <p class="text-gray-400 text-sm mb-4">Use o feedback para aprimorar seu texto e reenvie para uma nova correção.</p>
                         <a href="{{ route('aluno.redacao.escrever', $redacao->tema->id) }}" class="w-full inline-block bg-blue-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-blue-600 transition-transform hover:scale-105">
                            Melhorar Redação &rarr;
                         </a>
                    </div>
                </div>
            </div>
        </div>

    @else
        {{-- Mensagem para quando a correção ainda não foi finalizada --}}
        <div class="bg-gray-800/50 border border-gray-700/50 text-center p-12 rounded-2xl">
            <h3 class="text-2xl font-medium text-white">Sua redação está sendo corrigida!</h3>
            <p class="mt-2 text-gray-400">Nossa Plataforma está analisando seu texto com base nas 5 competências. Por favor, volte em alguns instantes.</p>
        </div>
    @endif
</div>

@endsection