@extends('layouts.app')

@section('title', 'Redação')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <a href="{{ route('aluno.dashboard') }}" class="text-sm text-green-400 hover:underline">&larr; Voltar ao Dashboard</a>
        <h1 class="text-4xl font-bold text-white mt-4">Central de Redação</h1>
        <p class="text-lg text-gray-400">Aprimore sua escrita e domine as técnicas para uma redação nota máxima.</p>
    </div>
    
    @if (session('success'))
        <div class="bg-green-500/10 text-green-300 border border-green-500/30 rounded-lg p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-6">
        @forelse ($temas as $tema)
            @php
                $redacao = $redacoesDoAluno->get($tema->id);
            @endphp
            <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="prose prose-invert max-w-none">
                    <h2 class="text-2xl font-semibold text-green-300">{{ $tema->titulo }}</h2>
                    <p class="text-gray-400">{{ $tema->descricao }}</p>
                </div>
                <div class="flex-shrink-0 mt-4 md:mt-0">
                    @if ($redacao)
                        @switch($redacao->status)
                            @case('corrigida')
                                <a href="{{ route('aluno.redacao.correcao', $redacao->id) }}" class="bg-green-500 text-white font-bold py-2 px-5 rounded-lg hover:bg-green-600">
                                    Ver Correção
                                </a>
                                @break
                            @case('enviada')
                            @case('corrigindo')
                                 <span class="inline-flex items-center px-4 py-2 font-semibold leading-6 text-sm shadow rounded-md text-yellow-300 bg-yellow-500/10">
                                    Aguardando Correção...
                                </span>
                                @break
                            @default {{-- Status é 'rascunho' --}}
                                <a href="{{ route('aluno.redacao.escrever', $tema->id) }}" class="bg-blue-500 text-white font-bold py-2 px-5 rounded-lg hover:bg-blue-600">
                                    Continuar Rascunho
                                </a>
                        @endswitch
                    @else
                        <a href="{{ route('aluno.redacao.escrever', $tema->id) }}" class="bg-gray-600 text-white font-bold py-2 px-5 rounded-lg hover:bg-gray-500">
                            Escrever Redação
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500">Nenhum tema de redação disponível no momento.</p>
        @endforelse
    </div>
</div>

@endsection