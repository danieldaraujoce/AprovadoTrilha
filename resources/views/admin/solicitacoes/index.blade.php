@extends('layouts.admin')

@section('title', 'Solicitações de Plano Gratuito')

@section('content')

<h1 class="text-3xl font-bold mb-8">Solicitações de Plano Gratuito</h1>

@if (session('success'))
    <div class="bg-green-500/10 text-green-300 border border-green-500/30 rounded-lg p-4 mb-6">
        {{ session('success') }}
    </div>
@endif

<div class="bg-gray-800 rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-700">
            <thead class="bg-gray-700/50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Aluno</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Plano Solicitado</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Justificativa</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Data</th>
                    {{-- NOVA COLUNA DE STATUS --}}
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Ações / Analisado Por</th>
                </tr>
            </thead>
            <tbody class="bg-gray-800 divide-y divide-gray-700">
                @forelse ($solicitacoes as $solicitacao)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-white">{{ $solicitacao->aluno->user->full_name }}</div>
                            <div class="text-sm text-gray-400">{{ $solicitacao->aluno->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $solicitacao->plano->nome }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-300 max-w-xs truncate" title="{{ $solicitacao->justificativa }}">
                                {{ $solicitacao->justificativa }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $solicitacao->created_at->format('d/m/Y H:i') }}</td>
                        
                        {{-- LÓGICA PARA EXIBIR O BADGE DE STATUS --}}
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if ($solicitacao->status == 'pendente')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-500/20 text-yellow-300">Pendente</span>
                            @elseif ($solicitacao->status == 'aprovado')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-500/20 text-green-300">Aprovado</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-500/20 text-red-300">Recusado</span>
                            @endif
                        </td>

                        {{-- LÓGICA ATUALIZADA PARA AÇÕES / INFO DE ANÁLISE --}}
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            @if ($solicitacao->status == 'pendente')
                                <div class="flex items-center space-x-2">
                                    <form action="{{ route('admin.solicitacoes.update', $solicitacao) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="aprovado">
                                        <button type="submit" class="bg-green-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-green-600">Aprovar</button>
                                    </form>
                                    <form action="{{ route('admin.solicitacoes.update', $solicitacao) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="recusado">
                                        <button type="submit" class="bg-red-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-red-600">Recusar</button>
                                    </form>
                                </div>
                            @else
                                <div class="text-sm text-gray-400">
                                    <div>{{ $solicitacao->admin->first_name ?? 'Admin' }}</div>
                                    <div class="text-xs">{{ $solicitacao->data_analise->format('d/m/Y H:i') }}</div>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            Nenhuma solicitação encontrada.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
        @if ($solicitacoes->hasPages())
            <div class="p-4 bg-gray-800 border-t border-gray-700">{{ $solicitacoes->links() }}</div>
        @endif
    </div>

@endsection