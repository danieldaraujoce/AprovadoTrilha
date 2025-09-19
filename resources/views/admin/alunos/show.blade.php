@extends('layouts.admin')

@section('title', 'Detalhes do Aluno')

@section('content')

    {{-- Botão de Voltar --}}
    <div class="mb-6">
        <a href="{{ route('admin.alunos.index') }}" class="text-sm text-green-400 hover:underline flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Voltar para a listagem
        </a>
        <h1 class="text-3xl font-bold text-white mb-4 md:mb-0">Gerenciamento de Alunos</h1>
    </div>

    {{-- CABEÇALHO COM NOME, FOTO E INFO BÁSICA --}}
    <div class="bg-gray-800 rounded-lg shadow p-6 mb-8 flex items-center space-x-6">
        <img class="h-24 w-24 rounded-full object-cover" src="https://ui-avatars.com/api/?name={{ urlencode($aluno->first_name . ' ' . $aluno->last_name) }}&color=7F9CF5&background=EBF4FF" alt="Foto de Perfil">
        <div>
            <h1 class="text-3xl font-bold text-white">{{ $aluno->first_name }} {{ $aluno->last_name }}</h1>
            <p class="text-gray-400">{{ $aluno->email }}</p>
            <p class="text-sm text-gray-500 mt-2">Membro desde: {{ $aluno->created_at->format('d/m/Y') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- COLUNA DA ESQUERDA --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- CARD: PLANO DE ESTUDO ATIVO --}}
            <div class="bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-white mb-4">Plano de Estudo Ativo</h2>
                @if($aluno->aluno && $aluno->aluno->planoDeEstudo)
                    @php
                        $planoEstudo = $aluno->aluno->planoDeEstudo;
                        $totalTopicos = $planoEstudo->topicos->count();
                        $topicosConcluidos = $planoEstudo->topicos->where('status', 'concluido')->count();
                        $progresso = $totalTopicos > 0 ? ($topicosConcluidos / $totalTopicos) * 100 : 0;
                    @endphp
                    <p class="text-gray-300"><span class="font-semibold">Trilha:</span> {{ $planoEstudo->trilha->nome ?? 'Não definida' }}</p>
                    <p class="text-gray-300 mb-4"><span class="font-semibold">Foco:</span> {{ $planoEstudo->objetivo ?? 'Não definido' }}</p>
                    <div class="w-full bg-gray-700 rounded-full h-2.5">
                        <div class="bg-green-500 h-2.5 rounded-full" style="width: {{ $progresso }}%"></div>
                    </div>
                    <p class="text-right text-sm text-gray-400 mt-2">{{ number_format($progresso, 0) }}% concluído ({{ $topicosConcluidos }} de {{ $totalTopicos }} tópicos)</p>
                @else
                    <p class="text-gray-400">Nenhum plano de estudo ativo no momento.</p>
                @endif
            </div>

            {{-- CARD: PROGRESSO NOS CURSOS --}}
            <div class="bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-white mb-4">Progresso nos Cursos</h2>
                <div class="space-y-4">
                    @forelse($aluno->aluno->cursos as $curso)
                        @php
                            $totalAulas = $curso->modulos->flatMap->aulas->count();
                            $aulasConcluidas = $aluno->aluno->progressoAulas->whereIn('aula_id', $curso->modulos->flatMap->aulas->pluck('id'))->count();
                            $progressoCurso = $totalAulas > 0 ? ($aulasConcluidas / $totalAulas) * 100 : 0;
                        @endphp
                         <div>
                            <p class="font-semibold text-gray-300">{{ $curso->titulo }}</p>
                            <div class="w-full bg-gray-700 rounded-full h-2.5 mt-1">
                                <div class="bg-blue-500 h-2.5 rounded-full" style="width: {{ $progressoCurso }}%"></div>
                            </div>
                             <p class="text-right text-sm text-gray-400 mt-1">{{ number_format($progressoCurso, 0) }}%</p>
                        </div>
                    @empty
                        <p class="text-gray-400">O aluno não está matriculado em nenhum curso.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- COLUNA DA DIREITA --}}
        <div class="bg-gray-800 rounded-lg shadow p-6 h-fit">
            <h2 class="text-xl font-bold text-white mb-4">Assinatura</h2>
            @if($aluno->aluno && $assinatura = $aluno->aluno->assinaturas->first())
                {{-- LINHA CORRIGIDA --}}
                <p class="text-gray-300 mb-2"><span class="font-semibold">Plano:</span> {{ $assinatura->plano->nome ?? 'Plano Inválido' }}</p>
                <div class="mb-4">
                    <span class="font-semibold text-gray-300">Status:</span>
                    @if ($assinatura->status === 'ativa')
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900 text-green-300">Ativa</span>
                    @else
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-600 text-gray-200">{{ ucfirst($assinatura->status) }}</span>
                    @endif
                </div>
                @if($assinatura->data_inicio && $assinatura->data_fim)
                    <p class="text-sm text-gray-400">Início: {{ \Carbon\Carbon::parse($assinatura->data_inicio)->format('d/m/Y') }}</p>
                    <p class="text-sm text-gray-400">Expira em: {{ \Carbon\Carbon::parse($assinatura->data_fim)->format('d/m/Y') }}</p>
                @endif
            @else
                <p class="text-gray-400">Este aluno não possui uma assinatura.</p>
            @endif
        </div>
    </div>

@endsection