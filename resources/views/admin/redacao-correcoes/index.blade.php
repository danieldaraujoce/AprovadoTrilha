@extends('layouts.admin')

@section('title', 'Central de Correção de Redações')

@section('content')

    {{-- CABEÇALHO DA PÁGINA --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Central de Correção</h1>
    </div>

    {{-- TABELA DE REDAÇÕES --}}
    <div class="bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Aluno</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Tema</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Data de Envio</th>
                        <th class="relative px-6 py-3">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-gray-800 divide-y divide-gray-700">
                    @forelse ($redacoes as $redacao)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $redacao->aluno->user->first_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $redacao->tema->titulo }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @php
                                    $statusClass = match($redacao->status) {
                                        'enviada' => 'bg-yellow-900 text-yellow-300',
                                        'corrigindo' => 'bg-blue-900 text-blue-300',
                                        'corrigida' => 'bg-green-900 text-green-300',
                                        default => 'bg-gray-700 text-gray-300',
                                    };
                                @endphp
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                    {{ ucfirst($redacao->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $redacao->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @if($redacao->status === 'corrigida')
                                    <a href="{{ route('admin.redacao-correcoes.edit', $redacao->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600 transition-colors">Ver Correção</a>
                                @else
                                    <a href="{{ route('admin.redacao-correcoes.edit', $redacao->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600 transition-colors">
                                        {{ $redacao->status === 'corrigindo' ? 'Continuar Correção' : 'Corrigir' }}
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Nenhuma redação para corrigir no momento.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($redacoes->hasPages())
            <div class="p-4 bg-gray-800 border-t border-gray-700">{{ $redacoes->links() }}</div>
        @endif
    </div>

@endsection