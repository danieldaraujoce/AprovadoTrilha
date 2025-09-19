@extends('layouts.app')

@section('title', 'Resultado: ' . $historico->topico->nome)

@section('content')

<div class="max-w-4xl mx-auto">
    {{-- Navegação --}}
    <div class="mb-6">
        <a href="{{ route('aluno.dashboard') }}" class="text-sm text-green-400 hover:underline">&larr; Voltar ao Dashboard</a>
    </div>

    {{-- Cabeçalho com o resultado --}}
    <div class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-8 text-center mb-8">
        <h1 class="text-4xl font-extrabold text-white">Parabéns por concluir!</h1>
        <p class="mt-2 text-lg text-gray-400">Seu desempenho em <strong class="text-white">{{ $historico->topico->nome }}</strong></p>
        <div class="mt-6 text-6xl font-bold text-green-400">
            {{ $historico->acertos }}<span class="text-3xl text-gray-500"> / {{ $historico->total_questoes }}</span>
        </div>
        <p class="text-sm text-gray-400">acertos</p>
    </div>

    {{-- Gabarito Detalhado --}}
    <div>
        <h2 class="text-2xl font-bold mb-6 text-white">Gabarito Detalhado</h2>
        <div class="space-y-6">
            @foreach ($historico->conteudoGerado->conteudo['questoes'] as $index => $questao)
                <div class="border border-gray-700 rounded-lg p-4">
                    <p class="font-semibold mb-4 text-white">{{ $index + 1 }}. {{ $questao['pergunta'] }}</p>
                    <div class="space-y-3">
                        @foreach ($questao['opcoes'] as $letra => $opcao)
                            @php
                                $isCorrect = ($letra === $questao['resposta_correta']);
                                $wasSelected = (isset($historico->respostas_json[$index]) && $letra === $historico->respostas_json[$index]);
                                
                                $bgColor = 'bg-gray-800'; // Cor padrão
                                $borderColor = 'border-gray-700';
                                
                                if ($isCorrect) {
                                    $bgColor = 'bg-green-500/10';
                                    $borderColor = 'border-green-500/50';
                                } elseif ($wasSelected && !$isCorrect) {
                                    $bgColor = 'bg-red-500/10';
                                    $borderColor = 'border-red-500/50';
                                }
                            @endphp
                            <div class="flex items-center p-3 rounded-md border {{ $borderColor }} {{ $bgColor }}">
                                <span class="font-semibold text-gray-300">{{ $letra }})</span>
                                <span class="ms-2 text-gray-400">{{ $opcao }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- SEÇÃO DE FEEDBACK ADICIONADA AQUI --}}
    <div class="mt-12">
        @if (!$feedbackJaEnviado)
            <div x-data="{ nota: 0, hoverNota: 0 }" class="bg-gray-800/50 border border-gray-700/50 rounded-2xl p-8">
                <h2 class="text-2xl font-bold text-white text-center">O que você achou deste conteúdo?</h2>
                <p class="text-center text-gray-400 mt-1 mb-6">Seu feedback nos ajuda a melhorar.</p>
                <form action="{{ route('aluno.feedback.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="conteudo_gerado_id" value="{{ $historico->conteudo_gerado_id }}">
                    <input type="hidden" name="nota" x-model="nota">

                    <div class="flex justify-center space-x-2 mb-4">
                        <template x-for="star in 5" :key="star">
                            <svg @click="nota = star" @mouseenter="hoverNota = star" @mouseleave="hoverNota = 0"
                                 class="h-10 w-10 cursor-pointer"
                                 :class="{'text-yellow-400': hoverNota >= star || nota >= star, 'text-gray-600': hoverNota < star && nota < star}"
                                 fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </template>
                    </div>
                    
                    <textarea name="comentario" rows="4" class="w-full bg-gray-700 border-gray-600 rounded-md shadow-sm text-white focus:ring-green-500 focus:border-green-500" placeholder="Deixe um comentário (opcional)..."></textarea>

                    <div class="text-center mt-4">
                        <button type="submit" :disabled="nota === 0" class="bg-blue-500 text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-600 transition-colors disabled:bg-gray-600 disabled:cursor-not-allowed">
                            Enviar Feedback
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="text-center p-8">
                <p class="text-green-400 font-semibold">✓ Obrigado pelo seu feedback!</p>
            </div>
        @endif
    </div>                            

</div>
@endsection