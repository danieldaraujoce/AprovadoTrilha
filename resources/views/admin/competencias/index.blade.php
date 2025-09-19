@extends('layouts.admin')

@section('title', 'Gerenciar Competências')

@section('content')

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Gerenciar Competências (Matérias)</h1>
        <a href="{{ route('admin.competencias.create') }}" class="bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
            + Nova Competência
        </a>
    </div>
    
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nome da Competência</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Cargo Associado</th>
                        <th class="relative px-6 py-3">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-gray-800 divide-y divide-gray-700">
                    @forelse ($competencias as $competencia)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $competencia->nome }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">{{ $competencia->cargo->nome ?? 'N/D' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="{{ route('admin.competencias.edit', $competencia->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600">Editar</a>
                                <form action="{{ route('admin.competencias.destroy', $competencia->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-red-600">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-500">Nenhuma competência encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($competencias->hasPages())
            <div class="p-4 bg-gray-800 border-t border-gray-700">{{ $competencias->links() }}</div>
        @endif
    </div>

@endsection