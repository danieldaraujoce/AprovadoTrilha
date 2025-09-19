@extends('layouts.admin')

@section('title', 'Gerenciar Temas de Redação')

@section('content')

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Gerenciar Temas de Redação</h1>
        <a href="{{ route('admin.redacao-temas.create') }}" class="bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
            + Novo Tema
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 text-green-300 border border-green-500/30 rounded-lg p-4 mb-6">{{ session('success') }}</div>
    @endif

    <div class="bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Título</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="relative px-6 py-3">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-gray-800 divide-y divide-gray-700">
                    @forelse ($temas as $tema)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $tema->titulo }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($tema->ativo)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900 text-green-300">Ativo</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-900 text-red-300">Inativo</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="{{ route('admin.redacao-temas.edit', $tema->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600">Editar</a>
                                <form action="{{ route('admin.redacao-temas.destroy', $tema->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-red-600">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-6 py-8 text-center text-gray-500">Nenhum tema de redação cadastrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($temas->hasPages())
            <div class="p-4 bg-gray-800 border-t border-gray-700">{{ $temas->links() }}</div>
        @endif
    </div>

@endsection