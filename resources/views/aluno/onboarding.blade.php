@extends('layouts.app')

@section('title', 'Bem-vindo! Escolha sua Trilha')

@section('content')

<div class="flex items-center justify-center min-h-full">
    <div class="text-center max-w-2xl">
        <h1 class="text-4xl font-extrabold text-white">Seja Bem-Vindo(a), {{ auth()->user()->first_name }}!</h1>
        <p class="mt-4 text-lg text-gray-400">Para personalizar sua jornada de aprovação, o primeiro passo é escolher a trilha que melhor se adapta ao seu momento atual. Você poderá explorar outros conteúdos depois.</p>

        <form action="{{ route('aluno.onboarding.store') }}" method="POST" class="mt-8 bg-gray-800/50 border border-gray-700/50 rounded-xl p-8">
            @csrf
            
            <h2 class="text-2xl font-bold text-green-400 mb-6">Qual seu nível de preparo para o ENEM?</h2>

            <div class="space-y-4">
                {{-- Opção 1 --}}
                <label class="block border-2 border-gray-600 rounded-lg p-4 cursor-pointer hover:border-green-500 has-[:checked]:border-green-500 has-[:checked]:bg-green-500/10">
                    <input type="radio" name="trilha" value="fundamentos" class="hidden">
                    <span class="text-xl font-bold text-white">Iniciante (Trilha Fundamentos)</span>
                    <p class="text-gray-400">Estou começando do zero ou preciso reforçar toda a base. Minha meta é uma nota entre 300-450.</p>
                </label>

                {{-- Opção 2 --}}
                <label class="block border-2 border-gray-600 rounded-lg p-4 cursor-pointer hover:border-green-500 has-[:checked]:border-green-500 has-[:checked]:bg-green-500/10">
                    <input type="radio" name="trilha" value="avanco" class="hidden">
                    <span class="text-xl font-bold text-white">Intermediário (Trilha Avanço)</span>
                    <p class="text-gray-400">Já tenho uma base, mas preciso aprofundar nos temas mais importantes e resolver mais exercícios. Minha meta é uma nota entre 450-600.</p>
                </label>

                {{-- Opção 3 --}}
                <label class="block border-2 border-gray-600 rounded-lg p-4 cursor-pointer hover:border-green-500 has-[:checked]:border-green-500 has-[:checked]:bg-green-500/10">
                    <input type="radio" name="trilha" value="performance" class="hidden">
                    <span class="text-xl font-bold text-white">Avançado (Trilha Performance)</span>
                    <p class="text-gray-400">Já domino a maioria dos conteúdos e meu foco é em questões difíceis, estratégia de prova e alta performance. Minha meta é uma nota acima de 600.</p>
                </label>
            </div>

            @error('trilha')
                <p class="text-red-500 mt-2">{{ $message }}</p>
            @enderror

            <button type="submit" class="mt-8 w-full bg-green-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-600 transition-colors">
                Iniciar Minha Jornada
            </button>
        </form>
    </div>
</div>

@endsection