@extends('layouts.app')

@section('title', 'Escrevendo: ' . $tema->titulo)

@section('content')

<div class="container mx-auto px-4 py-8">

    <div class="mb-8 text-center">
        <h1 class="text-4xl font-bold text-white">Ateliê de Redação</h1>
        <p class="text-lg text-gray-400 mt-2">Escolha um tema, pratique sua escrita e receba correções detalhadas da nossa Plataforma para alcançar a nota 1000 (mil).</p>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 text-green-300 border border-green-500/30 rounded-lg p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-500/10 text-red-300 border border-red-500/30 rounded-lg p-4 mb-6">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('aluno.redacao.salvar', $tema->id) }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- Coluna Esquerda: Textos de Apoio e Ferramentas --}}
            <div class="lg:col-span-1">
                
                <div class="sticky top-8 space-y-6">
                    
                    {{-- Caixa 1: Textos de Apoio --}}
                    <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6">
                        <h2 class="text-2xl font-bold text-green-400">{{ $tema->titulo }}</h2>
                        <div class="prose prose-invert max-w-none mt-4 text-gray-300">
                            {!! Str::markdown($tema->textos_apoio) !!}
                        </div>
                    </div>

                    {{-- Caixa 2: Ferramentas de Escrita (Acordeão) --}}
                    <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-4" x-data="{ open: '' }">
                        <h3 class="text-lg font-bold text-white mb-2">Ferramentas de Coesão</h3>
                        {{-- Conectivos de Introdução --}}
                        <div class="border-t border-gray-700">
                            <button type="button" @click="open = (open === 'intro' ? '' : 'intro')" class="w-full text-left flex justify-between items-center py-2 font-semibold text-gray-300">
                                <span>Para a Introdução</span>
                                <svg class="h-5 w-5 transform transition-transform" :class="{'rotate-90': open === 'intro'}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </button>
                            <div x-show="open === 'intro'" x-collapse class="text-sm text-gray-400 pb-2">
                                É de conhecimento geral que..., Sabe-se que..., No contexto atual..., É notório que...
                            </div>
                        </div>
                        {{-- Conectivos de Desenvolvimento --}}
                        <div class="border-t border-gray-700">
                            <button type="button" @click="open = (open === 'dev' ? '' : 'dev')" class="w-full text-left flex justify-between items-center py-2 font-semibold text-gray-300">
                                <span>Para o Desenvolvimento</span>
                                <svg class="h-5 w-5 transform transition-transform" :class="{'rotate-90': open === 'dev'}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </button>
                            <div x-show="open === 'dev'" x-collapse class="text-sm text-gray-400 pb-2">
                                Ademais, Outrossim, Nesse sentido, Além disso, Em primeiro lugar, Sob esse viés...
                            </div>
                        </div>
                        {{-- Conectivos de Conclusão --}}
                        <div class="border-t border-gray-700">
                            <button type="button" @click="open = (open === 'conc' ? '' : 'conc')" class="w-full text-left flex justify-between items-center py-2 font-semibold text-gray-300">
                                <span>Para a Conclusão</span>
                                <svg class="h-5 w-5 transform transition-transform" :class="{'rotate-90': open === 'conc'}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </button>
                            <div x-show="open === 'conc'" x-collapse class="text-sm text-gray-400 pb-2">
                                Portanto, Dessa forma, Em suma, Fica evidente, portanto, que...
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Coluna Direita: Área de Escrita --}}
            <div class="lg:col-span-2">
                <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-6">
                    <label for="conteudo" class="block text-2xl font-semibold text-green-300 mb-4">Sua Redação</label>
                    <textarea name="conteudo" id="conteudo" rows="30" 
                              class="w-full bg-gray-900/50 text-gray-300 rounded-md border-gray-600 focus:ring-green-500 focus:border-green-500 text-lg leading-relaxed" 
                              placeholder="Comece a escrever sua redação aqui...">{{ old('conteudo', $redacao->conteudo) }}</textarea>
                    
                    @error('conteudo')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror

                    <div class="mt-6 text-right">
                        <button type="submit" class="bg-green-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-600 transition-transform hover:scale-105">
                            Enviar para Correção
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

@endsection