@extends('layouts.app')

@section('title', 'Solicitar Acesso Gratuito')

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="text-center mb-8">
        <h1 class="text-3xl md:text-4xl font-extrabold text-white">Solicitação de Acesso Gratuito</h1>
        <p class="mt-2 text-lg text-gray-400">Entendemos que todos merecem uma chance de se preparar. Por favor, preencha o formulário abaixo.</p>
    </div>

    <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-8">
        <div class="border-b border-gray-700 pb-4 mb-6">
            <h2 class="text-xl font-bold text-white">Plano Solicitado: {{ $planoGratuito->nome }}</h2>
            <p class="text-gray-400">{{ $planoGratuito->descricao }}</p>
            <p class="mt-2 text-2xl font-bold text-green-400">Custo: R$ 0,00</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-500/20 text-red-300 border border-red-500/30 rounded-lg p-4 mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('aluno.solicitacao.store') }}" method="POST">
            @csrf
            <input type="hidden" name="plano_id" value="{{ $planoGratuito->id }}">

            <div>
                <label for="justificativa" class="block text-sm font-medium text-gray-300">Justificativa</label>
                <textarea name="justificativa" id="justificativa" rows="6" required minlength="50"
                          class="mt-1 block w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500"
                          placeholder="Explique com detalhes por que você precisa do acesso gratuito. Sua solicitação será analisada por nossa equipe. (Mínimo de 50 caracteres)">{{ old('justificativa') }}</textarea>
            </div>

            <div class="mt-8 border-t border-gray-700 pt-6">
                <button type="submit" class="w-full bg-green-500 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-600 transition-colors">
                    Enviar Solicitação para Análise
                </button>
                 <a href="{{ route('aluno.planos.index') }}" class="block text-center mt-4 text-sm text-gray-400 hover:underline">Voltar para a lista de planos</a>
            </div>
        </form>
    </div>

</div>

@endsection