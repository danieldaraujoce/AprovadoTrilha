@extends('layouts.admin')

@section('title', 'Corrigir Redação')

@section('content')

    <div class="mb-6">
        <a href="{{ route('admin.redacao-correcoes.index') }}" class="text-sm text-green-400 hover:underline">&larr; Voltar para a Central de Correção</a>
        <h1 class="text-4xl font-bold text-white mt-4">Correção da Redação</h1>
    </div>

    <form action="{{ route('admin.redacao-correcoes.update', $redacao->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Coluna da Esquerda: Redação do Aluno --}}
            <div class="bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-white mb-2">Tema: {{ $redacao->tema->titulo }}</h2>
                <h3 class="text-lg font-semibold text-gray-300 mb-4">Autor: {{ $redacao->aluno->user->first_name }} {{ $redacao->aluno->user->last_name }}</h3>
                <div class="prose prose-invert max-w-none text-gray-300 leading-relaxed whitespace-pre-wrap">{{ $redacao->conteudo }}</div>
            </div>

            {{-- Coluna da Direita: Formulário de Correção --}}
            <div class="bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-white mb-4">Formulário de Correção</h2>
                <div class="space-y-4">
                    {{-- Notas por Competência --}}
                    <div class="grid grid-cols-3 lg:grid-cols-5 gap-4">
                        @for($i = 1; $i <= 5; $i++)
                        <div>
                            <label for="nota_c{{$i}}" class="block text-sm font-medium text-gray-300">Nota C{{$i}}</label>
                            <input type="number" name="nota_c{{$i}}" id="nota_c{{$i}}" value="{{ old('nota_c'.$i, $redacao->ultimaCorrecao->{'nota_c'.$i} ?? 0) }}" required min="0" max="200" step="40" class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white">
                        </div>
                        @endfor
                    </div>
                    {{-- Feedback Geral --}}
                    <div>
                        <label for="feedback_geral" class="block text-sm font-medium text-gray-300">Feedback Geral</label>
                        <textarea name="feedback_geral" id="feedback_geral" rows="10" required class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md text-white">{{ old('feedback_geral', $redacao->ultimaCorrecao->feedback_geral ?? '') }}</textarea>
                    </div>
                    {{-- Botões --}}
                    <div class="pt-4 flex justify-end">
                        <button type="submit" class="bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">Salvar Correção</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

@endsection