@extends('layouts.app')

@section('title', 'Concurso: ' . $concurso->titulo)

@section('content')

<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-8">
        <a href="{{ route('aluno.concursos.index') }}" class="text-sm text-green-400 hover:underline">&larr; Voltar para o Hub de Concursos</a>
        <h1 class="text-4xl font-bold text-white mt-4">{{ $concurso->titulo }} - {{ $concurso->ano }}</h1>
        <div class="flex items-center space-x-4 text-gray-400 mt-2">
            <span><strong>Órgão:</strong> {{ $concurso->orgao->nome }}</span>
            <span><strong>Banca:</strong> {{ $concurso->banca->nome }}</span>
        </div>
    </div>

    <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
            <h2 class="text-2xl font-semibold text-green-300">Conteúdo do Edital</h2>
            <form action="{{ route('aluno.concursos.iniciar', $concurso) }}" method="POST">
                @csrf
                <button type="submit" class="w-full sm:w-auto bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600 transition-transform hover:scale-105">
                    Adicionar ao Meu Plano de Estudos
                </button>
            </form>
        </div>

        <div class="space-y-6">
            @forelse ($topicosAgrupados as $cargoOuCompetenciaNome => $topicos)
                <div>
                    <h3 class="text-xl font-bold text-white border-b border-gray-700 pb-2 mb-3">{{ $cargoOuCompetenciaNome }}</h3>
                    <ul class="list-disc list-inside text-gray-300 space-y-1">
                        @foreach ($topicos as $topico)
                            <li>{{ $topico->nome }}</li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">O administrador ainda não cadastrou os tópicos para este concurso.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection