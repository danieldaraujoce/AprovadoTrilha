@extends('layouts.app')

@section('title', 'Finalizar Assinatura')

@section('content')

    <div class="max-w-2xl mx-auto">
        <div class="mb-8 text-center">
            <h1 class="text-4xl font-extrabold text-white">Finalizar Assinatura</h1>
            <p class="mt-2 text-lg text-gray-400">Você está a um passo de desbloquear o seu potencial máximo.</p>
        </div>

        <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-8">
            <h2 class="text-2xl font-bold text-white mb-6">Resumo do Pedido</h2>
            
            <div class="border-b border-gray-700 pb-4 mb-4">
                <div class="flex justify-between items-center">
                    <span class="text-lg text-gray-300">Plano Selecionado:</span>
                    <span class="text-lg font-bold text-green-400">{{ $plano->nome }}</span>
                </div>
                <div class="flex justify-between items-center mt-2">
                    <span class="text-gray-400">Duração:</span>
                    <span class="text-gray-300">{{ $plano->duracao_em_dias }} dias</span>
                </div>
            </div>

            <div class="flex justify-between items-center text-2xl font-bold text-white mt-6">
                <span>Total a Pagar:</span>
                <span>R$ {{ number_format($plano->preco, 2, ',', '.') }}</span>
            </div>

            <p class="text-xs text-gray-500 mt-4 text-center">
                Esta é uma simulação de pagamento. Ao clicar no botão abaixo, a sua assinatura será ativada imediatamente para fins de teste.
            </p>

            <form action="{{ route('aluno.checkout.process') }}" method="POST" class="mt-6">
                @csrf
                <input type="hidden" name="plano_id" value="{{ $plano->id }}">
                
                <button type="submit" class="w-full bg-green-500 text-white font-extrabold py-4 px-10 rounded-xl text-lg hover:bg-green-600 transition-all transform hover:scale-105">
                    Confirmar e Pagar
                </button>
            </form>
        </div>
    </div>

@endsection