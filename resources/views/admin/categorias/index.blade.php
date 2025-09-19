@extends('layouts.admin')

@section('title', 'Gerenciamento de Categorias')

@section('content')

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Gerenciamento de Categorias</h1>
        <a href="{{ route('admin.categorias.create') }}" class="bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600 transition-colors">
            + Criar Nova Categoria
        </a>
    </div>

    <div class="bg-gray-800 rounded-lg shadow overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-700 text-xs uppercase text-gray-400">
                <tr>
                    <th class="p-4">Nome</th>
                    <th class="p-4">Slug</th>
                    <th class="p-4">Data de Criação</th>
                    <th class="p-4">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categorias as $categoria)
                    <tr class="border-b border-gray-700 hover:bg-gray-700/50">
                        <td class="p-4 font-semibold">{{ $categoria->nome }}</td>
                        <td class="p-4 text-gray-400">{{ $categoria->slug }}</td>
                        <td class="p-4 text-gray-400">{{ $categoria->created_at->format('d/m/Y') }}</td>
                        <td class="p-4 flex items-center space-x-2">
                            <a href="{{ route('admin.categorias.edit', $categoria->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600 transition-colors">
                                Editar
                            </a>
                            <form action="{{ route('admin.categorias.destroy', $categoria->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta categoria?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-red-600 transition-colors">
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-400">Nenhuma categoria encontrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $categorias->links() }}
    </div>

@endsection