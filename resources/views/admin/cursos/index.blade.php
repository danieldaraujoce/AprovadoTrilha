@extends('layouts.admin')

@section('title', 'Gerenciamento de Cursos')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Gerenciamento de Cursos</h1>
        
        <a href="{{ route('admin.cursos.create') }}" class="bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600 transition-colors">
            + Criar Novo Curso
        </a>
    </div>

    <div class="bg-gray-800 rounded-lg shadow overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-700 text-xs uppercase text-gray-400">
                <tr>
                    <th class="p-4">Thumbnail</th>
                    <th class="p-4">Título</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Data de Criação</th>
                    <th class="p-4">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cursos as $curso)
                    <tr class="border-b border-gray-700 hover:bg-gray-700/50">
                        <td class="p-4"><img src="{{ $curso->thumbnail_url ?? 'https://via.placeholder.com/100x50' }}" alt="thumbnail" class="h-12 w-24 object-cover rounded"></td>
                        <td class="p-4 font-semibold">
                            <a href="{{ route('admin.cursos.show', $curso->id) }}" class="hover:text-green-400 hover:underline">
                                {{ $curso->titulo }}
                            </a>
                        </td>
                        <td class="p-4">
                            @if($curso->publicado)
                                <span class="px-2 py-1 text-xs font-semibold bg-green-500/20 text-green-300 rounded-full">Publicado</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold bg-yellow-500/20 text-yellow-300 rounded-full">Rascunho</span>
                            @endif
                        </td>
                        <td class="p-4 text-gray-400">{{ $curso->created_at->format('d/m/Y') }}</td>
                        <td class="p-8 flex items-center space-x-4">
                            <a href="{{ route('admin.cursos.edit', $curso->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600 transition-colors">
                                Editar
                            </a>
                            
                            <form action="{{ route('admin.cursos.destroy', $curso->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Tem certeza que deseja excluir este curso? Esta ação não pode ser desfeita.');">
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
                        <td colspan="5" class="p-4 text-center text-gray-400">Nenhum curso encontrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $cursos->links() }}
    </div>
@endsection