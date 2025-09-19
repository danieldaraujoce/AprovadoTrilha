@extends('layouts.app')

@section('title', 'Hub de Concursos')

@section('content')

<div class="container mx-auto px-4 py-8">
    <div class="mb-8 text-center">
        <h1 class="text-4xl font-bold text-white">Hub de Concursos</h1>
        <p class="text-lg text-gray-400 mt-2">Encontre o edital ideal e comece sua preparação de alta performance.</p>
    </div>

    @if($concursos->isEmpty())
        <div class="bg-gray-800 rounded-lg p-8 text-center">
            <p class="text-gray-400">Nenhum concurso disponível no momento. Volte em breve!</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($concursos as $concurso)
                <a href="{{ route('aluno.concursos.show', $concurso) }}" class="block bg-gray-800 rounded-lg p-6 border border-transparent hover:border-green-500/50 hover:bg-gray-700/50 transition-colors duration-300">
                    <div class="flex justify-between items-start">
                        <h3 class="text-xl font-bold text-green-400">{{ $concurso->titulo }}</h3>
                        <span class="text-xs font-bold text-white bg-blue-500/50 px-2 py-1 rounded">{{ $concurso->ano }}</span>
                    </div>
                    <div class="mt-2">
                        <p class="text-sm font-medium text-white">{{ $concurso->orgao->nome ?? 'Órgão não definido' }}</p>
                        <p class="text-sm text-gray-400">Banca: {{ $concurso->banca->nome ?? 'Banca não definida' }}</p>
                    </div>
                    <p class="text-right text-sm text-gray-300 mt-4">Ver Conteúdo do Edital &rarr;</p>
                </a>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $concursos->links() }}
        </div>
    @endif
</div>

@endsection