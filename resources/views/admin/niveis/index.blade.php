@extends('layouts.admin')

@section('title', 'Gestão NÍVEL')

@section('content')

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Gestão de Níveis de Aluno</h1>
        <a href="{{ route('admin.niveis.create') }}" class="bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
            Adicionar Novo Nível
        </a>
    </div>

    <div class="bg-gray-800 rounded-lg shadow">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">ID</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nome do Nível</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Tokens Necessários</th>
                        <th scope="col" class="relative px-6 py-3">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-gray-800 divide-y divide-gray-700">
                    @forelse ($niveis as $nivel)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $nivel->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $nivel->nome }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $nivel->tokens_necessarios }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-4">
                                    <a href="{{ route('admin.niveis.edit', $nivel->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600 transition-colors">Editar</a>
                                    <form action="{{ route('admin.niveis.destroy', $nivel->id) }}" method="POST"
                                          onsubmit="return confirm('Tem a certeza que deseja excluir este nível?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-red-600 transition-colors">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                Nenhum nível cadastrado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if ($niveis->hasPages())
            <div class="p-4 bg-gray-800 border-t border-gray-700">
                {{ $niveis->links() }}
            </div>
        @endif
    </div>

@endsection