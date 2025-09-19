@extends('layouts.app')

@section('title', 'Trilha de Estudos: ' . $trilha->nome)

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <a href="{{ route('aluno.dashboard') }}" class="text-sm text-green-400 hover:underline">&larr; Voltar ao Dashboard</a>
        <h1 class="text-4xl font-bold text-white mt-4">Trilha de Estudos: <span class="text-green-400">{{ $trilha->nome }}</span></h1>
        <p class="text-lg text-gray-400">{{ $trilha->descricao }}</p>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 text-green-300 border border-green-500/30 rounded-lg p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif
     @if (session('info'))
        <div class="bg-blue-500/10 text-blue-300 border border-blue-500/30 rounded-lg p-4 mb-6">
            {{ session('info') }}
        </div>
    @endif

    <div class="space-y-8">
        @forelse ($areasDeConhecimento as $area)
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6">
                <h2 class="text-2xl font-semibold text-green-400 mb-4">{{ $area->nome }}</h2>
                
                {{-- CORREÇÃO: Usa a relação ->topicos --}}
                @if($area->topicos->isEmpty())
                    <p class="text-gray-500">Nenhum tópico cadastrado para esta área ainda.</p>
                @else
                    <ul class="space-y-3">
                        {{-- CORREÇÃO: Itera sobre ->topicos --}}
                        @foreach ($area->topicos as $topico)
                            <li>
                                @php
                                    // CORREÇÃO: Usa a nova lógica de verificação
                                    $topicoEstaNoPlano = $topicosPaiNoPlano->contains($topico->id);
                                @endphp
                                
                                <div class="flex items-center justify-between p-3 rounded-md {{ $topicoEstaNoPlano ? 'bg-gray-700/50' : '' }}">
                                    <div class="flex items-center space-x-3">
                                        @if($topicoEstaNoPlano)
                                            <svg class="h-6 w-6 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                        @else
                                            <svg class="h-6 w-6 text-gray-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        @endif
                                        <span class="{{ $topicoEstaNoPlano ? 'text-gray-400' : 'text-white' }}">{{ $topico->nome }}</span>
                                    </div>
                                    
                                    @if($topicoEstaNoPlano)
                                        @php
                                            // CORREÇÃO: Pega a instância correta do tópico do aluno
                                            $topicoDoAluno = $topicosDoAluno->get($topico->id);
                                        @endphp
                                        {{-- Garante que a variável existe antes de tentar criar o link --}}
                                        @if($topicoDoAluno)
                                            <a href="{{ route('aluno.estudo.show', $topicoDoAluno->id) }}" class="text-sm font-bold text-green-400 hover:underline">
                                                ESTUDAR AGORA &rarr;
                                            </a>
                                        @endif
                                    @else
                                        {{-- A rota `adicionar-topico` agora aponta para o ID do tópico do catálogo --}}
                                        <form action="{{ route('aluno.plano.adicionar-topico', $topico->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-sm text-blue-400 hover:underline">
                                                ADICIONAR E ESTUDAR &rarr;
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @empty
            <div class="bg-gray-800 rounded-lg p-8 text-center">
                <p class="text-gray-400">Nenhum conteúdo encontrado para esta trilha.</p>
            </div>
        @endforelse
    </div>
</div>

@endsection