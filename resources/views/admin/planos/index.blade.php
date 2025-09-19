@extends('layouts.admin')

@section('title', 'Gestão de PLANOS')

@section('content')

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <h1 class="text-3xl font-bold">Gestão de Planos e Promoções</h1>
        <a href="{{ route('admin.planos.create') }}" class="bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600 flex-shrink-0">
            Adicionar Novo Plano
        </a>
    </div>

    <div class="bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nome</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Trilhas Inclusas</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Preço</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                        <th scope="col" class="relative px-6 py-3">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-gray-800 divide-y divide-gray-700">
                    @forelse ($planos as $plano)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $plano->nome }}</td>
                            <td class="px-6 py-4 text-sm text-gray-400 max-w-xs">
                                @forelse ($plano->trilhas as $trilha)
                                    <span class="inline-block bg-gray-700 rounded-full px-2 py-1 text-xs font-semibold text-gray-300 mr-1 mb-1">{{ $trilha->nome }}</span>
                                @empty
                                    Nenhuma
                                @endforelse
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">R$ {{ number_format($plano->preco, 2, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($plano->ativo)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900 text-green-300">Ativo</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-900 text-red-300">Inativo</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-4">
                                    <a href="{{ route('admin.planos.edit', $plano->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600 transition-colors">Editar</a>
                                    <form action="{{ route('admin.planos.destroy', $plano->id) }}" method="POST" onsubmit="return confirm('Tem a certeza?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-red-600 transition-colors">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">Nenhum plano cadastrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($planos->hasPages())
            <div class="p-4 bg-gray-800 border-t border-gray-700">{{ $planos->links() }}</div>
        @endif
    </div>

@endsection