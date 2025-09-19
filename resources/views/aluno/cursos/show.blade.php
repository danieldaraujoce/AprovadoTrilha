@extends('layouts.app')

@section('title', $curso->titulo)

@section('content')
    {{-- Cabeçalho do Curso --}}
    <div class="relative h-80 md:h-96 rounded-2xl bg-gray-800 bg-cover bg-center flex items-end p-8" style="background-image: url('{{ $curso->thumbnail_url }}');">
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent rounded-2xl"></div>
        <div class="relative z-10">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white leading-tight">{{ $curso->titulo }}</h1>
            <p class="mt-2 text-lg text-gray-300 max-w-2xl">{{ $curso->descricao }}</p>
        </div>
    </div>

    {{-- Lista de Módulos e Aulas --}}
    <div class="mt-8 max-w-4xl mx-auto">
        <h2 class="text-2xl font-bold mb-6 text-center">Conteúdo do Curso</h2>
        <div class="space-y-4">
            @forelse ($curso->modulos as $modulo)
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-xl overflow-hidden">
                    <div class="p-4 bg-gray-700/50">
                        <h3 class="font-bold text-lg text-green-400">{{ $modulo->titulo }}</h3>
                    </div>
                    <ul class="divide-y divide-gray-700/50">
                        @forelse ($modulo->aulas as $aula)
                            <a href="{{ route('aluno.aulas.show', $aula->id) }}" class="flex items-center justify-between p-4 hover:bg-gray-700/50 transition-colors">
                                <div class="flex items-center space-x-3">
                                    {{-- Ícone de Conclusão --}}
                                    @if($aula->progressos->where('concluido', true)->isNotEmpty())
                                        <svg class="h-6 w-6 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    @else
                                        <svg class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z" /></svg>
                                    @endif
                                    <span class="text-white">{{ $aula->titulo }}</span>
                                </div>
                                <span class="text-sm text-gray-400">Ver Aula &rarr;</span>
                            </a>
                        @empty
                            <li class="p-4 italic text-gray-500">Nenhuma aula neste módulo.</li>
                        @endforelse
                    </ul>
                </div>
            @empty
                <p class="text-center text-gray-500">A estrutura deste curso será adicionada em breve.</p>
            @endforelse
        </div>
    </div>
@endsection