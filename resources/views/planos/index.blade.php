@extends('layouts.app')

@section('title', 'Nossos Planos')

@section('content')

    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white">Escolha o plano ideal para a sua aprovação</h1>
        <p class="mt-4 text-lg text-gray-400 max-w-2xl mx-auto">Invista no seu futuro com acesso ilimitado a todas as ferramentas da nossa plataforma.</p>
    </div>

    @if ($assinaturaAtiva)
        <div class="max-w-5xl mx-auto bg-green-500/10 text-green-300 border border-green-500/30 rounded-lg p-6 text-center">
            <h3 class="font-bold text-lg">Você já possui uma assinatura ativa!</h3>
            <p class="text-sm mt-1">Todo o conteúdo da plataforma já está liberado para você.</p>
            <a href="{{ route('aluno.dashboard') }}" class="inline-block mt-4 text-white font-semibold hover:underline">Ir para o Dashboard</a>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl mx-auto {{ $assinaturaAtiva ? 'mt-8' : '' }}">
        @forelse ($planos as $plano)
            <div class="bg-gray-800/50 border-2 border-gray-700 rounded-2xl p-8 flex flex-col {{ $assinaturaAtiva ? 'opacity-50' : 'hover:border-green-400/50' }} transition-colors">
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-green-400">{{ $plano->nome }}</h2>
                    <p class="mt-2 text-gray-400">{{ $plano->descricao }}</p>

                    <div class="mt-6">
                        <span class="text-5xl font-extrabold text-white">R$ {{ number_format($plano->preco, 2, ',', '.') }}</span>
                        <span class="text-gray-500">/ {{ $plano->duracao_em_dias }} dias</span>
                    </div>

                    {{-- CORREÇÃO: A lista de benefícios agora é dinâmica --}}
                    <ul class="mt-6 space-y-3 text-gray-300">
                        {{-- Benefícios dinâmicos baseados nas trilhas --}}
                        @forelse($plano->trilhas as $trilha)
                            <li class="flex items-center space-x-3">
                                <svg class="h-5 w-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                <span>Acesso à trilha <strong>{{ $trilha->nome }}</strong></span>
                            </li>
                        @empty
                            <li class="flex items-center space-x-3">
                                <svg class="h-5 w-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                <span>Acesso a toda a trilha</span>
                            </li>
                        @endforelse

                        {{-- Benefícios fixos --}}
                        <li class="flex items-center space-x-3">
                            <svg class="h-5 w-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span>Conteúdo exclusivo</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <svg class="h-5 w-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span>Acesso exclusivo</span>
                        </li>
                    </ul>
                </div>

                <div class="mt-8">
                    {{-- Lógica de botões (já estava correta) --}}
                    @if ($assinaturaAtiva)
                        <span class="w-full inline-block text-center bg-gray-700 text-gray-400 font-bold py-3 px-8 rounded-lg cursor-not-allowed">Plano Ativo</span>
                    @elseif ($plano->preco > 0)
                        <a href="{{ route('aluno.checkout.show', $plano->id) }}" class="w-full inline-block text-center bg-green-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-600 transition-all transform hover:scale-105">Assinar Agora</a>
                    @else
                        <a href="{{ route('aluno.solicitacao.create') }}" class="w-full inline-block text-center bg-blue-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-blue-600 transition-all transform hover:scale-105">Solicitar Isenção</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="md:col-span-3 text-center text-gray-500 py-16">
                <h3 class="text-2xl font-bold text-white">Nenhum plano disponível no momento.</h3>
                <p class="mt-2">Por favor, volte mais tarde.</p>
            </div>
        @endforelse
    </div>
@endsection