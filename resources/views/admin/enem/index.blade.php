@extends('layouts.admin')

@section('title', 'Gestão ENEM')

@section('content')

    <div class="flex justify-between items-center mb-8">
        {{-- A variável $trilha foi removida pois não está a ser passada pelo controller corrigido --}}
        <h1 class="text-3xl font-bold">Gestão de Conteúdo - ENEM</h1>
        <a href="{{ route('admin.enem.create') }}" class="bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600">
            Adicionar Novo Tópico
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-500/10 text-green-300 border border-green-500/30 rounded-lg p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif

    @forelse ($topicosAgrupados as $areaNome => $topicos)
        <div class="mb-10">
            <h2 class="text-2xl font-semibold mb-4 text-green-400 border-b-2 border-gray-700 pb-2">{{ $areaNome }}</h2>
            <div class="bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-700/50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">ID</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nome do Tópico</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Área do Conhecimento</th>
                                <th scope="col" class="relative px-6 py-3">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="bg-gray-800 divide-y divide-gray-700">
                            @foreach ($topicos as $topico)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">{{ $topico->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">{{ $topico->nome }}</td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-300">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-500/20 text-blue-300">
                                            {{ $topico->areaDeConhecimento->nome ?? 'Sem Área' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end space-x-4">
                                            {{-- O link de editar usa a variável $topico de dentro do loop --}}
                                            <a href="{{ route('admin.enem.edit', $topico->id) }}" class="bg-blue-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-blue-600 transition-colors">Editar</a>
                                            
                                            {{-- O formulário de excluir usa a variável $topico de dentro do loop --}}
                                            <form action="{{ route('admin.enem.destroy', $topico->id) }}" method="POST"
                                                  onsubmit="return confirm('Tem a certeza que deseja excluir este tópico? Esta ação não pode ser desfeita.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 text-white text-xs font-bold py-1 px-3 rounded-md hover:bg-red-600 transition-colors">Excluir</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-gray-800 rounded-lg shadow p-8 text-center text-gray-500">
            Nenhum tópico encontrado para esta trilha.
        </div>
    @endforelse

    <div class="mt-8">
        {{ $paginator->links() }}
    </div>

@endsection